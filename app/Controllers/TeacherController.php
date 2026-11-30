<?php
// app/Controllers/TeacherController.php
// ============================================================
//  CONTRÔLEUR FORMATEUR
//  Gère l'espace /teacher : tableau de bord, création et édition
//  de ses propres cours, ajout de chapitres et de leçons.
//  Accès réservé aux utilisateurs avec role_id ≤ 2 (teacher ou admin).
// ============================================================

namespace App\Controllers;
use App\Core\{Controller, Auth, Session};
use App\Models\Course;

class TeacherController extends Controller
{
    public function __construct() { Auth::requireRole('teacher'); } // Bloque les étudiants (role_id = 3).

    // Tableau de bord formateur (/teacher).
    // Affiche ses cours, le nombre d'étudiants inscrits et son revenu total.
    public function dashboard(): void
    {
        $db     = \App\Core\Database::getInstance();
        $userId = Auth::id(); // Id du formateur connecté.

        $courses = (new Course())->getByTeacher($userId); // Ses cours uniquement.

        $stats = [
            'courses'  => count($courses),
            // Nombre d'étudiants distincts inscrits à ses cours.
            'students' => $db->fetch(
                "SELECT COUNT(DISTINCT e.student_id) as c
                 FROM enrollments e JOIN courses c ON c.id = e.course_id
                 WHERE c.teacher_id = ?",
                [$userId]
            )['c'] ?? 0,
            // Somme des paiements complétés pour ses cours.
            'revenue'  => $db->fetch(
                "SELECT SUM(p.amount) as s
                 FROM payments p JOIN courses c ON c.id = p.course_id
                 WHERE c.teacher_id = ? AND p.status = 'completed'",
                [$userId]
            )['s'] ?? 0,
        ];

        $this->view('teacher.dashboard', compact('courses', 'stats'));
    }

    // Affiche le formulaire de création d'un nouveau cours (/teacher/course/create en GET).
    public function createCourse(): void
    {
        $db         = \App\Core\Database::getInstance();
        $categories = $db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY name"); // Pour le select de catégorie.
        $this->view('teacher.course-form', compact('categories'));
    }

    // Traite le formulaire de création de cours (/teacher/course/store en POST).
    // Crée le cours en brouillon (status = 'draft') et redirige vers l'éditeur.
    public function storeCourse(): void
    {
        $this->validateCsrf(); // Protection anti-CSRF.

        $courseModel = new Course();
        $thumbnail   = $this->uploadFile('thumbnail', 'thumbnails', ['jpg','jpeg','png','webp']); // Upload de l'image.
        $slug        = $this->createSlug($this->sanitize($this->input('title', ''))); // Slug URL-friendly.

        $id = $courseModel->create([
            'teacher_id'        => Auth::id(),                              // Le formateur est l'auteur.
            'category_id'       => (int)$this->input('category_id'),
            'title'             => $this->sanitize($this->input('title', '')),
            'slug'              => $slug . '-' . time(),                   // Slug unique grâce au timestamp.
            'description'       => $this->sanitize($this->input('description', '')),
            'short_description' => $this->sanitize($this->input('short_description', '')),
            'price'             => (float)$this->input('price', 0),        // 0 = cours gratuit.
            'level'             => $this->input('level', 'debutant'),
            'thumbnail'         => $thumbnail ?? '/assets/images/default-course.jpg', // Image par défaut si aucun upload.
            'requirements'      => $this->sanitize($this->input('requirements', '')),
            'objectives'        => $this->sanitize($this->input('objectives', '')),
            'status'            => 'draft',                                // Toujours brouillon à la création.
        ]);

        Session::flash('success', 'Cours créé avec succès !');
        $this->redirect("/teacher/course/{$id}/edit"); // Redirige vers l'éditeur du cours.
    }

    // Affiche l'éditeur d'un cours existant (/teacher/course/{id}/edit en GET).
    // Vérifie que le cours appartient bien au formateur connecté.
    public function editCourse(int $id): void
    {
        $db     = \App\Core\Database::getInstance();
        $course = (new Course())->find($id);

        // Sécurité : un formateur ne peut modifier que SES cours.
        if (!$course || $course['teacher_id'] !== Auth::id()) $this->redirect('/teacher');

        $categories = $db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY name");
        $chapters   = (new Course())->getChapters($id); // Plan du cours (chapitres + leçons).

        $this->view('teacher.course-edit', compact('course', 'categories', 'chapters'));
    }

    // Traite la mise à jour d'un cours (/teacher/course/{id}/update en POST).
    // Si le formateur clique "Soumettre pour validation", le statut passe à 'pending'.
    public function updateCourse(int $id): void
    {
        $this->validateCsrf();
        $courseModel = new Course();
        $course      = $courseModel->find($id);

        // Vérification de propriété.
        if (!$course || $course['teacher_id'] !== Auth::id()) $this->redirect('/teacher');

        $data = [
            'category_id'       => (int)$this->input('category_id'),
            'title'             => $this->sanitize($this->input('title', '')),
            'description'       => $this->sanitize($this->input('description', '')),
            'short_description' => $this->sanitize($this->input('short_description', '')),
            'price'             => (float)$this->input('price', 0),
            'level'             => $this->input('level', 'debutant'),
            'requirements'      => $this->sanitize($this->input('requirements', '')),
            'objectives'        => $this->sanitize($this->input('objectives', '')),
        ];

        $thumb = $this->uploadFile('thumbnail', 'thumbnails', ['jpg','jpeg','png','webp']);
        if ($thumb) $data['thumbnail'] = $thumb; // Met à jour l'image seulement si un nouveau fichier est envoyé.

        // Si le bouton "Soumettre pour validation" est cliqué, passe le statut à 'pending' (en attente admin).
        if ($this->input('submit_review')) $data['status'] = 'pending';

        $courseModel->update($id, $data);
        Session::flash('success', 'Cours mis à jour !');
        $this->redirect("/teacher/course/{$id}/edit");
    }

    // Ajoute un chapitre à un cours via une requête AJAX (/teacher/chapter/{courseId}/add en POST).
    // Renvoie l'id du chapitre créé en JSON.
    public function addChapter(int $courseId): void
    {
        $this->validateCsrf();
        $db     = \App\Core\Database::getInstance();
        $course = (new Course())->find($courseId);

        // Vérification de propriété avant d'ajouter.
        if (!$course || $course['teacher_id'] !== Auth::id()) { $this->json(['error' => 'Unauthorized'], 403); }

        // Insère le chapitre avec un sort_order = max actuel + 1 (mis en dernier automatiquement).
        $db->query(
            "INSERT INTO chapters (course_id, title, sort_order)
             VALUES (?, ?, (SELECT COALESCE(MAX(sort_order), 0) + 1 FROM chapters c2 WHERE c2.course_id = ?))",
            [$courseId, $this->sanitize($this->input('title', 'Nouveau chapitre')), $courseId]
        );

        $this->json(['success' => true, 'id' => $db->lastInsertId()]);
    }

    // Ajoute une leçon à un chapitre via une requête AJAX (/teacher/lesson/{chapterId}/add en POST).
    // Renvoie l'id de la leçon créée en JSON.
    public function addLesson(int $chapterId): void
    {
        $this->validateCsrf();
        $db = \App\Core\Database::getInstance();

        // sort_order = max + 1 pour mettre la leçon en dernière position du chapitre.
        $db->query(
            "INSERT INTO lessons (chapter_id, title, type, sort_order)
             VALUES (?, ?, ?, (SELECT COALESCE(MAX(sort_order), 0) + 1 FROM lessons l2 WHERE l2.chapter_id = ?))",
            [$chapterId, $this->sanitize($this->input('title', 'Nouvelle leçon')), $this->input('type', 'video'), $chapterId]
        );

        $this->json(['success' => true, 'id' => $db->lastInsertId()]);
    }

    // Génère un slug URL-friendly à partir d'un titre (ex : "Mon Cours PHP" → "mon-cours-php").
    // Convertit les accents et remplace les caractères spéciaux par des tirets.
    private function createSlug(string $text): string
    {
        $text = strtolower($text);                                    // Tout en minuscules.
        $text = preg_replace('/[éèêë]/', 'e', $text);                // Remplace les é,è,ê,ë par e.
        $text = preg_replace('/[àâä]/', 'a', $text);                 // Remplace les à,â,ä par a.
        $text = preg_replace('/[îï]/', 'i', $text);
        $text = preg_replace('/[ôö]/', 'o', $text);
        $text = preg_replace('/[ùûü]/', 'u', $text);
        $text = preg_replace('/[ç]/', 'c', $text);
        $text = preg_replace('/[^a-z0-9\-]/', '-', $text);           // Tout sauf lettres/chiffres/tirets → tiret.
        return trim(preg_replace('/-+/', '-', $text), '-');          // Supprime les tirets multiples et ceux en bord.
    }
}
