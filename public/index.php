<?php
// public/index.php
// ============================================================
//  POINT D'ENTRÉE UNIQUE DU SITE
//  Toutes les requêtes (grâce au .htaccess) passent par ce fichier.
// ============================================================

// Définit une constante BASE_PATH = le dossier racine du projet (le dossier parent de /public).
// dirname(__DIR__) = "remonte d'un dossier" depuis le dossier courant (/public).
define('BASE_PATH', dirname(__DIR__));

// --- Autoloader (chargement automatique des classes) ---
// Au lieu d'écrire un require pour chaque classe, cette fonction est appelée
// automatiquement par PHP dès qu'on utilise une classe non encore chargée.
spl_autoload_register(function (string $class): void {
    // Transforme le nom de classe (ex: "App\Core\Router") en chemin de fichier
    // (ex: ".../app/Core/Router.php") : on retire "App\" et on remplace les "\" par "/".
    $file = BASE_PATH . '/app/' . str_replace(['App\\', '\\'], ['', '/'], $class) . '.php';
    // Si le fichier existe, on l'inclut (une seule fois).
    if (file_exists($file)) require_once $file;
});

// Derrière un proxy HTTPS (Railway…), PHP reçoit du HTTP : on se fie à l'en-tête du proxy
// pour que les cookies "secure" et les URLs de retour Stripe soient bien en https.
if (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

// Démarre la session PHP (pour mémoriser l'utilisateur connecté, les messages flash, le token CSRF...).
\App\Core\Session::start();

// --- En-têtes de sécurité HTTP envoyés au navigateur ---
header('X-Content-Type-Options: nosniff');              // Empêche le navigateur de "deviner" le type des fichiers.
header('X-Frame-Options: SAMEORIGIN');                  // Empêche d'afficher le site dans une iframe d'un autre domaine (anti-clickjacking).
header('X-XSS-Protection: 1; mode=block');              // Active le filtre anti-XSS du navigateur.
header('Referrer-Policy: strict-origin-when-cross-origin'); // Limite les infos de provenance envoyées aux autres sites.

// --- Routeur ---
// Crée l'objet Router qui va associer une URL à une action de contrôleur.
$router = new \App\Core\Router();
// Charge le fichier qui définit toutes les routes (il utilise la variable $router).
require BASE_PATH . '/routes/web.php';

// Récupère la méthode HTTP de la requête (GET, POST...).
$method = $_SERVER['REQUEST_METHOD'];
// Récupère le chemin de l'URL demandée, sans la partie "?param=..." (parse_url + PHP_URL_PATH).
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Lance le routeur : il cherche la route correspondante et exécute le bon contrôleur.
$router->dispatch($method, $uri);
