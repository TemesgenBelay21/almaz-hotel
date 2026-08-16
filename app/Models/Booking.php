<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;
use PDO;

class Booking extends Model
{
    /**
     * How many rooms of this type are still free for the given date range.
     *
     * Two date ranges [check_in, check_out) overlap if:
     *   existing.check_in < new.check_out  AND  existing.check_out > new.check_in
     * Any booking that overlaps counts as "using up" one of that room
     * type's physical rooms for those dates. Cancelled bookings don't
     * count - they never actually occupied a room.
     */
    public function availableRooms(int $roomTypeId, string $checkIn, string $checkOut): int
    {
        $totalStmt = $this->db->prepare(
            "SELECT total_rooms FROM room_types WHERE id = :id"
        );
        $totalStmt->execute(['id' => $roomTypeId]);
        $totalRooms = (int) $totalStmt->fetchColumn();

        $overlapStmt = $this->db->prepare(
            "SELECT COUNT(*) FROM bookings
             WHERE room_type_id = :room_type_id
             AND status != 'Cancelled'
             AND check_in < :check_out
             AND check_out > :check_in"
        );

        $overlapStmt->execute([
            'room_type_id' => $roomTypeId,
            'check_in' => $checkIn,
            'check_out' => $checkOut
        ]);

        $booked = (int) $overlapStmt->fetchColumn();

        return max(0, $totalRooms - $booked);
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO bookings
                (user_id, guest_name, guest_email, guest_phone, room_type_id,
                 check_in, check_out, guests, nights, price_per_night, total_price,
                 special_requests, tx_ref)
                VALUES
                (:user_id, :guest_name, :guest_email, :guest_phone, :room_type_id,
                 :check_in, :check_out, :guests, :nights, :price_per_night, :total_price,
                 :special_requests, :tx_ref)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function findById(int $id)
    {
        $stmt = $this->db->prepare(
            "SELECT bookings.*, room_types.name AS room_name, room_types.image_main
             FROM bookings
             JOIN room_types ON bookings.room_type_id = room_types.id
             WHERE bookings.id = :id"
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function findByIdForUser(int $id, int $userId)
    {
        $stmt = $this->db->prepare(
            "SELECT bookings.*, room_types.name AS room_name, room_types.image_main
             FROM bookings
             JOIN room_types ON bookings.room_type_id = room_types.id
             WHERE bookings.id = :id AND bookings.user_id = :user_id"
        );

        $stmt->execute(['id' => $id, 'user_id' => $userId]);

        return $stmt->fetch();
    }

    public function findByTxRef(string $txRef)
    {
        $stmt = $this->db->prepare(
            "SELECT bookings.*, room_types.name AS room_name, room_types.image_main
             FROM bookings
             JOIN room_types ON bookings.room_type_id = room_types.id
             WHERE bookings.tx_ref = :tx_ref"
        );

        $stmt->execute(['tx_ref' => $txRef]);

        return $stmt->fetch();
    }

    public function byUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT bookings.*, room_types.name AS room_name, room_types.image_main
             FROM bookings
             JOIN room_types ON bookings.room_type_id = room_types.id
             WHERE bookings.user_id = :user_id
             ORDER BY bookings.check_in DESC"
        );

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function all(): array
    {
        $sql = "SELECT bookings.*, room_types.name AS room_name
                FROM bookings
                JOIN room_types ON bookings.room_type_id = room_types.id
                ORDER BY bookings.created_at DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function calendarBetween(string $from, string $to): array
    {
        $stmt = $this->db->prepare(
            "SELECT bookings.*, room_types.name AS room_name
             FROM bookings
             JOIN room_types ON bookings.room_type_id = room_types.id
             WHERE bookings.status != 'Cancelled'
             AND bookings.check_in < :to
             AND bookings.check_out > :from
             ORDER BY bookings.check_in ASC"
        );

        $stmt->execute(['from' => $from, 'to' => $to]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE bookings SET status = :status WHERE id = :id");

        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function markPaid(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE bookings SET payment_status = 'Paid', status = 'Confirmed' WHERE id = :id"
        );

        return $stmt->execute(['id' => $id]);
    }

    public function cancel(int $id): bool
    {
        return $this->updateStatus($id, 'Cancelled');
    }

    public function countTodayCheckins(): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM bookings WHERE check_in = CURDATE() AND status != 'Cancelled'"
        );
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function countTodayCheckouts(): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM bookings WHERE check_out = CURDATE() AND status != 'Cancelled'"
        );
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function currentlyOccupiedRooms(): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM bookings
             WHERE status != 'Cancelled'
             AND check_in <= CURDATE() AND check_out > CURDATE()"
        );
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function totalRoomsAvailableInHotel(): int
    {
        return (int) $this->db
            ->query("SELECT COALESCE(SUM(total_rooms), 0) FROM room_types")
            ->fetchColumn();
    }

    public function revenueThisMonth(): float
    {
        $stmt = $this->db->query(
            "SELECT COALESCE(SUM(total_price), 0) FROM bookings
             WHERE payment_status = 'Paid'
             AND MONTH(created_at) = MONTH(CURDATE())
             AND YEAR(created_at) = YEAR(CURDATE())"
        );

        return (float) $stmt->fetchColumn();
    }

    public function revenueByMonth(): array
    {
        $sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') AS month,
                       SUM(total_price) AS revenue
                FROM bookings
                WHERE payment_status = 'Paid'
                GROUP BY month
                ORDER BY month ASC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mostBookedRoomType(): ?array
    {
        $sql = "SELECT room_types.name, COUNT(*) AS total
                FROM bookings
                JOIN room_types ON bookings.room_type_id = room_types.id
                WHERE bookings.status != 'Cancelled'
                GROUP BY bookings.room_type_id
                ORDER BY total DESC
                LIMIT 1";

        $result = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    public function countAll(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    }
}
