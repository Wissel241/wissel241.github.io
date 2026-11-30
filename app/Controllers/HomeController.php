<?php
// app/Controllers/HomeController.php
// ============================================================
//  CONTRÔLEUR DES PAGES PUBLIQUES
//  Gère les pages accessibles sans connexion :
//  accueil, catalogue des cours, et détail d'un cours.
// ============================================================

namespace App\Controllers;
use App\Core\Controller;
use App\Models\Course;

class HomeController extends Controller
{
    // Affiche la page d'accueil (/).
    // Charge les cours mis en avant, les catégories et les statistiques globales.
    public function index(): void
    {
        $courseModel = new Course();
        $featured    = $courseModel->getFeatured(6); // Les 6 cours mis en avant (is_featured = 1).

        $db = \App\Core\Database::getInstance();

        // Liste des catégories avec le nombre de cours publiés dans chacune.
        $categories = $db->fetchAll(
            "SELECT c.*, COUNT(co.id) as course_count
             FROM categories c
             LEFT JOIN courses co ON co.category_id = c.id AND co.status = 'published'
             GROUP BY c.id ORDER BY c.sort_order"
        );

        // Chiffres affichés dans la section "stats" de la page d'accueil.
        $stats = [
            'students' => $db->fetch("SELECT COUNT(*) as c FROM users WHERE role_id = 3")['c'] ?? 0,
            'courses'  => $db->fetch("SELECT COUNT(*) as c FROM courses WHERE status = 'published'")['c'] ?? 0,
            'teachers' => $db->fetch("SELECT COUNT(*) as c FROM users WHERE role_id = 2 AND is_active = 1")['c'] ?? 0,
        ];

        $this->view('home.index', compact('featured', 'categories', 'stats'));
    }

    // Affiche le catalogue des cours (/courses).
    // Supporte les filtres : catégorie, niveau, recherche textuelle et pagination.
    public function courses(): void
    {
        $courseModel = new Course();
        $db          = \App\Core\Database::getInstance();

        // Récupère les filtres envoyés dans l'URL (ex : /courses?category=dev&level=debutant&search=php).
        $filters = [
            'category' => $_GET['category'] ?? '', // Slug de la catégorie.
            'level'    => $_GET['level']    ?? '', // debutant / intermediaire / avance.
            'search'   => $_GET['search']   ?? '', // Texte recherché.
        ];
        $page = max(1, (int)($_GET['page'] ?? 1)); // Numéro de page (min 1).

        $result     = $courseModel->getPublished($page, 12, $filters); // 12 cours par page.
        $categories = $db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order"); // Pour les filtres.

        // Fusionne les résultats paginés, les catégories et les filtres actifs pour la vue.
        $this->view('home.courses', array_merge($result, compact('categories', 'filters')));
    }

    // Affiche le détail d'un cours via son slug dans l'URL (/courses/{slug}).
    // Charge aussi les chapitres, les avis et vérifie si l'utilisateur est inscrit.
    public function courseDetail(string $slug): void
    {
        $db = \App\Core\Database::getInstance();

        // Récupère le cours avec les infos du formateur et de la catégorie (via JOIN).
        $course = $db->fetch(
            "SELECT c.*, u.first_name, u.last_name, u.bio as teacher_bio, u.avatar as teacher_avatar,
                    cat.name as category_name
             FROM courses c
             JOIN users u ON u.id = c.teacher_id
             JOIN categories cat ON cat.id = c.category_id
             WHERE c.slug = ? AND c.status = 'published'",
            [$slug]
        );

        // Cours introuvable ou non publié → page 404.
        if (!$course) {
            http_response_code(404);
            $this->view('errors.404');
            return;
        }

        $courseModel = new Course();
        $chapters    = $courseModel->getChapters($course['id']); // Chapitres + leçons du cours.

        // Vérifie si l'utilisateur connecté est déjà inscrit à ce cours.
        $isEnrolled = \App\Core\Auth::check()
            ? $courseModel->isEnrolled($course['id'], \App\Core\Auth::id())
            : false; // Non connecté = pas inscrit.

        // Récupère les 10 derniers avis sur ce cours (avec prénom/nom/avatar de l'auteur).
        $ratings = $db->fetchAll(
            "SELECT r.*, u.first_name, u.last_name, u.avatar
             FROM ratings r JOIN users u ON u.id = r.student_id
             WHERE r.course_id = ? ORDER BY r.created_at DESC LIMIT 10",
            [$course['id']]
        );

        $this->view('home.course-detail', compact('course', 'chapters', 'isEnrolled', 'ratings'));
    }
}
