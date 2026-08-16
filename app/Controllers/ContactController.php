<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ContactMessage;
use Core\Mailer;

class ContactController
{
    private ContactMessage $contact;

    public function __construct()
    {
        $this->contact = new ContactMessage();
    }

    public function index(): void
    {
        require __DIR__ . '/../Views/contact/index.php';
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
            $_SESSION['errors'] = ['Please fill in your name, a valid email, and your message.'];
            header('Location: ' . BASE_URL . '/contact');
            exit;
        }

        $this->contact->create([
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message
        ]);

        Mailer::send(
            $email,
            $name,
            'We received your message - Almaz Hotel',
            "<h2>Thank you, {$name}!</h2>
             <p>We've received your message and will get back to you within 24 hours.</p>"
        );

        $_SESSION['success'] = ['Your message has been sent. We will get back to you shortly.'];

        header('Location: ' . BASE_URL . '/contact');
        exit;
    }
}
