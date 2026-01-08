<?php
// auth_check.php - Include this on every protected page
session_start();
require_once 'config.php';
require_once 'function.php';

// Check if session token exists
if (!isset($_SESSION['session_token'])) {
    header("Location: login.php");
    exit();
}

$token = $_SESSION['session_token'];

// Verify session token in database
$session_data = fetchRow('user_sessions', 
    'session_token=eq.' . urlencode($token) . 
    '&expires_at=gt.' . date('Y-m-d H:i:s')
);

if (!$session_data) {
    // Invalid or expired session
    unset($_SESSION['session_token']);
    unset($_SESSION['user_id']);
    header("Location: login.php?expired=1");
    exit();
}

// Get user data
$current_user = fetchRowById('users', $session_data['user_id']);

if (!$current_user) {
    // User doesn't exist (deleted)
    unset($_SESSION['session_token']);
    unset($_SESSION['user_id']);
    header("Location: login.php?expired=1");
    exit();
}

// Update session expiry (optional - extend on activity)
$new_expires = date('Y-m-d H:i:s', strtotime('+30 days'));
executeSQL('user_sessions', [
    'expires_at' => $new_expires
], 'PATCH', 'session_token=eq.' . urlencode($token));

// Store user data globally
$user_id = $current_user['id'];
?>