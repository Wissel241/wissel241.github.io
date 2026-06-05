<?php
// app/Core/Controller.php
// ============================================================
//  CONTRÔLEUR DE BASE (classe parente)
//  Tous les contrôleurs (Auth, Home, Student...) en héritent et profitent
//  de ses outils communs : afficher une vue, renvoyer du JSON, rediriger, etc.
// ============================================================

namespace App\Core;

abstract class Controller // "abstract" = on ne crée pas d'objet Controller directement ; on en hérite.
{
    // Affiche une vue (un fichier de /app/Views) en l'enveloppant dans le layout principal.
    protected function view(string $view, array $data = []): void
    {
        extract($data); // Transforme les clés du tableau $data en variables (ex: ['x'=>1] → $x = 1) utilisables dans la vue.
        $viewPath = BASE_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php'; // Chemin du fichier vue ("home.index" → "home/index.php").
        $layoutPath = BASE_PATH . '/app/Views/layouts/main.php'; // Chemin du gabarit principal (en-tête, menu, pied de page).

        if (!file_exists($viewPath)) {            // La vue demandée n'existe pas ?
            die("View not found: $viewPath");     // On arrête avec un message d'erreur.
        }

        // --- Capture du contenu de la vue dans une variable ---
        ob_start();              // Démarre la "mise en mémoire tampon" : tout ce qui s'affiche est capturé, pas envoyé.
        require $viewPath;       // Exécute la vue (son HTML part dans le tampon).
        $content = ob_get_clean(); // Récupère le contenu capturé et vide le tampon → $content contient le HTML de la vue.

        // --- Affichage final ---
        if (file_exists($layoutPath)) { // Si le layout existe...
            require $layoutPath;          // ...on l'affiche (le layout insère $content au bon endroit).
        } else {
            echo $content;                // Sinon, on affiche juste la vue seule.
        }
    }

    // Renvoie une réponse au format JSON (utilisé pour les requêtes AJAX).
    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);                          // Code HTTP de la réponse (200 = OK par défaut).
        header('Content-Type: application/json; charset=utf-8'); // Indique au navigateur que la réponse est du JSON.
        echo json_encode($data);                              // Convertit les données PHP en texte JSON et les envoie.
        exit;                                                 // Stoppe le script (rien d'autre à envoyer).
    }

    // Redirige le navigateur vers une autre URL.
    protected function redirect(string $url): void
    {
        header("Location: $url"); // En-tête HTTP qui demande au navigateur d'aller à $url.
        exit;                     // Stoppe le script.
    }

    // Redirige vers la page précédente (celle d'où venait l'utilisateur).
    protected function back(): void
    {
        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/'); // HTTP_REFERER = page précédente ; sinon retour à l'accueil.
    }

    // Récupère une valeur envoyée par l'utilisateur (POST, GET, ou corps JSON).
    private ?array $jsonBody = null; // Mémorise le corps JSON décodé (pour ne le lire qu'une fois).

    protected function input(string $key, mixed $default = null): mixed
    {
        if ($this->jsonBody === null) {                                        // Pas encore tenté de lire le JSON ?
            $this->jsonBody = [];                                              // Par défaut, tableau vide.
            if (str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) { // La requête envoie-t-elle du JSON ?
                $decoded = json_decode(file_get_contents('php://input'), true);     // Lit et décode le corps brut de la requête.
                if (is_array($decoded)) $this->jsonBody = $decoded;            // Si valide, on le mémorise.
            }
        }
        // Cherche la valeur dans POST, puis GET, puis le corps JSON ; sinon renvoie la valeur par défaut.
        return $_POST[$key] ?? $_GET[$key] ?? $this->jsonBody[$key] ?? $default;
    }

    // Nettoie une chaîne saisie par l'utilisateur (sécurité anti-XSS).
    protected function sanitize(string $value): string
    {
        // trim() retire les espaces autour ; htmlspecialchars() neutralise le HTML (< > " ' &) pour éviter l'injection de code.
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    // Vérifie le jeton CSRF (protection contre les fausses requêtes envoyées depuis un autre site).
    protected function validateCsrf(): void
    {
        $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''; // Récupère le token (champ de formulaire ou en-tête HTTP).
        if (!Session::verifyCsrf($token)) {                              // Le token ne correspond pas à celui en session ?
            $this->json(['error' => 'Invalid CSRF token'], 403);          // → On refuse (erreur 403).
        }
    }

    // Indique si la requête est une requête AJAX (envoyée par JavaScript).
    protected function isAjax(): bool
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH'])                          // L'en-tête spécial est présent...
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'; // ...et vaut "xmlhttprequest".
    }

    // Gère l'envoi (upload) d'un fichier vers le serveur. Renvoie le chemin web du fichier, ou null si échec.
    protected function uploadFile(string $inputName, string $dir, array $allowedTypes = []): ?string
    {
        // Aucun fichier reçu, ou erreur pendant l'envoi ? → on renvoie null.
        if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $file = $_FILES[$inputName];                                       // Les infos du fichier envoyé.
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));    // Extension du fichier (ex: "jpg"), en minuscules.
        if ($allowedTypes && !in_array($ext, $allowedTypes)) return null;  // Extension non autorisée ? → refus.

        $filename = uniqid() . '_' . time() . '.' . $ext;                  // Nom unique (évite d'écraser un fichier existant).
        $uploadDir = BASE_PATH . '/public/assets/uploads/' . $dir . '/';   // Dossier de destination sur le disque.
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);            // Crée le dossier s'il n'existe pas.

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) { // Déplace le fichier temporaire vers sa destination.
            return "/assets/uploads/{$dir}/{$filename}";                   // Succès : renvoie le chemin utilisable dans une URL.
        }
        return null;                                                       // Échec du déplacement.
    }
}
