<?php
$conn = new mysqli("db", "temple_user", "temple_pass", "temple_app");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
