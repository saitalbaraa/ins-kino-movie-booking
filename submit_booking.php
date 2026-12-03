<?php
session_start();
require "config/db.php";

$movie = $_POST["movie"];
$seat  = $_POST["seat"];
$user  = $_SESSION["user_id"];

// Mark seat as taken
$stmt = $conn->prepare("INSERT INTO seats (movie, seat, is_taken) VALUES (?, ?, 1)");
$stmt->bind_param("ss", $movie, $seat);
$stmt->execute();

// Save full booking record
$stmt2 = $conn->prepare("INSERT INTO bookings (user_id, movie, seat) VALUES (?, ?, ?)");
$stmt2->bind_param("iss", $user, $movie, $seat);
$stmt2->execute();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Booking Confirmed - INS-KINO</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-dark text-white"
style="background:url('images/cinema-bg.jpg') no-repeat center center fixed; background-size:cover;">

<?php include 'partials/navbar.php'; ?>

<div class="container mt-5">
    <div class="card bg-dark text-white p-5 shadow-lg"
         style="backdrop-filter: blur(6px); background:rgba(0,0,0,0.6);">

        <h1 class="text-center text-success mb-3">✔ Booking Confirmed!</h1>

        <p class="text-center fs-4">
            <strong>Movie:</strong> 
            <span class="text-warning"><?php echo $movie; ?></span><br>

            <strong>Seat:</strong> 
            <span class="text-warning"><?php echo $seat; ?></span><br>

            <strong>Date:</strong>
            <?php echo date("Y-m-d H:i"); ?>
        </p>

        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-warning px-4 py-2">Back to Home</a>
        </div>

    </div>
</div>

</body>
</html>