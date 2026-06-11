<?php
/**
 * Email Helper — PHPMailer + SMTP
 * ─────────────────────────────────────────────────────────
 * Install:  composer require phpmailer/phpmailer
 *
 * Set these in your .env or config file:
 *   SMTP_HOST      smtp.gmail.com
 *   SMTP_PORT      587
 *   SMTP_USER      yourname@gmail.com
 *   SMTP_PASS      xxxx xxxx xxxx xxxx   (Gmail App Password)
 *   SMTP_FROM      yourname@gmail.com
 *   SMTP_FROM_NAME ALTmod
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Render an email template file into an HTML string.
 *
 * @param  string $template  Path relative to views/  e.g. 'components/emails/password-reset'
 * @param  array  $data      Variables available inside the template
 * @return string            Rendered HTML
 */
function renderEmailTemplate(string $template, array $data = []): string {
    $path = BASE_PATH . '/views/' . ltrim($template, '/') . '.php';

    if (!file_exists($path)) {
        throw new \RuntimeException("Email template not found: {$path}");
    }

    extract($data, EXTR_SKIP);
    ob_start();
    include $path;
    return ob_get_clean();
}

/**
 * Send an email using PHPMailer + SMTP.
 *
 * @param  string $toEmail    Recipient email
 * @param  string $toName     Recipient name
 * @param  string $subject    Email subject
 * @param  string $htmlBody   Rendered HTML body
 * @return bool               true on success, false on failure
 */
function sendEmail(string $toEmail, string $toName, string $subject, string $htmlBody): bool {
    // ── SMTP credentials ───────────────────────────────────────────────────
    // Read from config or define directly here during development
    $smtpHost     = defined('SMTP_HOST')      ? SMTP_HOST      : 'smtp.gmail.com';
    $smtpPort     = defined('SMTP_PORT')      ? (int)SMTP_PORT : 587;
    $smtpUser     = defined('SMTP_USER')      ? SMTP_USER      : 'yourname@gmail.com';
    $smtpPass     = defined('SMTP_PASS')      ? SMTP_PASS      : 'your-app-password';
    $smtpFrom     = defined('SMTP_FROM')      ? SMTP_FROM      : $smtpUser;
    $smtpFromName = defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : 'Altmod';
    // ──────────────────────────────────────────────────────────────────────

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = $smtpHost;
        $mail->SMTPAuth   = true;
        $mail->Username   = $smtpUser;
        $mail->Password   = $smtpPass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS on port 587
        $mail->Port       = $smtpPort;
        $mail->CharSet    = 'UTF-8';

        // Sender & recipient
        $mail->setFrom($smtpFrom, $smtpFromName);
        $mail->addAddress($toEmail, $toName);
        $mail->addReplyTo($smtpFrom, $smtpFromName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;

        // Plain text fallback (strip tags)
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '</p>', '</tr>'], "\n", $htmlBody));

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log('PHPMailer error to ' . $toEmail . ': ' . $mail->ErrorInfo);
        return false;
    }
}