<?php
require_once __DIR__ . '/../db.php';

$isAjax = is_ajax();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    if ($isAjax) {
        json_response([
            'success' => false,
            'message' => 'Invalid request method.'
        ], 405);
    }

    header('Location: ../pages/contact.html');
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$subject  = trim($_POST['subject'] ?? '');
$message  = trim($_POST['message'] ?? '');

if (
    $fullName === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $subject === '' ||
    $message === ''
) {
    if ($isAjax) {
        json_response([
            'success' => false,
            'message' => 'Please complete all fields with a valid email address.'
        ], 422);
    }

    header('Location: ../pages/contact.html?error=1');
    exit;
}

try {

    $stmt = $conn->prepare(
        "INSERT INTO contact_messages
        (full_name, email, subject, message)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        'ssss',
        $fullName,
        $email,
        $subject,
        $message
    );

    $stmt->execute();

    if ($isAjax) {
        json_response([
            'success' => true,
            'message' => 'Your message has been sent successfully!'
        ]);
    }

    header('Location: ../pages/contact.html?sent=1');
    exit;

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    if ($isAjax) {
        json_response([
            'success' => false,
            'message' => 'Unable to send your message. Please try again.'
        ], 500);
    }

    header('Location: ../pages/contact.html?error=1');
    exit;
}