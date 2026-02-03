<?php
$conn = mysqli_connect("localhost", "root", "", "pastry_shop");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
