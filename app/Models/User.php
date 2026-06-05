<?php
// app/Models/User.php
// ============================================================
//  MODÈLE UTILISATEUR
//  Gère tout ce qui touche à la table "users" :
//  recherche par email, vérification du mot de passe,
//  hachage, statistiques et liste paginée.
// ============================================================

namespace App\Models;
use App\Core\Model;

class User extends Model
{
    protected string $table = 'users'; // Nom de la table en base de données.

    // Cherche un utilisateur par son email (avec son nom de rôle en bonus via la jointure).
    // Renvoie le tableau de données ou null si l'email n'est pas trouvé.
    public function findByEmail(string $email): ?array
    {
        return $this->db->fetch(
            "SELECT u.*, r.name as role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.email = ?",
            [$email]
        );
    }

    // Cherche un utilisateur par son id, en incluant le nom de son rôle.
    // Utilisé après l'inscription pour créer la session immédiatement.
    public function findWithRole(int $id): ?array
    {
        return $this->db->fetch(
            "SELECT u.*, r.name as role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ?",
            [$id]
        );
    }

    // Vérifie un mot de passe en clair face à son hachage bcrypt stocké en base.
    // Renvoie true si le mot de passe correspond, false sinon.
    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash); // password_verify() gère le sel et l'algo automatiquement.
    }

    // Hache un mot de passe en clair avec bcrypt (cost=12 = bon équilibre sécurité/vitesse).
    // Ne jamais stocker un mot de passe en clair — toujours utiliser cette méthode.
    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    // Renvoie des compteurs globaux sur les utilisateurs (utile pour le tableau de bord admin).
    public function getStats(): array
    {
        return [
            'total'    => $this->count(),              // Tous les utilisateurs.
            'students' => $this->count('role_id = 3'), // Seulement les étudiants.
            'teachers' => $this->count('role_id = 2'), // Seulement les formateurs.
            'admins'   => $this->count('role_id = 1'), // Seulement les admins.
            'active'   => $this->count('is_active = 1'), // Comptes actifs (non suspendus).
        ];
    }

    // Renvoie la liste paginée de tous les utilisateurs, avec filtre de recherche optionnel.
    // Recherche par prénom, nom ou email.
    public function getAll(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $sql    = "SELECT u.*, r.name as role_name FROM users u JOIN roles r ON r.id = u.role_id";
        $params = [];
        if ($search) {
            // Ajoute un filtre texte sur prénom, nom et email avec le wildcard LIKE.
            $sql   .= " WHERE (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
            $params = ["%$search%", "%$search%", "%$search%"];
        }
        $sql .= " ORDER BY u.created_at DESC"; // Les plus récents en premier.
        return $this->paginate($sql, $params, $page, $perPage); // Pagination via la méthode du modèle parent.
    }
}
