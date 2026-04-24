<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "looplab_db";

$conn = mysqli_connect($host, $user, $password, $db);

if (!$conn) {
    die("Database connection failed");
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>