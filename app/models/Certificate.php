<?php
require_once __DIR__ . '/../../core/Database.php';

class Certificate
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // center, file_path, issued_at
    public function forDonor(int $donorId): array
    {
        $stmt = $this->db->prepare(
            "SELECT c.id, u.name AS center, c.file_path, c.issued_at
             FROM certificates c
             INNER JOIN users u ON u.id = c.center_id
             WHERE c.donor_id = :donor
             ORDER BY c.issued_at DESC, c.id DESC"
        );
        $stmt->execute([':donor' => $donorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(int $donorId, int $centerId, string $filePath): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO certificates (donor_id, center_id, file_path, issued_at)
             VALUES (:donor, :center, :path, :issued)"
        );
        $stmt->execute([
            ':donor'  => $donorId,
            ':center' => $centerId,
            ':path'   => $filePath,
            ':issued' => date('Y-m-d'),
        ]);
    }
}
