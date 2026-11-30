<?php
// app/Controllers/AdminController.php
// ============================================================
//  CONTRÔLEUR ADMINISTRATEUR
//  Gère tout l'espace /admin : tableau de bord, gestion des
//  utilisateurs, des cours (CRUD complet + médias), des chapitres,
//  leçons, vidéos, documents, et catégories.
//  Accès réservé aux utilisateurs avec role_id = 1 (admin uniquement).
// ============================================================

namespace App\Controllers;
use App\Core\{Controller, Auth, Session};
use App\Models\{User, Course};

class AdminController extends Controller
{
    public function __construct() { Auth::requireRole('admin'); } // Bloque tous les non-admins.

    // ============================================================
    //  TABLEAU DE BORD
    // ============================================================

    // Affiche le tableau de bord admin (/admin).
    // Charge les statistiques globales, les derniers utilisateurs/cours et les inscriptions mensuelles.
    public function dashboard(): void
    {
        $db        = \App\Core\Database::getInstance();
        $userModel = new Course(); // Non utilisé, reste pour compatibilité éventuelle.

        // Compteurs globaux affichés sur le dashboard.
        $stats = [
            'users'    => $db->fetch("SELECT COUNT(*) as c FROM users")['c'] ?? 0,
            'students' => $db->fetch("SELECT COUNT(*) as c FROM users WHERE role_id = 3")['c'] ?? 0,
            'teachers' => $db->fetch("SELECT COUNT(*) as c FROM users WHERE role_id = 2")['c'] ?? 0,
            'courses'  => $db->fetch("SELECT COUNT(*) as c FROM courses")['c'] ?? 0,
            'revenue'  => $db->fetch("SELECT SUM(amount) as s FROM payments WHERE status = 'completed'")['s'] ?? 0,
            'pending'  => $db->fetch("SELECT COUNT(*) as c FROM courses WHERE status = 'pending'")['c'] ?? 0,
        ];

        // 10 derniers utilisateurs inscrits (avec leur nom de rôle).
        $recentUsers = $db->fetchAll(
            "SELECT u.*, r.name as role_name FROM users u JOIN roles r ON r.id = u.role_id ORDER BY u.created_at DESC LIMIT 10"
        );

        // 10 derniers cours créés (avec le nom du formateur).
        $recentCourses = $db->fetchAll(
            "SELECT c.*, u.first_name, u.last_name FROM courses c JOIN users u ON u.id = c.teacher_id ORDER BY c.created_at DESC LIMIT 10"
        );

        // Évolution mensuelle des inscriptions (12 derniers mois), pour un graphique.
        $monthlyStats = $db->fetchAll(
            "SELECT DATE_FORMAT(enrolled_at, '%Y-%m') as month, COUNT(*) as count FROM enrollments GROUP BY month ORDER BY month DESC LIMIT 12"
        );

        $this->view('admin.dashboard', compact('stats', 'recentUsers', 'recentCourses', 'monthlyStats'));
    }

    // ============================================================
    //  GESTION DES UTILISATEURS
    // ============================================================

    // Liste paginée des utilisateurs avec recherche (/admin/users).
    public function users(): void
    {
        $page   = max(1, (int)($_GET['page'] ?? 1)); // Numéro de page (minimum 1).
        $search = $_GET['search'] ?? '';             // Texte de recherche (prénom, nom, email).
        $result = (new User())->getAll($page, 20, $search); // 20 utilisateurs par page.
        $this->view('admin.users', $result + compact('search'));
    }

    // Active ou suspend un utilisateur (bascule is_active entre 0 et 1) via AJAX.
    public function toggleUser(int $id): void
    {
        $this->validateCsrf();
        $db   = \App\Core\Database::getInstance();
        $user = $db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
        if (!$user) { $this->json(['error' => 'Not found'], 404); }

        $newStatus = $user['is_active'] ? 0 : 1; // Inverse l'état actuel.
        $db->query("UPDATE users SET is_active = ? WHERE id = ?", [$newStatus, $id]);
        $this->json(['success' => true, 'is_active' => $newStatus]); // Le JS met à jour l'affichage.
    }

    // Supprime un utilisateur (et ses données en cascade grâce aux contraintes SQL).
    public function deleteUser(int $id): void
    {
        $this->validateCsrf();
        if ($id === Auth::id()) { $this->json(['error' => 'Cannot delete yourself'], 400); } // Sécurité : l'admin ne peut pas se supprimer lui-même.
        (new User())->delete($id);
        $this->json(['success' => true]);
    }

    // ============================================================
    //  GESTION DES COURS (LISTE + APPROBATION)
    // ============================================================

    // Liste de tous les cours, filtrable par statut (/admin/courses).
    public function courses(): void
    {
        $db     = \App\Core\Database::getInstance();
        // Liste blanche des valeurs autorisées → aucune valeur inconnue ne peut entrer dans le SQL.
        $allowed = ['published', 'pending', 'draft', 'rejected'];
        $status  = in_array($_GET['status'] ?? '', $allowed) ? $_GET['status'] : '';

        // Requête avec paramètre lié (?) si un filtre est actif, sans concaténation de variable.
        if ($status) {
            $courses = $db->fetchAll(
                "SELECT c.*, u.first_name, u.last_name, cat.name as category_name,
                        (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as student_count
                 FROM courses c
                 JOIN users u ON u.id = c.teacher_id
                 JOIN categories cat ON cat.id = c.category_id
                 WHERE c.status = ? ORDER BY c.created_at DESC",
                [$status]
            );
        } else {
            $courses = $db->fetchAll(
                "SELECT c.*, u.first_name, u.last_name, cat.name as category_name,
                        (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as student_count
                 FROM courses c
                 JOIN users u ON u.id = c.teacher_id
                 JOIN categories cat ON cat.id = c.category_id
                 ORDER BY c.created_at DESC"
            );
        }
        $this->view('admin.courses', compact('courses', 'status'));
    }

    // Approuve (publie) ou refuse un cours soumis par un formateur, via AJAX.
    // Envoie aussi une notification au formateur.
    public function approveCourse(int $id): void
    {
        $this->validateCsrf();
        $action = $this->input('action', 'publish');                   // 'publish' ou autre (→ refus).
        $status = $action === 'publish' ? 'published' : 'rejected';   // Statut final du cours.
        (new Course())->update($id, ['status' => $status]);

        // Notification envoyée au formateur pour l'informer de la décision.
        $course = (new Course())->find($id);
        if ($course) {
            $db  = \App\Core\Database::getInstance();
            $msg = $status === 'published'
                ? 'Votre cours a été approuvé et publié !'
                : 'Votre cours a été refusé.';
            $db->query(
                "INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, ?)",
                [$course['teacher_id'], 'Statut du cours', $msg, $status === 'published' ? 'success' : 'error']
            );
        }

        $this->json(['success' => true, 'status' => $status]);
    }

    // ============================================================
    //  GESTION DES CATÉGORIES
    // ============================================================

    // Affiche la liste des catégories avec le nombre de cours dans chacune (/admin/categories).
    public function categories(): void
    {
        $db         = \App\Core\Database::getInstance();
        $categories = $db->fetchAll(
            "SELECT c.*, COUNT(co.id) as course_count
             FROM categories c LEFT JOIN courses co ON co.category_id = c.id
             GROUP BY c.id ORDER BY c.sort_order"
        );
        $this->view('admin.categories', compact('categories'));
    }

    // Crée une nouvelle catégorie via AJAX (formulaire sur /admin/categories).
    public function storeCategory(): void
    {
        $this->validateCsrf();
        $db   = \App\Core\Database::getInstance();
        $name = $this->sanitize($this->input('name', ''));
        // Génère un slug à partir du nom : "Développement Web" → "developpement-web-1234567890".
        $slug = strtolower(preg_replace('/[^a-z0-9]/', '-', $name));
        $db->query(
            "INSERT INTO categories (name, slug, description, icon, color) VALUES (?, ?, ?, ?, ?)",
            [$name, $slug . '-' . time(), $this->sanitize($this->input('description', '')), $this->input('icon', 'book'), $this->input('color', '#2563EB')]
        );
        $this->json(['success' => true]);
    }

    // ============================================================
    //  CRUD COMPLET DES COURS (création, édition, suppression)
    // ============================================================

    // Affiche le formulaire de création d'un cours depuis l'admin (/admin/courses/create en GET).
    public function createCourse(): void
    {
        $db         = \App\Core\Database::getInstance();
        $categories = $db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY name");
        // L'admin peut choisir n'importe quel formateur (ou admin) comme auteur.
        $teachers   = $db->fetchAll("SELECT id, first_name, last_name FROM users WHERE role_id IN (1,2) ORDER BY first_name");
        $this->view('admin.course-form', compact('categories', 'teachers'));
    }

    // Traite la création d'un cours depuis l'admin (/admin/courses/store en POST).
    // Redirige vers l'éditeur riche pour ajouter le contenu.
    public function storeCourse(): void
    {
        $this->validateCsrf();
        $courseModel = new Course();
        $thumbnail   = $this->uploadFile('thumbnail', 'thumbnails', ['jpg','jpeg','png','webp','gif']);
        $title       = $this->sanitize($this->input('title', ''));

        $id = $courseModel->create([
            'teacher_id'        => (int)$this->input('teacher_id', Auth::id()), // Auteur choisi (ou l'admin lui-même).
            'category_id'       => (int)$this->input('category_id'),
            'title'             => $title,
            'slug'              => $this->createSlug($title) . '-' . time(), // Slug unique via timestamp.
            'description'       => $this->sanitize($this->input('description', '')),
            'short_description' => $this->sanitize($this->input('short_description', '')),
            'price'             => (float)$this->input('price', 0),
            'level'             => $this->input('level', 'debutant'),
            'language'          => $this->sanitize($this->input('language', 'Français')),
            'thumbnail'         => $thumbnail ?? '/assets/images/default-course.jpg',
            'status'            => $this->input('status', 'draft'),
            'is_featured'       => $this->input('is_featured') ? 1 : 0, // Mis en avant sur l'accueil ?
            'requirements'      => $this->sanitize($this->input('requirements', '')),
            'objectives'        => $this->sanitize($this->input('objectives', '')),
        ]);

        Session::flash('success', 'Cours créé. Ajoutez maintenant le contenu et les médias.');
        $this->redirect("/admin/courses/{$id}/edit"); // Vers l'éditeur riche.
    }

    // Affiche l'éditeur riche d'un cours (/admin/courses/{id}/edit en GET).
    // Charge les chapitres avec leurs leçons, vidéos et documents imbriqués.
    public function editCourse(int $id): void
    {
        $db     = \App\Core\Database::getInstance();
        $course = (new Course())->find($id);
        if (!$course) { Session::flash('error', 'Cours introuvable.'); $this->redirect('/admin/courses'); }

        $categories = $db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY name");
        $teachers   = $db->fetchAll("SELECT id, first_name, last_name FROM users WHERE role_id IN (1,2) ORDER BY first_name");
        $chapters   = (new Course())->getChapters($id);

        // Pour chaque leçon de chaque chapitre, on charge sa vidéo et ses documents.
        foreach ($chapters as &$ch) {
            foreach ($ch['lessons'] as &$l) {
                $l['video']     = $db->fetch("SELECT * FROM videos WHERE lesson_id = ? LIMIT 1", [$l['id']]);
                $l['documents'] = $db->fetchAll("SELECT * FROM documents WHERE lesson_id = ?", [$l['id']]);
            }
        }
        unset($ch, $l); // Libère les références (bonne pratique après foreach par référence).

        $this->view('admin.course-edit', compact('course', 'categories', 'teachers', 'chapters'));
    }

    // Traite la mise à jour des infos d'un cours (/admin/courses/{id}/update en POST).
    public function updateCourse(int $id): void
    {
        $this->validateCsrf();
        $courseModel = new Course();
        $course      = $courseModel->find($id);
        if (!$course) { Session::flash('error', 'Cours introuvable.'); $this->redirect('/admin/courses'); }

        $data = [
            'teacher_id'        => (int)$this->input('teacher_id', $course['teacher_id']),
            'category_id'       => (int)$this->input('category_id'),
            'title'             => $this->sanitize($this->input('title', '')),
            'description'       => $this->sanitize($this->input('description', '')),
            'short_description' => $this->sanitize($this->input('short_description', '')),
            'price'             => (float)$this->input('price', 0),
            'level'             => $this->input('level', 'debutant'),
            'language'          => $this->sanitize($this->input('language', 'Français')),
            'duration_hours'    => (int)$this->input('duration_hours', 0),
            'status'            => $this->input('status', 'draft'),
            'is_featured'       => $this->input('is_featured') ? 1 : 0,
            'requirements'      => $this->sanitize($this->input('requirements', '')),
            'objectives'        => $this->sanitize($this->input('objectives', '')),
        ];

        $thumb = $this->uploadFile('thumbnail', 'thumbnails', ['jpg','jpeg','png','webp','gif']);
        if ($thumb) $data['thumbnail'] = $thumb; // Remplace l'image uniquement si un nouveau fichier est envoyé.

        $preview = trim((string)$this->input('preview_video', ''));
        if ($preview !== '') $data['preview_video'] = $this->sanitize($preview); // URL de la vidéo de présentation.

        $courseModel->update($id, $data);
        Session::flash('success', 'Cours mis à jour.');
        $this->redirect("/admin/courses/{$id}/edit");
    }

    // Supprime un cours et tous ses fichiers physiques (/admin/courses/{id}/delete en POST).
    // La suppression en cascade (SQL) retire chapitres, leçons, inscriptions, etc.
    public function deleteCourse(int $id): void
    {
        $this->validateCsrf();
        $db = \App\Core\Database::getInstance();

        // Supprime les fichiers physiques (images, vidéos, documents) AVANT la suppression SQL.
        $course = (new Course())->find($id);
        if ($course) { $this->deleteUpload($course['thumbnail'] ?? null); } // Supprime la miniature.

        // Collecte les chemins de toutes les vidéos et documents liés au cours.
        $files = $db->fetchAll("
            SELECT v.file_path FROM videos v JOIN lessons l ON l.id = v.lesson_id JOIN chapters c ON c.id = l.chapter_id WHERE c.course_id = ?
            UNION ALL
            SELECT d.file_path FROM documents d JOIN lessons l ON l.id = d.lesson_id JOIN chapters c ON c.id = l.chapter_id WHERE c.course_id = ?
        ", [$id, $id]);
        foreach ($files as $f) { $this->deleteUpload($f['file_path']); } // Supprime chaque fichier.

        (new Course())->delete($id); // CASCADE SQL : supprime chapitres, leçons, médias, inscriptions…
        Session::flash('success', 'Cours supprimé.');
        $this->redirect('/admin/courses');
    }

    // ============================================================
    //  CHAPITRES
    // ============================================================

    // Ajoute un chapitre à un cours (/admin/courses/{courseId}/chapter/add en POST).
    public function addChapter(int $courseId): void
    {
        $this->validateCsrf();
        $db = \App\Core\Database::getInstance();
        // Insère le chapitre en dernière position (sort_order = max + 1).
        $db->query(
            "INSERT INTO chapters (course_id, title, sort_order)
             VALUES (?, ?, (SELECT * FROM (SELECT COALESCE(MAX(sort_order),0)+1 FROM chapters WHERE course_id = ?) x))",
            [$courseId, $this->sanitize($this->input('title', 'Nouveau chapitre')), $courseId]
        );
        Session::flash('success', 'Chapitre ajouté.');
        $this->redirect("/admin/courses/{$courseId}/edit");
    }

    // Supprime un chapitre (et ses leçons en cascade) (/admin/chapter/{id}/delete en POST).
    public function deleteChapter(int $id): void
    {
        $this->validateCsrf();
        $courseId = (int)$this->input('course_id'); // Nécessaire pour la redirection.
        \App\Core\Database::getInstance()->query("DELETE FROM chapters WHERE id = ?", [$id]);
        Session::flash('success', 'Chapitre supprimé.');
        $this->redirect("/admin/courses/{$courseId}/edit");
    }

    // ============================================================
    //  LEÇONS
    // ============================================================

    // Ajoute une leçon à un chapitre (/admin/chapter/{chapterId}/lesson/add en POST).
    public function addLesson(int $chapterId): void
    {
        $this->validateCsrf();
        $courseId = (int)$this->input('course_id');
        $db       = \App\Core\Database::getInstance();
        // Insère la leçon en dernière position dans le chapitre.
        $db->query(
            "INSERT INTO lessons (chapter_id, title, type, sort_order)
             VALUES (?, ?, ?, (SELECT * FROM (SELECT COALESCE(MAX(sort_order),0)+1 FROM lessons WHERE chapter_id = ?) x))",
            [$chapterId, $this->sanitize($this->input('title', 'Nouvelle leçon')), $this->input('type', 'text'), $chapterId]
        );
        Session::flash('success', 'Leçon ajoutée.');
        $this->redirect("/admin/courses/{$courseId}/edit");
    }

    // Met à jour le contenu d'une leçon (titre, texte, type, durée, accès libre).
    public function updateLesson(int $id): void
    {
        $this->validateCsrf();
        $courseId = (int)$this->input('course_id');
        \App\Core\Database::getInstance()->query(
            "UPDATE lessons SET title = ?, content = ?, type = ?, duration_minutes = ?, is_free = ? WHERE id = ?",
            [
                $this->sanitize($this->input('title', '')),
                $this->sanitize($this->input('content', '')),   // Contenu texte de la leçon (HTML ou Markdown).
                $this->input('type', 'text'),                   // Type : text, video, quiz…
                (int)$this->input('duration_minutes', 0),       // Durée estimée en minutes.
                $this->input('is_free') ? 1 : 0,               // 1 = accessible sans inscription (prévisualisation).
                $id,
            ]
        );
        Session::flash('success', 'Leçon mise à jour.');
        $this->redirect("/admin/courses/{$courseId}/edit");
    }

    // Supprime une leçon (et ses médias en cascade).
    public function deleteLesson(int $id): void
    {
        $this->validateCsrf();
        $courseId = (int)$this->input('course_id');
        \App\Core\Database::getInstance()->query("DELETE FROM lessons WHERE id = ?", [$id]);
        Session::flash('success', 'Leçon supprimée.');
        $this->redirect("/admin/courses/{$courseId}/edit");
    }

    // ============================================================
    //  MÉDIAS : VIDÉOS
    // ============================================================

    // Ajoute ou remplace la vidéo d'une leçon (fichier uploadé OU URL externe Youtube/Vimeo).
    public function uploadVideo(int $lessonId): void
    {
        $this->validateCsrf();
        $courseId = (int)$this->input('course_id');
        $db       = \App\Core\Database::getInstance();

        $url  = trim((string)$this->input('video_url', ''));                            // URL externe (YouTube, Vimeo…).
        $file = $this->uploadFile('video_file', 'videos', ['mp4','webm','ogg','mov','m4v']); // Fichier local.

        // Aucun des deux n'a été fourni → erreur.
        if (!$url && !$file) {
            Session::flash('error', 'Fournis un fichier vidéo (mp4/webm...) ou une URL (YouTube, Vimeo...).');
            $this->redirect("/admin/courses/{$courseId}/edit");
        }

        $existing = $db->fetch("SELECT id FROM videos WHERE lesson_id = ?", [$lessonId]);
        if ($existing) {
            // Une vidéo existe déjà → on met à jour.
            if ($file) $db->query("UPDATE videos SET file_path = ? WHERE lesson_id = ?", [$file, $lessonId]);
            if ($url)  $db->query("UPDATE videos SET url = ? WHERE lesson_id = ?", [$url, $lessonId]);
        } else {
            // Pas de vidéo → on insère (url peut être null si c'est un fichier).
            $db->query("INSERT INTO videos (lesson_id, file_path, url) VALUES (?, ?, ?)", [$lessonId, $file, $url ?: null]);
        }

        // Met à jour le type de la leçon pour refléter qu'elle contient maintenant une vidéo.
        $db->query("UPDATE lessons SET type = 'video' WHERE id = ?", [$lessonId]);
        Session::flash('success', 'Vidéo enregistrée.');
        $this->redirect("/admin/courses/{$courseId}/edit");
    }

    // Supprime une vidéo (fichier physique + ligne en base).
    public function deleteVideo(int $id): void
    {
        $this->validateCsrf();
        $courseId = (int)$this->input('course_id');
        $db       = \App\Core\Database::getInstance();
        $video    = $db->fetch("SELECT * FROM videos WHERE id = ?", [$id]);
        if ($video) { $this->deleteUpload($video['file_path']); } // Supprime le fichier sur disque.
        $db->query("DELETE FROM videos WHERE id = ?", [$id]);
        Session::flash('success', 'Vidéo supprimée.');
        $this->redirect("/admin/courses/{$courseId}/edit");
    }

    // ============================================================
    //  MÉDIAS : DOCUMENTS ET IMAGES
    // ============================================================

    // Upload un document (PDF, Office, image…) et le lie à une leçon.
    public function uploadDocument(int $lessonId): void
    {
        $this->validateCsrf();
        $courseId = (int)$this->input('course_id');
        // Formats acceptés : documents Office, PDF, images, archives.
        $path = $this->uploadFile('document', 'documents', ['pdf','doc','docx','ppt','pptx','xls','xlsx','zip','jpg','jpeg','png','webp','gif']);

        if (!$path) {
            Session::flash('error', 'Fichier invalide ou trop volumineux (vérifiez le format et la taille).');
            $this->redirect("/admin/courses/{$courseId}/edit");
        }

        $origName = $_FILES['document']['name'] ?? 'Document';          // Nom d'origine du fichier.
        $title    = $this->sanitize($this->input('doc_title', '')) ?: $origName; // Titre personnalisé ou nom du fichier.
        $size     = (int)($_FILES['document']['size'] ?? 0);             // Taille en octets.
        $type     = strtolower(pathinfo($origName, PATHINFO_EXTENSION)); // Extension (ex : "pdf").

        \App\Core\Database::getInstance()->query(
            "INSERT INTO documents (lesson_id, title, file_path, file_size, file_type) VALUES (?, ?, ?, ?, ?)",
            [$lessonId, $title, $path, $size, $type]
        );

        Session::flash('success', 'Fichier ajouté.');
        $this->redirect("/admin/courses/{$courseId}/edit");
    }

    // Supprime un document (fichier physique + ligne en base).
    public function deleteDocument(int $id): void
    {
        $this->validateCsrf();
        $courseId = (int)$this->input('course_id');
        $db       = \App\Core\Database::getInstance();
        $doc      = $db->fetch("SELECT * FROM documents WHERE id = ?", [$id]);
        if ($doc) { $this->deleteUpload($doc['file_path']); } // Supprime le fichier sur disque.
        $db->query("DELETE FROM documents WHERE id = ?", [$id]);
        Session::flash('success', 'Fichier supprimé.');
        $this->redirect("/admin/courses/{$courseId}/edit");
    }

    // ============================================================
    //  HELPERS PRIVÉS
    // ============================================================

    // Supprime un fichier uploadé du disque à partir de son chemin web (ex: /assets/uploads/thumbnails/xxx.jpg).
    // N'agit que sur les chemins qui commencent par /assets/uploads/ (sécurité).
    private function deleteUpload(?string $webPath): void
    {
        if (!$webPath || !str_starts_with($webPath, '/assets/uploads/')) return; // Ignore les chemins invalides.
        $full = BASE_PATH . '/public' . $webPath; // Chemin absolu sur le disque.
        if (is_file($full)) @unlink($full);       // Supprime le fichier (@unlink ignore l'erreur si déjà absent).
    }

    // Génère un slug URL-friendly à partir d'un titre (ex : "Mon Cours PHP" → "mon-cours-php").
    private function createSlug(string $text): string
    {
        $text = strtolower($text);
        // Remplace les caractères accentués par leur équivalent ASCII.
        $text = strtr($text, ['é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','à'=>'a','â'=>'a','ä'=>'a','î'=>'i','ï'=>'i','ô'=>'o','ö'=>'o','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c']);
        $text = preg_replace('/[^a-z0-9\-]/', '-', $text);          // Tout caractère non alphanumérque → tiret.
        return trim(preg_replace('/-+/', '-', $text), '-') ?: 'cours'; // Supprime les tirets multiples et ceux en bord.
    }
}
