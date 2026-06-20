<?php
require_once 'auth.php';
include 'config.php';

// Only admins may delete users
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: admin.php');
    exit();
}

$id = intval($_GET['id']);
$sql = "DELETE FROM user WHERE id = $id";
mysqli_query($con, $sql);

header('Location: admin.php');
exit();
?>