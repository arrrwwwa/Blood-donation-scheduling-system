<?php
class Reservation
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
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
        $sql = "UPDATE reservations
                SET status = 'completed'
                WHERE id = :id
                AND center_id = :center
                AND status = 'booked'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':center' => $centerId,
        ]);

        return $stmt->rowCount() > 0;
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