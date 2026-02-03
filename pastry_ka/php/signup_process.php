<?php
require_once "config.php";
session_start();

$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$query = "INSERT INTO users (full_name, email, password)
          VALUES ('$name', '$email', '$password')";

if (mysqli_query($conn, $query)) {
    $_SESSION['user_id'] = mysqli_insert_id($conn);
    $_SESSION['user_name'] = $name;
    header("Location: ../dashboard.php");
} else {
    header("Location: ../signup.php");
}
