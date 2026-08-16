<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\RoomType;
use App\Models\Booking;
use Core\Auth;
use Core\Mailer;

class BookingController
{
    private RoomType $roomType;
    private Booking $booking;

    public function __construct()
    {
        // Deliberately no Middleware::auth() here - booking a room is
        // allowed both as a guest and as a logged-in customer. Only
        // "My Bookings" / cancelling requires being logged in.
        $this->roomType = new RoomType();
        $this->booking = new Booking();
    }

    public function create(): void
    {
        $roomTypeId = (int) ($_GET['room_type_id'] ?? 0);

        $room = $this->roomType->findById($roomTypeId);

        if (!$room) {
            http_response_code(404);
            require __DIR__ . '/../Views/errors/404.php';
            return;
        }

        $checkIn = $_GET['check_in'] ?? '';
        $checkOut = $_GET['check_out'] ?? '';
        $guests = $_GET['guests'] ?? 1;

        require __DIR__ . '/../Views/booking/create.php';
    }

    public function store(): void
    {
        $roomTypeId = (int) ($_POST['room_type_id'] ?? 0);
        $checkIn = $_POST['check_in'] ?? '';
        $checkOut = $_POST['check_out'] ?? '';
        $guests = (int) ($_POST['guests'] ?? 1);
        $specialRequests = trim($_POST['special_requests'] ?? '');

        $room = $this->roomType->findById($roomTypeId);

        $errors = [];

        if (!$room) {
            $errors[] = 'That room type no longer exists.';
        }

        $checkInDate = \DateTime::createFromFormat('Y-m-d', $checkIn);
        $checkOutDate = \DateTime::createFromFormat('Y-m-d', $checkOut);

        if (!$checkInDate || !$checkOutDate || $checkOutDate <= $checkInDate) {
            $errors[] = 'Please select a valid check-in and check-out date.';
        }

        if (Auth::check()) {
            $guestName = Auth::user()['name'];
            $guestEmail = Auth::user()['email'];
            $guestPhone = trim($_POST['guest_phone'] ?? '');
        } else {
            $guestName = trim($_POST['guest_name'] ?? '');
            $guestEmail = trim($_POST['guest_email'] ?? '');
            $guestPhone = trim($_POST['guest_phone'] ?? '');

            if ($guestName === '' || !filter_var($guestEmail, FILTER_VALIDATE_EMAIL) || $guestPhone === '') {
                $errors[] = 'Please fill in your name, a valid email, and phone number.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: ' . BASE_URL . '/booking/create?room_type_id=' . $roomTypeId);
            exit;
        }

        $nights = (int) $checkInDate->diff($checkOutDate)->days;

        $available = $this->booking->availableRooms($roomTypeId, $checkIn, $checkOut);

        if ($available < 1) {
            $_SESSION['errors'] = ['Sorry, this room type is fully booked for those dates.'];
            header('Location: ' . BASE_URL . '/booking/create?room_type_id=' . $roomTypeId);
            exit;
        }

        $pricePerNight = (float) $room['price_per_night'];
        $totalPrice = $pricePerNight * $nights;

        $txRef = 'ALMAZ-' . strtoupper(bin2hex(random_bytes(6)));

        $bookingId = $this->booking->create([
            'user_id' => Auth::id(),
            'guest_name' => $guestName,
            'guest_email' => $guestEmail,
            'guest_phone' => $guestPhone,
            'room_type_id' => $roomTypeId,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => $guests,
            'nights' => $nights,
            'price_per_night' => $pricePerNight,
            'total_price' => $totalPrice,
            'special_requests' => $specialRequests,
            'tx_ref' => $txRef
        ]);

        Mailer::send(
            $guestEmail,
            $guestName,
            'Your Almaz Hotel Booking Request',
            "<h2>Thank you, {$guestName}!</h2>
             <p>We've received your reservation request for the <strong>{$room['name']}</strong>.</p>
             <p><strong>Check-in:</strong> {$checkIn}<br>
             <strong>Check-out:</strong> {$checkOut}<br>
             <strong>Nights:</strong> {$nights}<br>
             <strong>Total:</strong> " . number_format($totalPrice, 2) . " ETB</p>
             <p>Please complete payment to confirm your booking.</p>"
        );

        header('Location: ' . BASE_URL . '/booking/confirmation?ref=' . $txRef);
        exit;
    }

    public function confirmation(): void
    {
        $ref = $_GET['ref'] ?? '';

        $booking = $this->booking->findByTxRef($ref);

        if (!$booking) {
            http_response_code(404);
            require __DIR__ . '/../Views/errors/404.php';
            return;
        }

        require __DIR__ . '/../Views/booking/confirmation.php';
    }
}
