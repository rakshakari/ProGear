<?php

require_once __DIR__ . '/../db.php';

// Allow logout only through POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

// Verify CSRF token
csrf_check();

// Remove admin session
unset($_SESSION['admin_id']);

// Regenerate session ID
session_regenerate_id(true);

// Redirect to admin login
header('Location: login.php');
exit;