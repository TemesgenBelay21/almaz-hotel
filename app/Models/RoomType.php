<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;
use PDO;

class RoomType extends Model
{
    public function all(): array
    {
        $sql = "SELECT * FROM room_types WHERE status = 'active' ORDER BY price_per_night ASC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function allForAdmin(): array
    {
        $sql = "SELECT * FROM room_types ORDER BY id DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM room_types WHERE id = :id");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function findBySlug(string $slug)
    {
        $stmt = $this->db->prepare("SELECT * FROM room_types WHERE slug = :slug");

        $stmt->execute(['slug' => $slug]);

        return $stmt->fetch();
    }

    public function images(int $roomTypeId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM room_images WHERE room_type_id = :id"
        );

        $stmt->execute(['id' => $roomTypeId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO room_types
                (name, slug, description, price_per_night, capacity, size_sqm, total_rooms, amenities, image_main)
                VALUES
                (:name, :slug, :description, :price_per_night, :capacity, :size_sqm, :total_rooms, :amenities, :image_main)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE room_types SET
                    name = :name,
                    slug = :slug,
                    description = :description,
                    price_per_night = :price_per_night,
                    capacity = :capacity,
                    size_sqm = :size_sqm,
                    total_rooms = :total_rooms,
                    amenities = :amenities
                WHERE id = :id";

        $data['id'] = $id;

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    public function updateImage(int $id, string $imagePath): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE room_types SET image_main = :image WHERE id = :id"
        );

        return $stmt->execute(['image' => $imagePath, 'id' => $id]);
    }

    public function addGalleryImage(int $roomTypeId, string $imagePath): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO room_images(room_type_id, image_path) VALUES(:id, :path)"
        );

        return $stmt->execute(['id' => $roomTypeId, 'path' => $imagePath]);
    }

    public function toggleStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE room_types SET status = :status WHERE id = :id"
        );

        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM room_types WHERE id = :id");

        return $stmt->execute(['id' => $id]);
    }
}
