<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;
use PDO;

class Review extends Model
{
    public function create(array $data): bool
    {
        $sql = "INSERT INTO reviews(user_id, booking_id, room_type_id, rating, comment)
                VALUES(:user_id, :booking_id, :room_type_id, :rating, :comment)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    public function approvedForRoomType(int $roomTypeId): array
    {
        $stmt = $this->db->prepare(
            "SELECT reviews.*, users.first_name, users.last_name
             FROM reviews
             JOIN users ON reviews.user_id = users.id
             WHERE reviews.room_type_id = :id AND reviews.status = 'Approved'
             ORDER BY reviews.created_at DESC"
        );

        $stmt->execute(['id' => $roomTypeId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function recentApproved(int $limit = 3): array
    {
        $stmt = $this->db->prepare(
            "SELECT reviews.*, users.first_name, users.last_name, room_types.name AS room_name
             FROM reviews
             JOIN users ON reviews.user_id = users.id
             JOIN room_types ON reviews.room_type_id = room_types.id
             WHERE reviews.status = 'Approved'
             ORDER BY reviews.created_at DESC
             LIMIT :limit"
        );

        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function existsForBooking(int $bookingId): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM reviews WHERE booking_id = :id"
        );

        $stmt->execute(['id' => $bookingId]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function all(): array
    {
        $sql = "SELECT reviews.*, users.first_name, users.last_name, room_types.name AS room_name
                FROM reviews
                JOIN users ON reviews.user_id = users.id
                JOIN room_types ON reviews.room_type_id = room_types.id
                ORDER BY reviews.created_at DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE reviews SET status = :status WHERE id = :id");

        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function averageRating(int $roomTypeId): float
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(AVG(rating), 0) FROM reviews
             WHERE room_type_id = :id AND status = 'Approved'"
        );

        $stmt->execute(['id' => $roomTypeId]);

        return round((float) $stmt->fetchColumn(), 1);
    }
}
