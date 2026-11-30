<?php
// database/init.php
// ============================================================
//  INITIALISATION AUTOMATIQUE DE LA BASE (production / Railway)
//  Lancé au démarrage du conteneur (voir Dockerfile).
//  Si la table "users" n'existe pas encore, exécute elearning-deploy.sql.
//  Si les tables existent déjà, ne fait RIEN (aucune donnée écrasée).
// ============================================================

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/Core/Database.php';

$config = \App\Core\Database::loadConfig();
$port   = $config['port'] ?? 3306;
$dsn    = "mysql:host={$config['host']};port={$port};dbname={$config['dbname']};charset=utf8mb4";

// La base peut mettre quelques secondes à être prête : on réessaie pendant ~60 s.
$pdo = null;
for ($i = 1; $i <= 12; $i++) {
    try {
        $pdo = new PDO($dsn, $config['username'], $config['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        break;
    } catch (PDOException $e) {
        fwrite(STDERR, "[init-db] Base injoignable (essai $i/12) : {$e->getMessage()}\n");
        sleep(5);
    }
}
if (!$pdo) {
    fwrite(STDERR, "[init-db] Abandon : la base n'a pas répondu.\n");
    exit(0); // On laisse quand même le site démarrer.
}

if ($pdo->query("SHOW TABLES LIKE 'users'")->fetch()) {
    echo "[init-db] Tables déjà présentes, rien à faire.\n";
    exit(0);
}

echo "[init-db] Base vide : création des tables...\n";
$sql = file_get_contents(__DIR__ . '/elearning-deploy.sql');
$sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql);            // Retire un éventuel BOM.
$sql = preg_replace('/^\s*--.*$/m', '', $sql);               // Retire les commentaires "-- ...".
$statements = array_filter(array_map('trim', preg_split('/;\s*$/m', $sql)));

try {
    foreach ($statements as $stmt) {
        $pdo->exec($stmt);
    }
    echo "[init-db] OK : " . count($statements) . " requêtes exécutées.\n";
} catch (PDOException $e) {
    fwrite(STDERR, "[init-db] ERREUR SQL : {$e->getMessage()}\n");
}
