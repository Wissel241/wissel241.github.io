<?php
// app/Core/Router.php
// ============================================================
//  LE ROUTEUR
//  Mémorise toutes les routes (URL → contrôleur) puis, à chaque requête,
//  trouve celle qui correspond et exécute la bonne méthode du bon contrôleur.
// ============================================================

namespace App\Core; // Espace de noms : cette classe vit dans App\Core.

class Router
{
    private array $routes = [];       // Tableau qui stockera toutes les routes enregistrées.
    private array $middlewares = [];  // (Réservé pour d'éventuels "middlewares" — non utilisé ici.)

    // Enregistre une route de type GET (affichage d'une page).
    public function get(string $path, string $handler, array $middleware = []): void
    {
        $this->addRoute('GET', $path, $handler, $middleware); // Délègue à addRoute avec la méthode "GET".
    }

    // Enregistre une route de type POST (envoi d'un formulaire / action).
    public function post(string $path, string $handler, array $middleware = []): void
    {
        $this->addRoute('POST', $path, $handler, $middleware); // Délègue à addRoute avec la méthode "POST".
    }

    // Ajoute concrètement une route dans le tableau $routes.
    private function addRoute(string $method, string $path, string $handler, array $middleware): void
    {
        $this->routes[] = [                              // Ajoute une nouvelle entrée au tableau des routes.
            'method'     => $method,                     // La méthode HTTP attendue (GET/POST).
            'path'       => $path,                        // Le chemin original (ex: /courses/{slug}).
            'handler'    => $handler,                     // "Contrôleur@méthode" à exécuter.
            'middleware' => $middleware,                  // Middlewares éventuels.
            'pattern'    => $this->pathToPattern($path),  // Version "expression régulière" du chemin (pour la comparaison).
        ];
    }

    // Transforme un chemin avec {variables} en expression régulière.
    private function pathToPattern(string $path): string
    {
        // Remplace chaque {nom} par "([^/]+)" = "n'importe quels caractères sauf un /" (= un segment d'URL).
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $path);
        // Encadre le motif : ^ = début, $ = fin, # = délimiteurs → la route doit correspondre entièrement.
        return '#^' . $pattern . '$#';
    }

    // Cœur du routeur : reçoit la méthode + l'URL, trouve la route et exécute le contrôleur.
    public function dispatch(string $method, string $uri): void
    {
        $uri = strtok($uri, '?'); // Coupe l'URL au premier "?" (on ignore la query string "?a=1").
        foreach ($this->routes as $route) {                       // Parcourt toutes les routes enregistrées.
            if ($route['method'] !== $method) continue;           // Mauvaise méthode HTTP ? On passe à la suivante.
            if (preg_match($route['pattern'], $uri, $matches)) {  // L'URL correspond-elle au motif de cette route ?
                array_shift($matches);                            // Retire le 1er élément (l'URL entière) ; reste les {variables} capturées.
                [$controllerName, $action] = explode('@', $route['handler']); // Sépare "Contrôleur@méthode".
                $controllerClass = "App\\Controllers\\{$controllerName}";     // Nom complet de la classe du contrôleur.
                if (!class_exists($controllerClass)) {            // La classe n'existe pas ?
                    $this->abort(404);                            // → Erreur 404.
                    return;
                }
                $controller = new $controllerClass();             // Crée une instance du contrôleur.
                if (!method_exists($controller, $action)) {       // La méthode demandée n'existe pas ?
                    $this->abort(404);                            // → Erreur 404.
                    return;
                }
                call_user_func_array([$controller, $action], $matches); // Appelle la méthode en lui passant les {variables}.
                return;                                           // Terminé : on a traité la requête.
            }
        }
        $this->abort(404); // Aucune route ne correspond → page introuvable (404).
    }

    // Affiche une page d'erreur (ex: 404) et fixe le code de réponse HTTP.
    private function abort(int $code): void
    {
        http_response_code($code);                                  // Définit le code HTTP (ex: 404).
        $view = BASE_PATH . "/app/Views/errors/{$code}.php";        // Cherche une vue d'erreur dédiée.
        if (file_exists($view)) require $view;                       // Si elle existe, on l'affiche.
        else echo "<h1>Error {$code}</h1>";                         // Sinon, message minimal.
    }
}
