<?php

// Attempt to load Composer autoload, or fall back to a cloned copy of PHPMailer
$autoload = __DIR__ . '/../../vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
} else {
    $phpmailerSrc = __DIR__ . '/../../vendor/phpmailer/phpmailer/src/';
    if (file_exists($phpmailerSrc . 'PHPMailer.php')) {
        require_once $phpmailerSrc . 'Exception.php';
        require_once $phpmailerSrc . 'PHPMailer.php';
        require_once $phpmailerSrc . 'SMTP.php';
    }
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    private $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /**
     * Send an email via PHPMailer
     * @param string $to
     * @param string $subject
     * @param string $htmlBody
     * @param string|null $attachmentPath
     * @throws Exception
     */
    public function send(string $to, string $subject, string $htmlBody, string $attachmentPath = null)
    {
        if (!class_exists(PHPMailer::class)) {
            throw new Exception('PHPMailer not found. Run `composer require phpmailer/phpmailer`.');
        }

        $mail = new PHPMailer(true);

        // SMTP
        $smtp = $this->config['smtp'] ?? null;
        if ($smtp) {
            $mail->isSMTP();
            $mail->Host = $smtp['host'] ?? '';
            $mail->SMTPAuth = true;
            $mail->Username = $smtp['username'] ?? '';
            $mail->Password = $smtp['password'] ?? '';
            $mail->SMTPSecure = $smtp['secure'] ?? '';
            $mail->Port = $smtp['port'] ?? 587;
        }

        $mail->setFrom($this->config['from_email'] ?? 'no-reply@example.com', $this->config['from_name'] ?? 'No Reply');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;

        if ($attachmentPath && file_exists($attachmentPath)) {
            $mail->addAttachment($attachmentPath);
        }

        if (!$mail->send()) {
            throw new Exception('Mail error: ' . $mail->ErrorInfo);
        }

        return true;
    }
}
