<?php
// contact/send.php - procedural form processing for company flow
session_start();

$config = require __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/models/Mailer.php';

$errors = [];
$data = [];

// collect
$data['name'] = trim($_POST['name'] ?? '');
$data['dob'] = trim($_POST['dob'] ?? '');
$data['address'] = trim($_POST['address'] ?? '');
$data['question'] = trim($_POST['question'] ?? '');
$data['email'] = trim($_POST['email'] ?? '');

if ($data['name'] === '') {
    $errors[] = 'Name is required.';
}
if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email is required.';
}

// handle upload
$attachmentPath = null;
if (!empty($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['photo'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload error.';
    } else {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
        if (!in_array($ext, $allowed, true)) {
            $errors[] = 'Invalid file type. Allowed: pdf, jpg, png.';
        }
        if ($file['size'] > $config['max_file_size']) {
            $errors[] = 'File is too large (max 5MB).';
        }

        if (empty($errors)) {
            $uploadDir = $config['upload_dir'];
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $safeName = preg_replace('/[^a-z0-9._-]/i', '_', basename($file['name']));
            $target = $uploadDir . '/' . time() . '_' . bin2hex(random_bytes(6)) . '_' . $safeName;
            if (!move_uploaded_file($file['tmp_name'], $target)) {
                $errors[] = 'Failed to move uploaded file.';
            } else {
                $attachmentPath = $target;
            }
        }
    }
}

if (!empty($errors)) {
    // show the form again with errors
    include __DIR__ . '/index.php';
    exit;
}

// send emails
$mailer = new Mailer($config);

$subjectAdmin = 'New contact form submission';
$bodyAdmin = "<h2>New contact form submission</h2>";
$bodyAdmin .= '<p><strong>Name:</strong> ' . htmlspecialchars($data['name']) . '</p>';
$bodyAdmin .= '<p><strong>Email:</strong> ' . htmlspecialchars($data['email']) . '</p>';
$bodyAdmin .= '<p><strong>Date of Birth:</strong> ' . htmlspecialchars($data['dob']) . '</p>';
$bodyAdmin .= '<p><strong>Address:</strong> ' . nl2br(htmlspecialchars($data['address'])) . '</p>';
$bodyAdmin .= '<p><strong>Question:</strong> ' . nl2br(htmlspecialchars($data['question'])) . '</p>';

try {
    $mailer->send($config['admin_email'], $subjectAdmin, $bodyAdmin, $attachmentPath);

    $subjectUser = 'We received your message';
    $bodyUser = "<p>Hi " . htmlspecialchars($data['name']) . ",</p>";
    $bodyUser .= '<p>Thanks for contacting us. We received your message and will reply shortly.</p>';
    $bodyUser .= '<p>Below is a copy of your submission:</p>';
    $bodyUser .= $bodyAdmin;

    $mailer->send($data['email'], $subjectUser, $bodyUser, $attachmentPath);

    // success — show thank you
    include __DIR__ . '/thankyou.php';
    exit;
} catch (Exception $e) {
    $errors[] = 'Failed to send email: ' . $e->getMessage();
    include __DIR__ . '/index.php';
    exit;
}
