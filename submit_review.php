<?php
session_start();
require "config/db.php";

$movie = $_POST["movie"];
$name = $_POST["username"];
$rating = $_POST["rating"];
$comment = $_POST["comment"];

$stmt = $conn->prepare("INSERT INTO reviews (movie, username, rating, comment) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssis", $movie, $name, $rating, $comment);

$stmt->execute();

header("Location: reviews.php?movie=" . urlencode($movie));
exit;
?>