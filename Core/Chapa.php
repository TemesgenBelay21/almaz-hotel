<?php

declare(strict_types=1);

namespace Core;

class Chapa
{
    private string $secretKey;
    private string $baseUrl;

    public function __construct()
    {
        $config = require __DIR__ . '/../config/chapa.php';

        $this->secretKey = $config['secret_key'];
        $this->baseUrl = $config['base_url'];
    }

    /**
     * Ask Chapa to start a payment session for one booking.
     * Returns the checkout URL to redirect the guest to, or null on failure.
     */
    public function initialize(array $data): ?string
    {
        $payload = [
            'amount' => $data['amount'],
            'currency' => 'ETB',
            'email' => $data['email'],
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'tx_ref' => $data['tx_ref'],
            'callback_url' => $data['callback_url'],
            'return_url' => $data['return_url'],
            'customization' => [
                'title' => 'Almaz Hotel',
                'description' => 'Room booking payment'
            ]
        ];

        $response = $this->request(
            'POST',
            '/transaction/initialize',
            $payload
        );

        if ($response && $response['status'] === 'success') {
            return $response['data']['checkout_url'];
        }

        return null;
    }

    /**
     * Ask Chapa whether a given transaction reference actually succeeded.
     * This is called from our own callback route - never trust the
     * redirect alone, always verify server-to-server.
     */
    public function verify(string $txRef): ?array
    {
        $response = $this->request(
            'GET',
            '/transaction/verify/' . $txRef
        );

        if ($response && $response['status'] === 'success') {
            return $response['data'];
        }

        return null;
    }

    private function request(string $method, string $path, ?array $payload = null): ?array
    {
        $ch = curl_init($this->baseUrl . $path);

        $headers = [
            'Authorization: Bearer ' . $this->secretKey,
            'Content-Type: application/json'
        ];

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }

        $result = curl_exec($ch);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error) {
            error_log('Chapa request failed: ' . $error);
            return null;
        }

        $decoded = json_decode($result, true);

        return is_array($decoded) ? $decoded : null;
    }
}
