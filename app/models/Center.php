<?php
require_once __DIR__ . '/../../core/Database.php';

// A center's id is its users.id (blood_bank_centers.user_id).
class BloodCenter
{
    private PDO $db;

    private const SELECT = "SELECT b.user_id AS id, u.name, u.username, b.city_id, c.name AS city,
                            b.address, b.contact_no, b.type
                            FROM blood_bank_centers b
                            INNER JOIN users u  ON u.id = b.user_id
                            INNER JOIN cities c ON c.id = b.city_id";

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array
    {
        return $this->search(null);
    }

    // All centers, or only the centers of one city
    public function search(?int $cityId): array
    {
        if ($cityId) {
            $stmt = $this->db->prepare(self::SELECT . " WHERE b.city_id = :city ORDER BY u.name");
            $stmt->execute([':city' => $cityId]);
        } else {
            $stmt = $this->db->query(self::SELECT . " ORDER BY c.name, u.name");
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . " WHERE b.user_id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Creates the login account and the center. $data['password'] must already be hashed.
    public function createWithAccount(array $data): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO users (name, username, password, role)
                 VALUES (:name, :username, :password, 'center')"
            );
            $stmt->execute([
                ':name'     => $data['name'],
                ':username' => $data['username'],
                ':password' => $data['password'],
            ]);
            $id = (int) $this->db->lastInsertId();

            $stmt = $this->db->prepare(
                "INSERT INTO blood_bank_centers (user_id, city_id, address, contact_no, type)
                 VALUES (:id, :city, :address, :contact, :type)"
            );
            $stmt->execute([
                ':id'      => $id,
                ':city'    => $data['city_id'],
                ':address' => $data['address'],
                ':contact' => $data['contact_no'],
                ':type'    => $data['type'],
            ]);

            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function update(int $id, array $data): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("UPDATE users SET name = :name WHERE id = :id AND role = 'center'");
            $stmt->execute([':name' => $data['name'], ':id' => $id]);

            $stmt = $this->db->prepare(
                "UPDATE blood_bank_centers
                 SET city_id = :city, address = :address, contact_no = :contact, type = :type
                 WHERE user_id = :id"
            );
            $stmt->execute([
                ':city'    => $data['city_id'],
                ':address' => $data['address'],
                ':contact' => $data['contact_no'],
                ':type'    => $data['type'],
                ':id'      => $id,
            ]);

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Deleting the user also deletes the center row.
    // Throws PDOException if the center already has reservations.
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id AND role = 'center'");
        $stmt->execute([':id' => $id]);
    }
}
