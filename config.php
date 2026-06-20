<?php
$servername = "localhost";
$username = "root";       // Your DB Username
$password = "";           // Your DB Password
$dbname = "login_system"; // Your Database Name

$con = new mysqli($servername, $username, $password, $dbname);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>