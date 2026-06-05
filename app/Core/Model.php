<?php
// app/Core/Model.php
// ============================================================
//  MODÈLE DE BASE (classe parente de tous les modèles)
//  Fournit les opérations CRUD communes à toutes les tables :
//  find, findAll, create, update, delete, count, paginate.
//  Chaque modèle (User, Course…) hérite de cette classe et
//  précise juste le nom de sa table.
// ============================================================

namespace App\Core;

abstract class Model // "abstract" = on ne peut pas créer un Model directement, on en hérite.
{
    protected Database $db;             // Instance de la connexion à la base de données.
    protected string $table;            // Nom de la table MySQL (défini dans chaque sous-classe).
    protected string $primaryKey = 'id'; // Nom de la clé primaire (par défaut "id").

    // Constructeur : récupère l'unique instance de la connexion (Singleton).
    public function __construct()
    {
        $this->db = Database::getInstance(); // Une seule connexion partagée dans toute l'appli.
    }

    // Cherche une ligne par son identifiant. Renvoie le tableau de données ou null si introuvable.
    public function find(int $id): ?array
    {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?", [$id]);
    }

    // Cherche plusieurs lignes avec des conditions, un tri et une pagination optionnels.
    // $where = clause "WHERE ..." (sans le mot "WHERE"), $params = valeurs pour les "?".
    public function findAll(string $where = '', array $params = [], string $order = '', int $limit = 0, int $offset = 0): array
    {
        $sql = "SELECT * FROM {$this->table}";
        if ($where)  $sql .= " WHERE $where";             // Ajoute la condition si fournie.
        if ($order)  $sql .= " ORDER BY $order";          // Ajoute le tri si fourni.
        if ($limit)  $sql .= " LIMIT $limit OFFSET $offset"; // Ajoute la limite et le décalage si fournis.
        return $this->db->fetchAll($sql, $params);
    }

    // Insère une nouvelle ligne et renvoie l'id généré.
    // $data = tableau associatif ['colonne' => valeur, ...].
    public function create(array $data): int
    {
        $columns      = implode(', ', array_keys($data));               // "col1, col2, col3"
        $placeholders = implode(', ', array_fill(0, count($data), '?')); // "?, ?, ?"
        $this->db->query("INSERT INTO {$this->table} ($columns) VALUES ($placeholders)", array_values($data));
        return (int)$this->db->lastInsertId(); // Renvoie l'identifiant de la ligne insérée.
    }

    // Met à jour une ligne existante. Renvoie true si au moins une ligne a changé.
    // $data = tableau des colonnes à modifier.
    public function update(int $id, array $data): bool
    {
        // Construit "col1 = ?, col2 = ?, ..." à partir des clés du tableau.
        $set    = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        $params = array_values($data); // Valeurs des colonnes.
        $params[] = $id;               // Ajoute l'id en dernier (pour le WHERE).
        return $this->db->execute("UPDATE {$this->table} SET $set WHERE {$this->primaryKey} = ?", $params);
    }

    // Supprime la ligne avec l'identifiant donné. Renvoie true si la ligne existait.
    public function delete(int $id): bool
    {
        return $this->db->execute("DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?", [$id]);
    }

    // Compte le nombre de lignes (optionnellement filtrées par une clause WHERE).
    public function count(string $where = '', array $params = []): int
    {
        $sql = "SELECT COUNT(*) as cnt FROM {$this->table}";
        if ($where) $sql .= " WHERE $where"; // Filtre optionnel.
        $row = $this->db->fetch($sql, $params);
        return (int)($row['cnt'] ?? 0); // Retourne 0 si aucun résultat.
    }

    // Pagine les résultats d'une requête SQL : découpe en pages et renvoie les méta-infos.
    // Renvoie : items (la page), total, pages (nombre total de pages), current_page, per_page.
    protected function paginate(string $sql, array $params, int $page, int $perPage): array
    {
        // Compte le total en enveloppant la requête dans un COUNT(*).
        $total  = $this->db->fetch("SELECT COUNT(*) as cnt FROM ({$sql}) t", $params)['cnt'] ?? 0;
        $offset = ($page - 1) * $perPage; // Calcule le décalage : page 2 avec 10 éléments → offset 10.
        $items  = $this->db->fetchAll("$sql LIMIT $perPage OFFSET $offset", $params); // La page demandée.
        return [
            'items'        => $items,                    // Les lignes de la page courante.
            'total'        => $total,                    // Nombre total de lignes.
            'pages'        => ceil($total / $perPage),   // Nombre total de pages.
            'current_page' => $page,                     // Numéro de la page demandée.
            'per_page'     => $perPage,                  // Éléments par page.
        ];
    }
}
