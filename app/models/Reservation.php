<?php
require_once __DIR__ . '/../../core/Database.php';

class Reservation
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    private const DETAILS = "SELECT r.id, r.reservation_no, r.donor_id, r.center_id, r.type_id,
                    r.scheduled_date, r.status,
                    u.name AS donor_name, u.email AS donor_email,
                    d.phone AS donor_phone, d.national_id AS donor_national_id,
                    t.name AS type, t.required_sessions
                FROM reservations r
                INNER JOIN donors d ON d.user_id = r.donor_id
                INNER JOIN users u ON u.id = d.user_id
                INNER JOIN donation_types t ON t.id = r.type_id";

    /** One reservation with donor and type details, or null. */
    public function findByNumber(string $no): ?array
    {
        $stmt = $this->db->prepare(self::DETAILS . " WHERE r.reservation_no = :no LIMIT 1");
        $stmt->execute([':no' => $no]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /** Today's non-cancelled reservations at one center. */
    public function todayForCenter(int $centerId): array
    {
        $stmt = $this->db->prepare(
            self::DETAILS . " WHERE r.center_id = :center
                              AND r.scheduled_date = CURDATE()
                              AND r.status <> 'cancelled'
                              ORDER BY r.id"
        );
        $stmt->execute([':center' => $centerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Return a donor's reservations with the center and donation type names */
    public function forDonor(int $donorId): array
    {
        $sql = "SELECT r.id, r.reservation_no, r.scheduled_date, r.status,
                u.name AS center, t.name AS type
                FROM reservations r
                INNER JOIN blood_bank_centers b ON b.user_id = r.center_id
                INNER JOIN users u ON u.id = b.user_id
                INNER JOIN donation_types t ON t.id = r.type_id
                WHERE r.donor_id = :donor
                ORDER BY r.scheduled_date DESC, r.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':donor' => $donorId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Latest non-cancelled reservation date for this donation type.
     * Booked reservations count too, so a donor cannot book overlapping
     * appointments inside the required medical gap.
     */
    public function lastDate(int $donorId, int $typeId): ?string
    {
        $sql = "SELECT MAX(scheduled_date)
                FROM reservations
                WHERE donor_id = :donor
                AND type_id = :type
                AND status IN ('booked', 'completed')";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':donor' => $donorId,
            ':type' => $typeId,
        ]);

        $date = $stmt->fetchColumn();
        return $date !== false && $date !== null ? (string) $date : null;
    }

    /** Create a booked reservation and return its reservation number. */
    public function create(int $donorId, int $centerId, int $typeId, string $date): string
    {
        $reservationNo = $this->generateReservationNo();

        $sql = "INSERT INTO reservations
                    (reservation_no, donor_id, center_id, type_id, scheduled_date, status)
                VALUES
                    (:no, :donor, :center, :type, :date, 'booked')";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':no' => $reservationNo,
            ':donor' => $donorId,
            ':center' => $centerId,
            ':type' => $typeId,
            ':date' => $date,
        ]);

        return $reservationNo;
    }

    /** A donor can cancel only their own reservation while it is still booked. */
    public function cancel(int $id, int $donorId): bool
    {
        $sql = "UPDATE reservations
                SET status = 'cancelled'
                WHERE id = :id
                AND donor_id = :donor
                AND status = 'booked'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':donor' => $donorId,
        ]);

        return $stmt->rowCount() > 0;
    }

    /** A center can complete only a reservation belonging to that center. */
    public function complete(int $id, int $centerId): bool
    {
         $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                "UPDATE reservations
                 SET status = 'completed'
                 WHERE id = :id
                 AND center_id = :center
                 AND status = 'booked'"
            );
            $stmt->execute([':id' => $id, ':center' => $centerId]);
            $done = $stmt->rowCount() > 0;

            if ($done) {
                $stmt = $this->db->prepare(
                    "UPDATE donors d
                     INNER JOIN reservations r ON r.donor_id = d.user_id
                     SET d.sessions_done = d.sessions_done + 1
                     WHERE r.id = :id"
                );
                $stmt->execute([':id' => $id]);
            }

            $this->db->commit();
            return $done;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /** Count completed sessions for a donor and donation type. */
    public function completedCount(int $donorId, int $typeId): int
    {
        $sql = "SELECT COUNT(*)
                FROM reservations
                WHERE donor_id = :donor
                AND type_id = :type
                AND status = 'completed'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':donor' => $donorId,
            ':type' => $typeId,
        ]);

        return (int) $stmt->fetchColumn();
    }

    /** Generate a reservation number that fits VARCHAR(20). */
    private function generateReservationNo(): string
    {
        $check = $this->db->prepare(
            'SELECT 1 FROM reservations WHERE reservation_no = :number LIMIT 1'
        );

        do {
            // RES-YYYYMMDD-XXXXXX = 19 characters.
            $number = 'RES-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $check->execute([':number' => $number]);
        } while ($check->fetchColumn());

        return $number;
    }
}
