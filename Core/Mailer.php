<?php

declare(strict_types=1);

namespace Core;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    public static function send(string $toEmail, string $toName, string $subject, string $bodyHtml): bool
    {
        $config = require __DIR__ . '/../config/mail.php';

        $mail = new PHPMailer(true);

        try {

            $mail->isSMTP();

            $mail->Host = $config['host'];

            $mail->SMTPAuth = true;

            $mail->Username = $config['username'];

            $mail->Password = $config['password'];

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

            $mail->Port = $config['port'];

            $mail->setFrom($config['username'], $config['from_name']);

            $mail->addAddress($toEmail, $toName);

            $mail->isHTML(true);

            $mail->Subject = $subject;

            $mail->Body = $bodyHtml;

            $mail->send();

            return true;

        } catch (Exception $e) {

            error_log('Mailer failed: ' . $mail->ErrorInfo);

            return false;

        }
    }
}
