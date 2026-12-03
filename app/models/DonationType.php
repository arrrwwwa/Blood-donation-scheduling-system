<?php
require_once __DIR__ . '/../../core/Database.php';

class DonationType
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array
    {
        return $this->db->query(
            "SELECT id, name, min_gap_days, medical_precautions, required_sessions
             FROM donation_types ORDER BY name"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id, name, min_gap_days, medical_precautions, required_sessions
             FROM donation_types WHERE id = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function add(string $name, int $gap, string $precautions, int $required = 1): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO donation_types (name, min_gap_days, medical_precautions, required_sessions)
             VALUES (:name, :gap, :prec, :req)"
        );
        $stmt->execute([':name' => $name, ':gap' => $gap, ':prec' => $precautions, ':req' => $required]);
    }

    public function update(int $id, string $name, int $gap, string $precautions, int $required = 1): void
    {
        $stmt = $this->db->prepare(
            "UPDATE donation_types
            SET name = :name, min_gap_days = :gap, medical_precautions = :prec, required_sessions = :req
            WHERE id = :id"
        );
        $stmt->execute([':name' => $name, ':gap' => $gap, ':prec' => $precautions, ':req' => $required, ':id' => $id]);
    }

    // Throws PDOException if reservations use this type
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM donation_types WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}
