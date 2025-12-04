<?php
// Example config file — copy to `config.php` and fill in real values
return [
    // Admin email where the form will be sent
    'admin_email' => 'admin@example.com',

    // From address used for outgoing mail
    'from_email' => 'no-reply@example.com',
    'from_name' => 'Custom Contact Form',

    // Upload settings
    'upload_dir' => __DIR__ . '/../uploads',
    'max_file_size' => 5 * 1024 * 1024, // 5 MB

    // SMTP settings for PHPMailer (example for Gmail App Password)
    'smtp' => [
        'host' => 'smtp.gmail.com',
        'username' => 'youraccount@gmail.com',
        'password' => 'your-app-password-here',
        'port' => 587,
        'secure' => 'tls' // 'tls' or 'ssl' or '' for none
    ]
];
