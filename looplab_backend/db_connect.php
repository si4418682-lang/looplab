<?php
$conn = mysqli_connect("localhost", "root", "", "looplab_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
