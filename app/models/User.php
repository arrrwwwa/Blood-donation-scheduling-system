<?php
require_once __DIR__ . '/../../core/Database.php';

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Login by username (admin, center) or by email (donor)
    public function findByLogin(string $login): ?array
    {
        if ($login === '') return null;
        $stmt = $this->db->prepare(
            "SELECT id, name, role, password FROM users
             WHERE username = :a OR email = :b LIMIT 1"
        );
        $stmt->execute([':a' => $login, ':b' => $login]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // $field: 'username', 'email' or 'national_id'
    public function exists(string $field, string $value): bool
    {
        if ($field === 'national_id') {
            $sql = "SELECT 1 FROM donors WHERE national_id = :v LIMIT 1";
        } elseif ($field === 'username' || $field === 'email') {
            $sql = "SELECT 1 FROM users WHERE $field = :v LIMIT 1"; // $field is checked above
        } else {
            return false;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':v' => $value]);
        return (bool) $stmt->fetchColumn();
    }

    // $data['password'] must already be hashed. The email is also used as the username.
    public function createDonor(array $data): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO users (name, username, email, password, role)
                 VALUES (:name, :username, :email, :password, 'donor')"
            );
            $stmt->execute([
                ':name'     => $data['name'],
                ':username' => $data['email'],
                ':email'    => $data['email'],
                ':password' => $data['password'],
            ]);
            $id = (int) $this->db->lastInsertId();

            $stmt = $this->db->prepare(
                "INSERT INTO donors (user_id, phone, national_id, city_id)
                 VALUES (:id, :phone, :nid, :city)"
            );
            $stmt->execute([
                ':id'    => $id,
                ':phone' => $data['phone'],
                ':nid'   => $data['national_id'],
                ':city'  => $data['city_id'],
            ]);

            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Full list of registered donors (admin page)
    public function getDonors(): array
    {
        return $this->db->query(
            "SELECT u.id, u.name, u.email, d.phone, d.national_id, c.name AS city, d.sessions_done
            FROM donors d
            INNER JOIN users u  ON u.id = d.user_id
            INNER JOIN cities c ON c.id = d.city_id
            ORDER BY u.name"
        )->fetchAll(PDO::FETCH_ASSOC);
    }
}
