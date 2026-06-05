<?php
// app/Models/Course.php
// ============================================================
//  MODÈLE COURS
//  Gère tout ce qui touche aux cours : liste, détail, chapitres,
//  leçons, inscriptions, progression et certificats.
// ============================================================

namespace App\Models;
use App\Core\Model;

class Course extends Model
{
    protected string $table = 'courses'; // Nom de la table en base de données.

    // Renvoie un cours avec de nombreux détails joints (formateur, catégorie, compteurs).
    // Utilisé pour l'affichage détaillé d'un cours.
    public function getWithDetails(int $id): ?array
    {
        return $this->db->fetch("
            SELECT c.*, u.first_name, u.last_name, u.avatar as teacher_avatar,
                   cat.name as category_name, cat.slug as category_slug, cat.color as category_color,
                   (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as student_count,
                   (SELECT COUNT(*) FROM chapters WHERE course_id = c.id) as chapter_count,
                   (SELECT COUNT(*) FROM lessons l JOIN chapters ch ON ch.id = l.chapter_id WHERE ch.course_id = c.id) as lesson_count
            FROM courses c
            JOIN users u ON u.id = c.teacher_id
            JOIN categories cat ON cat.id = c.category_id
            WHERE c.id = ?
        ", [$id]);
    }

    // Renvoie les cours publiés, paginés et filtrables (catégorie, niveau, recherche texte).
    // Utilisé sur la page catalogue public /courses.
    public function getPublished(int $page = 1, int $perPage = 12, array $filters = []): array
    {
        $where  = ["c.status = 'published'"]; // Condition de base : seulement les cours publiés.
        $params = [];

        // Filtre par catégorie (slug de la catégorie dans l'URL, ex : "developpement-web").
        if (!empty($filters['category'])) {
            $where[]  = "cat.slug = ?";
            $params[] = $filters['category'];
        }

        // Filtre par niveau (debutant, intermediaire, avance).
        if (!empty($filters['level'])) {
            $where[]  = "c.level = ?";
            $params[] = $filters['level'];
        }

        // Recherche textuelle dans le titre et la description.
        if (!empty($filters['search'])) {
            $where[]  = "(c.title LIKE ? OR c.description LIKE ?)";
            $params[] = "%{$filters['search']}%"; // % = n'importe quels caractères avant.
            $params[] = "%{$filters['search']}%"; // Même valeur pour les deux colonnes.
        }

        $whereStr = implode(' AND ', $where); // Assemble toutes les conditions avec AND.
        $sql = "SELECT c.*, u.first_name, u.last_name, cat.name as category_name, cat.color as category_color,
                (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as student_count
                FROM courses c
                JOIN users u ON u.id = c.teacher_id
                JOIN categories cat ON cat.id = c.category_id
                WHERE $whereStr ORDER BY c.created_at DESC";
        return $this->paginate($sql, $params, $page, $perPage); // Pagination via le modèle parent.
    }

    // Renvoie tous les cours créés par un formateur donné (pour l'espace teacher).
    public function getByTeacher(int $teacherId): array
    {
        return $this->db->fetchAll("
            SELECT c.*, cat.name as category_name,
                   (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as student_count
            FROM courses c JOIN categories cat ON cat.id = c.category_id
            WHERE c.teacher_id = ? ORDER BY c.created_at DESC
        ", [$teacherId]);
    }

    // Renvoie les cours mis en avant (is_featured = 1), triés par note décroissante.
    // Utilisé sur la page d'accueil.
    public function getFeatured(int $limit = 6): array
    {
        return $this->db->fetchAll("
            SELECT c.*, u.first_name, u.last_name, cat.name as category_name, cat.color as category_color,
                   (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as student_count
            FROM courses c
            JOIN users u ON u.id = c.teacher_id
            JOIN categories cat ON cat.id = c.category_id
            WHERE c.status = 'published' AND c.is_featured = 1
            ORDER BY c.rating_avg DESC LIMIT ?
        ", [$limit]);
    }

    // Renvoie les compteurs de cours par statut (pour le tableau de bord admin).
    public function getStats(): array
    {
        return [
            'total'     => $this->count(),                      // Tous les cours.
            'published' => $this->count("status = 'published'"), // Cours publiés (visibles).
            'pending'   => $this->count("status = 'pending'"),   // En attente de validation admin.
            'draft'     => $this->count("status = 'draft'"),     // Brouillons (non soumis).
        ];
    }

    // Renvoie la liste des chapitres d'un cours, chacun avec ses leçons imbriquées.
    // Structure retournée : [{ id, title, ..., lessons: [{id, title, ...}, ...] }, ...]
    public function getChapters(int $courseId): array
    {
        $chapters = $this->db->fetchAll(
            "SELECT * FROM chapters WHERE course_id = ? ORDER BY sort_order",
            [$courseId]
        );
        foreach ($chapters as &$chapter) {
            // Pour chaque chapitre, on charge ses leçons triées par ordre d'affichage.
            $chapter['lessons'] = $this->db->fetchAll(
                "SELECT * FROM lessons WHERE chapter_id = ? ORDER BY sort_order",
                [$chapter['id']]
            );
        }
        return $chapters;
    }

    // Vérifie si un étudiant est déjà inscrit à un cours. Renvoie true/false.
    public function isEnrolled(int $courseId, int $userId): bool
    {
        return (bool)$this->db->fetch(
            "SELECT id FROM enrollments WHERE course_id = ? AND student_id = ?",
            [$courseId, $userId]
        );
    }

    // Inscrit un étudiant à un cours. Si l'inscription existe déjà, ne la duplique pas.
    // Renvoie l'id de l'inscription (existante ou nouvellement créée).
    public function enroll(int $courseId, int $userId): int
    {
        $db       = $this->db;
        $existing = $db->fetch(
            "SELECT id FROM enrollments WHERE course_id = ? AND student_id = ?",
            [$courseId, $userId]
        );
        if ($existing) return $existing['id']; // Déjà inscrit → on renvoie l'id existant.
        $db->query("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)", [$userId, $courseId]);
        return (int)$db->lastInsertId(); // Id de la nouvelle inscription.
    }

    // Renvoie tous les cours auxquels un étudiant est inscrit, avec son avancement.
    public function getEnrolledCourses(int $userId): array
    {
        return $this->db->fetchAll("
            SELECT c.*, e.progress_percent, e.enrolled_at, cat.name as category_name, cat.color as category_color,
                   u.first_name, u.last_name
            FROM enrollments e
            JOIN courses c ON c.id = e.course_id
            JOIN categories cat ON cat.id = c.category_id
            JOIN users u ON u.id = c.teacher_id
            WHERE e.student_id = ? ORDER BY e.enrolled_at DESC
        ", [$userId]);
    }

    // Recalcule et enregistre le pourcentage d'avancement d'une inscription.
    // Appelé après chaque leçon marquée comme terminée.
    // Génère automatiquement un certificat si le cours est complété à 100%.
    public function updateProgress(int $enrollmentId): void
    {
        // Compte le nombre total de leçons dans le cours lié à cette inscription.
        $total = $this->db->fetch("
            SELECT COUNT(*) as cnt FROM lessons l
            JOIN chapters ch ON ch.id = l.chapter_id
            JOIN enrollments e ON e.course_id = ch.course_id
            WHERE e.id = ?
        ", [$enrollmentId])['cnt'] ?? 0;

        if ($total == 0) return; // Aucune leçon → rien à calculer.

        // Compte les leçons que l'étudiant a marquées comme complètes.
        $done    = $this->db->fetch(
            "SELECT COUNT(*) as cnt FROM lesson_progress WHERE enrollment_id = ? AND is_completed = 1",
            [$enrollmentId]
        )['cnt'] ?? 0;

        $percent = round(($done / $total) * 100, 2); // Calcule le pourcentage (ex : 75.00).
        $this->db->query(
            "UPDATE enrollments SET progress_percent = ? WHERE id = ?",
            [$percent, $enrollmentId]
        );

        // Si l'étudiant a terminé 100% des leçons, on génère le certificat.
        if ($percent >= 100) {
            $enrollment = $this->db->fetch("SELECT * FROM enrollments WHERE id = ?", [$enrollmentId]);
            if ($enrollment) {
                $this->db->query("UPDATE enrollments SET completed_at = NOW() WHERE id = ?", [$enrollmentId]);
                $certNum = strtoupper(uniqid('CERT-')); // Numéro de certificat unique (ex : CERT-68012A3F5).
                // INSERT IGNORE = n'insère pas si un certificat existe déjà pour ce cours/étudiant.
                $this->db->query(
                    "INSERT IGNORE INTO certificates (student_id, course_id, certificate_number) VALUES (?, ?, ?)",
                    [$enrollment['student_id'], $enrollment['course_id'], $certNum]
                );
            }
        }
    }
}
