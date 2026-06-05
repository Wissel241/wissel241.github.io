<?php
// app/Core/Auth.php
// ============================================================
//  GESTION DE L'AUTHENTIFICATION
//  Cette classe est le "gardien" du site : elle stocke l'utilisateur
//  connecté dans la session et contrôle les accès selon les rôles.
//  Rôles disponibles : 1 = admin, 2 = teacher (formateur), 3 = student.
// ============================================================

namespace App\Core;

class Auth
{
    // Connecte un utilisateur : enregistre ses infos essentielles en session.
    public static function login(array $user): void
    {
        Session::set('user', [
            'id'         => $user['id'],         // Identifiant unique en base.
            'first_name' => $user['first_name'],  // Prénom affiché dans l'interface.
            'last_name'  => $user['last_name'],   // Nom de famille.
            'email'      => $user['email'],       // Email (utilisé pour la connexion).
            'role_id'    => $user['role_id'],     // Numéro de rôle (1/2/3) qui détermine les droits.
            'avatar'     => $user['avatar'],      // URL de la photo de profil (peut être null).
        ]);
        session_regenerate_id(true); // Sécurité : génère un nouvel identifiant de session après connexion (anti-fixation).
    }

    // Déconnecte l'utilisateur : supprime ses données de session et détruit la session.
    public static function logout(): void
    {
        Session::remove('user'); // Retire les données de l'utilisateur de la session.
        Session::destroy();      // Détruit complètement la session (cookie inclus).
    }

    // Vérifie si quelqu'un est connecté (true = oui, false = non).
    public static function check(): bool
    {
        return Session::has('user'); // Retourne vrai s'il y a un tableau 'user' en session.
    }

    // Renvoie le tableau complet des données de l'utilisateur connecté (ou null si non connecté).
    public static function user(): ?array
    {
        return Session::get('user'); // Lit le tableau 'user' stocké en session.
    }

    // Renvoie l'identifiant (id) de l'utilisateur connecté (ou null si non connecté).
    public static function id(): ?int
    {
        return Session::get('user')['id'] ?? null; // Lit l'id dans le tableau 'user', ou null si absent.
    }

    // Vérifie si l'utilisateur connecté est un administrateur (role_id = 1).
    public static function isAdmin(): bool
    {
        return (Session::get('user')['role_id'] ?? 0) == 1;
    }

    // Vérifie si l'utilisateur est formateur OU admin (les admins ont aussi les droits formateur).
    public static function isTeacher(): bool
    {
        return in_array(Session::get('user')['role_id'] ?? 0, [1, 2]); // role_id 1 ou 2 = teacher.
    }

    // Vérifie si l'utilisateur est connecté (tous les utilisateurs connectés sont considérés étudiants).
    public static function isStudent(): bool
    {
        return Session::has('user'); // Tout utilisateur connecté peut accéder à l'espace étudiant.
    }

    // Redirige vers la page de connexion si l'utilisateur n'est PAS connecté.
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /auth/login'); // Redirection vers la page de connexion.
            exit;                            // Stoppe immédiatement le script.
        }
    }

    // Vérifie que l'utilisateur est connecté ET qu'il a au moins le rôle demandé.
    // Ex : requireRole('teacher') → l'utilisateur doit avoir role_id ≤ 2 (admin ou teacher).
    public static function requireRole(string $role): void
    {
        self::requireLogin(); // D'abord, on s'assure qu'il est connecté.
        $roleMap = ['admin' => 1, 'teacher' => 2, 'student' => 3]; // Correspondance nom → numéro.
        $required = $roleMap[$role] ?? 3;                           // Numéro du rôle requis (3 = student par défaut).
        if ((Session::get('user')['role_id'] ?? 0) > $required) {  // Un rôle_id plus grand = moins de droits.
            header('Location: /403');                               // Accès refusé (page 403).
            exit;
        }
    }
}
