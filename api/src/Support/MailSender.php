<?php

declare(strict_types=1);

namespace App\Support;

use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

final class MailSender
{
    private static function apiRoot(): string
    {
        return dirname(__DIR__, 2);
    }

    private static function projectRoot(): string
    {
        return dirname(self::apiRoot());
    }

    /** @return array<string, mixed> */
    public static function loadMailConfig(): array
    {
        $path = self::apiRoot() . '/mail.config.php';
        if (!is_readable($path)) {
            return ['enabled' => false];
        }
        $c = require $path;

        return is_array($c) ? $c : ['enabled' => false];
    }

    public static function sendOtpEmail(string $to, string $otpPlain): bool
    {
        $cfg = self::loadMailConfig();
        if (empty($cfg['enabled'])) {
            error_log('[Berjodoh] Mail nonaktif — OTP untuk ' . $to . ': ' . $otpPlain);

            return true;
        }

        $root = self::projectRoot();
        require_once $root . '/assets/vendors/PHPMailer/src/Exception.php';
        require_once $root . '/assets/vendors/PHPMailer/src/PHPMailer.php';
        require_once $root . '/assets/vendors/PHPMailer/src/SMTP.php';

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = (string) ($cfg['host'] ?? '');
            $mail->Port = (int) ($cfg['port'] ?? 587);
            $enc = strtolower((string) ($cfg['encryption'] ?? 'tls'));
            if ($enc === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($enc === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPSecure = '';
            }
            $mail->SMTPAuth = true;
            $mail->Username = (string) ($cfg['username'] ?? '');
            $mail->Password = (string) ($cfg['password'] ?? '');
            $mail->CharSet = PHPMailer::CHARSET_UTF8;

            $fromEmail = (string) ($cfg['from_email'] ?? $mail->Username);
            $fromName = (string) ($cfg['from_name'] ?? 'ASA Berjodoh');
            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($to);

            $mail->isHTML(true);
            $mail->Subject = 'Kode OTP reset password ASA';
            $mail->Body = '<p>Kode OTP Anda: <strong>' . htmlspecialchars($otpPlain, ENT_QUOTES, 'UTF-8') . '</strong></p>'
                . '<p>Berlaku 1 menit. Jangan bagikan kepada siapa pun.</p>';
            $mail->AltBody = 'Kode OTP reset password ASA: ' . $otpPlain . ' (berlaku 1 menit).';

            $mail->send();

            return true;
        } catch (MailException $e) {
            error_log('[Berjodoh] PHPMailer: ' . $e->getMessage());

            return false;
        }
    }
}
