<?php
require_once __DIR__ . '/../../core/Database.php';

class City
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array
    {
        return $this->db->query("SELECT id, name FROM cities ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT id, name FROM cities WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // True if another city (not $ignoreId) already has this name
    public function exists(string $name, int $ignoreId = 0): bool
    {
        $stmt = $this->db->prepare("SELECT 1 FROM cities WHERE name = :name AND id <> :id LIMIT 1");
        $stmt->execute([':name' => $name, ':id' => $ignoreId]);
        return (bool) $stmt->fetchColumn();
    }

    public function add(string $name): void
    {
        $stmt = $this->db->prepare("INSERT INTO cities (name) VALUES (:name)");
        $stmt->execute([':name' => $name]);
    }

    public function update(int $id, string $name): void
    {
        $stmt = $this->db->prepare("UPDATE cities SET name = :name WHERE id = :id");
        $stmt->execute([':name' => $name, ':id' => $id]);
    }

    // Throws PDOException if the city is used by a user or a center
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM cities WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}
