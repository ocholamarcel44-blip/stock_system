<?php
$conn = mysqli_connect("localhost", "root", "", "stocksystem");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>