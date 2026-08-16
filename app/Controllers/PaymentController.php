<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Core\Chapa;
use Core\Mailer;

class PaymentController
{
    private Booking $booking;
    private Payment $payment;
    private Chapa $chapa;

    public function __construct()
    {
        $this->booking = new Booking();
        $this->payment = new Payment();
        $this->chapa = new Chapa();
    }

    /**
     * Starts a Chapa checkout session for one booking and redirects the
     * guest to Chapa's hosted payment page.
     */
    public function initiate(): void
    {
        $ref = $_GET['ref'] ?? '';

        $booking = $this->booking->findByTxRef($ref);

        if (!$booking || $booking['payment_status'] === 'Paid') {
            http_response_code(404);
            require __DIR__ . '/../Views/errors/404.php';
            return;
        }

        $this->payment->create($booking['id'], $booking['tx_ref'], (float) $booking['total_price']);

        $nameParts = explode(' ', $booking['guest_name'], 2);

        $checkoutUrl = $this->chapa->initialize([
            'amount' => $booking['total_price'],
            'email' => $booking['guest_email'],
            'first_name' => $nameParts[0],
            'last_name' => $nameParts[1] ?? $nameParts[0],
            'tx_ref' => $booking['tx_ref'],
            'callback_url' => SITE_URL . '/payment/callback?ref=' . $booking['tx_ref'],
            'return_url' => SITE_URL . '/payment/callback?ref=' . $booking['tx_ref']
        ]);

        if (!$checkoutUrl) {
            $_SESSION['errors'] = ['Could not start payment. Please try again shortly.'];
            header('Location: ' . BASE_URL . '/booking/confirmation?ref=' . $booking['tx_ref']);
            exit;
        }

        header('Location: ' . $checkoutUrl);
        exit;
    }

    /**
     * Chapa redirects the guest's browser back here after payment.
     * We NEVER trust the redirect alone - we call Chapa's verify
     * endpoint ourselves, server-to-server, before marking anything paid.
     */
    public function callback(): void
    {
        $ref = $_GET['ref'] ?? $_GET['tx_ref'] ?? '';

        $booking = $this->booking->findByTxRef($ref);

        if (!$booking) {
            http_response_code(404);
            require __DIR__ . '/../Views/errors/404.php';
            return;
        }

        $verification = $this->chapa->verify($ref);

        if ($verification && $verification['status'] === 'success') {

            $this->booking->markPaid($booking['id']);
            $this->payment->markSuccess($ref);

            Mailer::send(
                $booking['guest_email'],
                $booking['guest_name'],
                'Payment Confirmed - Almaz Hotel',
                "<h2>Payment received, {$booking['guest_name']}!</h2>
                 <p>Your payment of <strong>" . number_format((float) $booking['total_price'], 2) . " ETB</strong>
                 for the <strong>{$booking['room_name']}</strong> has been confirmed.</p>
                 <p><strong>Check-in:</strong> {$booking['check_in']}<br>
                 <strong>Check-out:</strong> {$booking['check_out']}</p>
                 <p>We look forward to welcoming you to Almaz Hotel!</p>"
            );

            $_SESSION['success'] = ['Payment successful! Your booking is now confirmed.'];

        } else {

            $this->payment->markFailed($ref);

            $_SESSION['errors'] = ['Payment could not be verified. Please try again or contact us.'];
        }

        header('Location: ' . BASE_URL . '/booking/confirmation?ref=' . $ref);
        exit;
    }
}
