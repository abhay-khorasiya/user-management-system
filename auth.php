<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Require user to be logged in. Pages that include this file will redirect
// to `index.php` (public landing) when no session is present.
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

?>
