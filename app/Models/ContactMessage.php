<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;
use PDO;

class ContactMessage extends Model
{
    public function create(array $data): bool
    {
        $sql = "INSERT INTO contact_messages(name, email, subject, message)
                VALUES(:name, :email, :subject, :message)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    public function all(): array
    {
        $sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
