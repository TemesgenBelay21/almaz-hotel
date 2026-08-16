<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class Payment extends Model
{
    public function create(int $bookingId, string $txRef, float $amount): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO payments(booking_id, tx_ref, amount) VALUES(:booking_id, :tx_ref, :amount)"
        );

        return $stmt->execute([
            'booking_id' => $bookingId,
            'tx_ref' => $txRef,
            'amount' => $amount
        ]);
    }

    public function markSuccess(string $txRef): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE payments SET status = 'Success' WHERE tx_ref = :tx_ref"
        );

        return $stmt->execute(['tx_ref' => $txRef]);
    }

    public function markFailed(string $txRef): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE payments SET status = 'Failed' WHERE tx_ref = :tx_ref"
        );

        return $stmt->execute(['tx_ref' => $txRef]);
    }
}
