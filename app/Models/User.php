<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;
use PDO;

class User extends Model
{
    public function create(array $data): bool
    {
        $sql = "INSERT INTO users(first_name, last_name, email, phone, password)
                VALUES(:first_name, :last_name, :email, :phone, :password)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password']
        ]);
    }

    public function findByEmail(string $email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");

        $stmt->bindValue(':email', $email);

        $stmt->execute();

        return $stmt->fetch();
    }

    public function findById(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function updateProfile(int $id, array $data): bool
    {
        $sql = "UPDATE users
                SET first_name = :first_name,
                    last_name = :last_name,
                    phone = :phone
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'],
            'id' => $id
        ]);
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM users WHERE role = 'customer' ORDER BY created_at DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateRole(int $id, string $role): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET role = :role WHERE id = :id");

        return $stmt->execute(['role' => $role, 'id' => $id]);
    }

    public function countAll(): int
    {
        return (int) $this->db
            ->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")
            ->fetchColumn();
    }
}
