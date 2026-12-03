<?php
require "config/db.php";

$name  = $_POST['name'];
$email = $_POST['email'];
$pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $pass);

if ($stmt->execute()) {
    echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
} else {
    echo "<script>alert('Email already exists!'); window.location='register.php';</script>";
}
?>