<?php
// app/Controllers/AuthController.php
// ============================================================
//  CONTRÔLEUR D'AUTHENTIFICATION
//  Gère : connexion, déconnexion, inscription, mot de passe oublié.
//  Toutes les actions liées à l'identité de l'utilisateur passent ici.
// ============================================================

namespace App\Controllers;
use App\Core\{Controller, Auth, Session};
use App\Models\User;

class AuthController extends Controller
{
    private User $userModel; // Instance du modèle User, réutilisée dans toutes les méthodes.

    public function __construct()
    {
        $this->userModel = new User(); // Crée une instance du modèle User au démarrage du contrôleur.
    }

    // Affiche le formulaire de connexion (/auth/login en GET).
    // Si l'utilisateur est déjà connecté, il est redirigé vers son tableau de bord.
    public function loginForm(): void
    {
        if (Auth::check()) $this->redirect('/dashboard'); // Déjà connecté → pas besoin de se connecter.
        $this->view('auth.login', ['title' => 'Connexion']); // Affiche la vue login.
    }

    // Traite le formulaire de connexion (/auth/login en POST).
    public function login(): void
    {
        $this->validateCsrf(); // Vérifie le jeton anti-CSRF (protection contre les fausses requêtes).

        $email    = filter_var($this->input('email'), FILTER_SANITIZE_EMAIL); // Nettoie l'email.
        $password = $this->input('password', '');                             // Récupère le mot de passe brut.

        // Les deux champs sont obligatoires.
        if (!$email || !$password) {
            Session::flash('error', 'Email et mot de passe requis.');
            $this->redirect('/auth/login');
        }

        $user = $this->userModel->findByEmail($email); // Cherche l'utilisateur en base par email.

        // L'email n'existe pas, ou le mot de passe est incorrect → même message (sécurité).
        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            Session::flash('error', 'Email ou mot de passe incorrect.');
            $this->redirect('/auth/login');
        }

        // Le compte a été suspendu par un admin (is_active = 0).
        if (!$user['is_active']) {
            Session::flash('error', 'Votre compte est suspendu.');
            $this->redirect('/auth/login');
        }

        Auth::login($user); // Enregistre l'utilisateur en session (le connecte).
        $this->userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]); // Met à jour la date de dernière connexion.

        // Redirige vers le bon espace selon le rôle de l'utilisateur.
        $roleMap = [1 => '/admin', 2 => '/teacher', 3 => '/student'];
        $this->redirect($roleMap[$user['role_id']] ?? '/'); // '/' = accueil si le rôle est inconnu.
    }

    // Affiche le formulaire d'inscription (/auth/register en GET).
    public function registerForm(): void
    {
        if (Auth::check()) $this->redirect('/dashboard'); // Déjà connecté → redirection.
        $this->view('auth.register', ['title' => 'Inscription']);
    }

    // Traite le formulaire d'inscription (/auth/register en POST).
    public function register(): void
    {
        $this->validateCsrf(); // Vérification anti-CSRF.

        // Récupère et nettoie les données du formulaire.
        $firstName = $this->sanitize($this->input('first_name', ''));
        $lastName  = $this->sanitize($this->input('last_name', ''));
        $email     = filter_var($this->input('email'), FILTER_SANITIZE_EMAIL);
        $password  = $this->input('password', '');
        $confirm   = $this->input('password_confirm', '');
        $roleId    = (int)$this->input('role_id', 3); // 3 = étudiant par défaut.

        // Tous les champs sont requis.
        if (!$firstName || !$lastName || !$email || !$password) {
            Session::flash('error', 'Tous les champs sont requis.');
            $this->redirect('/auth/register');
        }

        // Le mot de passe doit faire au moins 8 caractères.
        if (strlen($password) < 8) {
            Session::flash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
            $this->redirect('/auth/register');
        }

        // Les deux mots de passe saisis doivent correspondre.
        if ($password !== $confirm) {
            Session::flash('error', 'Les mots de passe ne correspondent pas.');
            $this->redirect('/auth/register');
        }

        // L'email ne doit pas déjà être utilisé.
        if ($this->userModel->findByEmail($email)) {
            Session::flash('error', 'Cet email est déjà utilisé.');
            $this->redirect('/auth/register');
        }

        // Sécurité : on n'accepte que les rôles étudiant (3) ou formateur (2), pas admin (1).
        $roleId = in_array($roleId, [2, 3]) ? $roleId : 3;

        // Crée le compte en base.
        $id = $this->userModel->create([
            'role_id'    => $roleId,
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'email'      => $email,
            'password'   => $this->userModel->hashPassword($password), // Hachage avant stockage.
            'is_active'  => $roleId === 2 ? 0 : 1, // Les formateurs attendent la validation admin (is_active = 0).
            'is_verified'=> 1,                      // Email considéré vérifié (pas d'email de confirmation ici).
        ]);

        // Comportement différent selon le rôle choisi.
        if ($roleId === 2) {
            // Formateur → compte inactif, doit être validé par un admin.
            Session::flash('success', 'Compte formateur créé. En attente de validation par l\'admin.');
            $this->redirect('/auth/login');
        } else {
            // Étudiant → connexion automatique et redirection vers l'espace étudiant.
            $user = $this->userModel->findWithRole($id); // Recharge l'utilisateur avec son rôle.
            Auth::login($user);
            $this->redirect('/student');
        }
    }

    // Déconnecte l'utilisateur et redirige vers l'accueil.
    public function logout(): void
    {
        Auth::logout();   // Supprime la session.
        $this->redirect('/'); // Retour à la page d'accueil.
    }

    // Affiche le formulaire "mot de passe oublié" (/auth/forgot en GET).
    public function forgotForm(): void
    {
        $this->view('auth.forgot', ['title' => 'Mot de passe oublié']);
    }

    // Traite la demande de réinitialisation de mot de passe (/auth/forgot en POST).
    public function forgot(): void
    {
        $email = filter_var($this->input('email'), FILTER_SANITIZE_EMAIL);
        $user  = $this->userModel->findByEmail($email); // Cherche l'utilisateur par email.

        if ($user) {
            // Génère un token aléatoire sécurisé et l'enregistre avec une expiration dans 1h.
            $token = bin2hex(random_bytes(32)); // 32 octets aléatoires → 64 caractères hex.
            $this->userModel->update($user['id'], [
                'reset_token'         => $token,
                'reset_token_expires' => date('Y-m-d H:i:s', strtotime('+1 hour')), // Expire dans 1h.
            ]);
            // En production : envoyer un email avec le lien de réinitialisation (non implémenté ici).
        }

        // Message volontairement vague pour ne pas révéler si l'email existe en base (sécurité).
        Session::flash('success', 'Si cet email existe, un lien de réinitialisation a été envoyé.');
        $this->redirect('/auth/forgot');
    }
}
