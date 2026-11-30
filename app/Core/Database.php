<?php
// app/Core/Database.php
// ============================================================
//  CONNEXION À LA BASE DE DONNÉES (via PDO)
//  Utilise le patron "Singleton" : une seule connexion partagée dans tout le site.
// ============================================================

namespace App\Core;

use PDO;          // Importe la classe PDO (outil PHP standard pour parler aux bases SQL).
use PDOException; // Importe la classe d'exception en cas d'erreur de base.

class Database
{
    private static ?Database $instance = null; // L'unique instance (Singleton). null tant qu'elle n'est pas créée.
    private PDO $pdo;                           // L'objet PDO = la connexion réelle à MySQL.

    // Constructeur "private" : on ne peut pas faire "new Database()" depuis l'extérieur (on passe par getInstance()).
    private function __construct()
    {
        $config = self::loadConfig();                                                // Charge le tableau de config (host, dbname...).
        $port = $config['port'] ?? 3306;
        $dsn = "mysql:host={$config['host']};port={$port};dbname={$config['dbname']};charset={$config['charset']}"; // Chaîne de connexion.
        try {
            // Crée la connexion PDO avec l'identifiant, le mot de passe et les options.
            $this->pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
        } catch (PDOException $e) {                                                  // En cas d'échec de connexion...
            die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()])); // ...on arrête avec un message.
        }
    }

    // En production (Railway), la config vient des variables d'environnement
    // (MYSQLHOST, MYSQLPORT, MYSQLDATABASE, MYSQLUSER, MYSQLPASSWORD).
    // En local, on retombe sur config/database.php.
    private static function loadConfig(): array
    {
        // Renvoie la valeur de la première variable d'environnement définie parmi $names (sinon null).
        // On regarde getenv(), $_ENV et $_SERVER (selon la config PHP/Apache, une seule source peut être remplie).
        $env = function (string ...$names): ?string {
            foreach ($names as $n) {
                $v = getenv($n);
                if ($v === false || $v === '') $v = $_ENV[$n] ?? $_SERVER[$n] ?? '';
                if ($v !== '') return $v;
            }
            return null;
        };

        // Variante "une seule variable" : MYSQL_URL=mysql://user:pass@host:port/dbname
        $url = $env('MYSQL_URL', 'DATABASE_URL');
        if ($url !== null && ($p = parse_url($url)) && !empty($p['host'])) {
            putenv('DB_HOST=' . $p['host']);
            putenv('DB_PORT=' . ($p['port'] ?? 3306));
            putenv('DB_NAME=' . ltrim($p['path'] ?? '/railway', '/'));
            putenv('DB_USER=' . urldecode($p['user'] ?? 'root'));
            putenv('DB_PASSWORD=' . urldecode($p['pass'] ?? ''));
        }

        $host = $env('DB_HOST', 'MYSQLHOST');
        if ($host !== null) {
            return [
                'host'     => $host,
                'port'     => $env('DB_PORT', 'MYSQLPORT') ?? 3306,
                'dbname'   => $env('DB_NAME', 'MYSQLDATABASE') ?? 'railway',
                'username' => $env('DB_USER', 'MYSQLUSER') ?? 'root',
                'password' => $env('DB_PASSWORD', 'MYSQLPASSWORD') ?? '',
                'charset'  => 'utf8mb4',
                'options'  => [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ],
            ];
        }
        $file = BASE_PATH . '/config/database.php';
        if (file_exists($file)) return require $file;

        // Ni variables d'environnement ni fichier : message clair (sans révéler de valeurs).
        http_response_code(500);
        $seen = array_filter(array_keys(getenv() + $_ENV + $_SERVER), fn($k) => preg_match('/^(MYSQL|DB_|DATABASE)/', $k));
        die('Configuration base de donnees manquante : definissez MYSQL_URL (ou MYSQLHOST, MYSQLPORT, ...) '
          . 'dans les variables du service. Variables vues : ' . ($seen ? implode(', ', $seen) : 'aucune'));
    }

    // Renvoie l'instance unique : la crée au premier appel, la réutilise ensuite.
    public static function getInstance(): Database
    {
        if (self::$instance === null) {       // Pas encore créée ?
            self::$instance = new self();     // On la crée (appel du constructeur privé).
        }
        return self::$instance;               // On renvoie l'instance partagée.
    }

    // Donne accès à l'objet PDO brut si besoin.
    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    // Exécute une requête SQL préparée (sécurisée) et renvoie l'objet "statement".
    public function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->pdo->prepare($sql); // Prépare la requête (les "?" seront remplacés en sécurité).
        $stmt->execute($params);           // Exécute en injectant les valeurs de $params à la place des "?".
        return $stmt;                      // Renvoie le résultat exécuté.
    }

    // Récupère UNE seule ligne de résultat (ou null si rien).
    public function fetch(string $sql, array $params = []): ?array
    {
        return $this->query($sql, $params)->fetch() ?: null; // fetch() renvoie une ligne ; "?: null" transforme false en null.
    }

    // Récupère TOUTES les lignes de résultat (tableau, éventuellement vide).
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    // Exécute une requête de modification (INSERT/UPDATE/DELETE) et indique si au moins une ligne a changé.
    public function execute(string $sql, array $params = []): bool
    {
        return $this->query($sql, $params)->rowCount() > 0; // rowCount() = nombre de lignes affectées.
    }

    // Renvoie l'identifiant (id) de la dernière ligne insérée.
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    // --- Gestion des transactions (pour exécuter plusieurs requêtes "tout ou rien") ---
    public function beginTransaction(): void { $this->pdo->beginTransaction(); } // Démarre une transaction.
    public function commit(): void { $this->pdo->commit(); }                     // Valide (enregistre) les changements.
    public function rollback(): void { $this->pdo->rollBack(); }                 // Annule tous les changements en cas de problème.
}
