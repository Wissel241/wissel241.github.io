<?php
// app/Core/Session.php
// ============================================================
//  GESTION DE LA SESSION PHP
//  Centralise toutes les opérations sur $_SESSION pour éviter
//  de manipuler le tableau global directement dans le code.
//  Utilisé par Auth (utilisateur connecté), les messages flash,
//  et la protection CSRF.
// ============================================================

namespace App\Core;

class Session
{
    // Démarre la session PHP avec des paramètres de cookie sécurisés.
    // Appelé une seule fois au démarrage dans public/index.php.
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) { // Ne redémarre pas si déjà active.
            session_set_cookie_params([
                'lifetime' => 86400,                       // Cookie valide 24h (86400 secondes).
                'path'     => '/',                         // Cookie valable sur tout le site.
                'secure'   => isset($_SERVER['HTTPS']),    // Cookie HTTPS uniquement (si le serveur est en HTTPS).
                'httponly' => true,                        // Interdit au JavaScript de lire le cookie (anti-XSS).
                'samesite' => 'Strict',                    // N'envoie le cookie qu'aux requêtes du même site (anti-CSRF).
            ]);
            session_start(); // Lance la session PHP.
        }
    }

    // Stocke une valeur en session sous la clé donnée.
    public static function set(string $key, mixed $value): void { $_SESSION[$key] = $value; }

    // Lit une valeur en session. Renvoie $default si la clé n'existe pas.
    public static function get(string $key, mixed $default = null): mixed { return $_SESSION[$key] ?? $default; }

    // Vérifie si une clé existe en session (true/false).
    public static function has(string $key): bool { return isset($_SESSION[$key]); }

    // Supprime une clé de la session.
    public static function remove(string $key): void { unset($_SESSION[$key]); }

    // Détruit complètement la session (utilisé lors de la déconnexion).
    public static function destroy(): void { session_destroy(); }

    // Message flash : stocké une seule fois en session, lu et effacé ensuite.
    // Appel ÉCRITURE : flash('success', 'Opération réussie') — stocke le message.
    // Appel LECTURE  : flash('success') — lit le message ET le supprime de la session.
    public static function flash(string $key, mixed $value = null): mixed
    {
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value; // Enregistre le message.
            return null;
        }
        $val = $_SESSION['_flash'][$key] ?? null; // Lit le message.
        unset($_SESSION['_flash'][$key]);          // Le supprime (il ne sera visible qu'une fois).
        return $val;
    }

    // Génère (ou récupère) le jeton CSRF de la session.
    // Le jeton est une chaîne aléatoire de 64 caractères hexadécimaux.
    public static function csrfToken(): string
    {
        if (!isset($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32)); // Génère 32 octets aléatoires → 64 hex.
        }
        return $_SESSION['_csrf']; // Renvoie le jeton existant ou nouvellement créé.
    }

    // Vérifie qu'un jeton CSRF soumis par l'utilisateur correspond à celui de la session.
    // hash_equals() compare en temps constant (sécurité contre les attaques temporelles).
    public static function verifyCsrf(string $token): bool
    {
        return hash_equals($_SESSION['_csrf'] ?? '', $token);
    }
}
