<?php
// app/Controllers/StudentController.php
// ============================================================
//  CONTRÔLEUR ÉTUDIANT
//  Gère tout l'espace /student : tableau de bord, liste des cours,
//  lecteur de cours (learn), progression, certificats, quiz.
//  Accès réservé aux utilisateurs connectés (role_id ≤ 3).
// ============================================================

namespace App\Controllers;
use App\Core\{Controller, Auth};
use App\Models\{Course, Quiz};

class StudentController extends Controller
{
    private Course $courseModel; // Instance réutilisée dans tout le contrôleur.

    public function __construct()
    {
        Auth::requireRole('student'); // Tous les utilisateurs connectés peuvent y accéder.
        $this->courseModel = new Course();
    }

    // Tableau de bord étudiant (/student).
    // Affiche les cours suivis, les statistiques personnelles et les notifications non lues.
    public function dashboard(): void
    {
        $db     = \App\Core\Database::getInstance();
        $userId = Auth::id(); // Id de l'utilisateur connecté.

        $courses = $this->courseModel->getEnrolledCourses($userId); // Tous ses cours avec l'avancement.

        // Statistiques personnelles affichées sur le tableau de bord.
        $stats = [
            'enrolled'   => count($courses), // Nombre de cours auxquels il est inscrit.
            'completed'  => count(array_filter($courses, fn($c) => $c['progress_percent'] >= 100)), // Cours terminés (100%).
            'certs'      => $db->fetch("SELECT COUNT(*) as c FROM certificates WHERE student_id = ?", [$userId])['c'] ?? 0,
            'quiz_taken' => $db->fetch("SELECT COUNT(*) as c FROM quiz_results WHERE student_id = ?", [$userId])['c'] ?? 0,
        ];

        // Notifications non lues (is_read = 0), les 5 plus récentes.
        $notifications = $db->fetchAll(
            "SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC LIMIT 5",
            [$userId]
        );

        $this->view('student.dashboard', compact('courses', 'stats', 'notifications'));
    }

    // Liste de tous les cours suivis par l'étudiant (/student/courses).
    public function myCourses(): void
    {
        $courses = $this->courseModel->getEnrolledCourses(Auth::id());
        $this->view('student.my-courses', compact('courses'));
    }

    // Lecteur de cours : affiche une leçon et le plan du cours (/student/learn/{courseId}).
    // Vérifie l'inscription, charge la leçon courante et l'historique de progression.
    public function learn(int $courseId): void
    {
        $db     = \App\Core\Database::getInstance();
        $userId = Auth::id();

        // Si l'étudiant n'est pas inscrit, on le redirige vers le catalogue.
        if (!$this->courseModel->isEnrolled($courseId, $userId)) {
            $this->redirect('/courses');
        }

        $course   = $this->courseModel->find($courseId);            // Infos du cours.
        $chapters = $this->courseModel->getChapters($courseId);     // Plan du cours (chapitres + leçons).

        // Inscription de l'étudiant à ce cours (contient last_lesson_id et progress_percent).
        $enrollment = $db->fetch(
            "SELECT * FROM enrollments WHERE course_id = ? AND student_id = ?",
            [$courseId, $userId]
        );

        // Liste de toutes les leçons déjà terminées par l'étudiant (pour cocher dans la sidebar).
        $progress     = $db->fetchAll(
            "SELECT * FROM lesson_progress WHERE enrollment_id = ?",
            [$enrollment['id']]
        );
        $completedIds = array_column($progress, 'lesson_id'); // Tableau des ids de leçons complètes.

        // Détermine quelle leçon afficher : celle dans l'URL, sinon la dernière visitée, sinon la première.
        $lessonId = (int)($_GET['lesson'] ?? 0)
            ?: ($enrollment['last_lesson_id']
                ?? ($chapters[0]['lessons'][0]['id'] ?? 0));

        // Charge la leçon avec ses données vidéo (chemin fichier OU url externe).
        $lesson = $lessonId
            ? $db->fetch(
                "SELECT l.*, v.file_path as video_path, v.url as video_url
                 FROM lessons l LEFT JOIN videos v ON v.lesson_id = l.id
                 WHERE l.id = ?",
                [$lessonId]
            )
            : null;

        $this->view('student.learn', compact('course', 'chapters', 'enrollment', 'completedIds', 'lesson'));
    }

    // Marque une leçon comme terminée (appelé en AJAX par le bouton "Terminer").
    // Met à jour la progression et renvoie le nouveau pourcentage en JSON.
    public function markLesson(): void
    {
        $this->validateCsrf(); // Protection CSRF (requête POST).

        $db           = \App\Core\Database::getInstance();
        $enrollmentId = (int)$this->input('enrollment_id'); // Id de l'inscription.
        $lessonId     = (int)$this->input('lesson_id');     // Id de la leçon à marquer.

        // Vérifie que l'inscription appartient bien à l'étudiant connecté (sécurité).
        $enrollment = $db->fetch(
            "SELECT * FROM enrollments WHERE id = ? AND student_id = ?",
            [$enrollmentId, Auth::id()]
        );
        if (!$enrollment) { $this->json(['error' => 'Unauthorized'], 403); }

        // Insère ou met à jour la progression (ON DUPLICATE KEY = pas de doublon si déjà fait).
        $db->query(
            "INSERT INTO lesson_progress (enrollment_id, lesson_id, is_completed, completed_at)
             VALUES (?, ?, 1, NOW())
             ON DUPLICATE KEY UPDATE is_completed = 1, completed_at = NOW()",
            [$enrollmentId, $lessonId]
        );

        // Met à jour la dernière leçon visitée (pour reprendre au bon endroit).
        $db->query("UPDATE enrollments SET last_lesson_id = ? WHERE id = ?", [$lessonId, $enrollmentId]);

        // Recalcule le pourcentage global d'avancement (et génère un certificat si 100%).
        $this->courseModel->updateProgress($enrollmentId);

        // Lit le nouveau pourcentage pour le renvoyer au JavaScript.
        $updated = $db->fetch("SELECT progress_percent FROM enrollments WHERE id = ?", [$enrollmentId]);
        $this->json(['success' => true, 'progress' => $updated['progress_percent']]);
    }

    // Affiche les certificats de l'étudiant (/student/certificates).
    public function certificates(): void
    {
        $db    = \App\Core\Database::getInstance();
        $certs = $db->fetchAll(
            "SELECT cert.*, c.title, c.thumbnail
             FROM certificates cert JOIN courses c ON c.id = cert.course_id
             WHERE cert.student_id = ? ORDER BY cert.issued_at DESC",
            [Auth::id()]
        );
        $this->view('student.certificates', compact('certs'));
    }

    // Gère l'inscription à un cours (/student/enroll/{courseId}).
    // Si le cours est gratuit → inscription directe. Si payant → redirection vers Stripe.
    public function enroll(int $courseId): void
    {
        $course = $this->courseModel->find($courseId);
        if (!$course) { $this->redirect('/courses'); } // Cours inexistant → catalogue.

        if ($course['price'] > 0) {
            // Cours payant → passage par le PaymentController (Stripe Checkout).
            $this->redirect("/student/checkout/{$courseId}");
        }

        // Cours gratuit → inscription immédiate.
        $this->courseModel->enroll($courseId, Auth::id());
        \App\Core\Session::flash('success', 'Inscription réussie ! Bon apprentissage.');
        $this->redirect("/student/learn/{$courseId}");
    }

    // Affiche la page d'un quiz (/student/quiz/{quizId}).
    // Charge le quiz avec ses questions ET les passages précédents de l'étudiant.
    public function quiz(int $quizId): void
    {
        $quizModel = new Quiz();
        $quiz      = $quizModel->getWithQuestions($quizId); // Quiz + questions + réponses.
        if (!$quiz) { $this->redirect('/student'); }        // Quiz inexistant → tableau de bord.

        $previous = $quizModel->getStudentResults(Auth::id(), $quizId); // Historique des passages.
        $this->view('student.quiz', compact('quiz', 'previous'));
    }

    // Soumet les réponses d'un quiz (appelé en AJAX lors de la validation du formulaire).
    // Renvoie le résultat (score, réussi/échoué, détail) en JSON.
    public function submitQuiz(): void
    {
        $this->validateCsrf(); // Protection CSRF.

        $quizId  = (int)$this->input('quiz_id');
        $answers = $_POST['answers'] ?? []; // Tableau [question_id => [answer_id, ...]] envoyé par le formulaire.

        $quizModel = new Quiz();
        $result    = $quizModel->submitResult(Auth::id(), $quizId, $answers); // Correction + enregistrement.
        $this->json(['success' => true, 'result' => $result]);
    }
}
