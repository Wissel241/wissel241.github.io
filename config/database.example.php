<?php
// config/database.example.php
//
// MODÈLE de configuration de la base de données.
// 1. Copie ce fichier en "config/database.php"
// 2. Adapte host / dbname / username / password à ton serveur.
//
// ⚠️ Ne JAMAIS commiter config/database.php (il est ignoré par .gitignore).

return [
    'host'     => 'localhost',
    'dbname'   => 'elearning',
    'username' => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
];
