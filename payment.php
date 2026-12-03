<?php
session_start();
if (!isset($_POST["seat"])) {
    header("Location: index.php");
    exit;
}

$movie = $_POST["movie"];
$seat  = $_POST["seat"];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Payment - INS-KINO</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-dark text-white" 
style="background:url('images/cinema-bg.jpg') no-repeat center center fixed; background-size:cover;">

<?php include "partials/navbar.php"; ?>

<div class="container mt-5">
    <div class="card bg-dark text-white p-4 shadow-lg"
         style="backdrop-filter: blur(6px); background:rgba(0,0,0,0.6);">

        <h2 class="text-center text-warning">Payment</h2>

        <form action="submit_booking.php" method="POST">

            <input type="hidden" name="movie" value="<?php echo $movie; ?>">
            <input type="hidden" name="seat" value="<?php echo $seat; ?>">

            <label>Card Number</label>
            <input type="text" class="form-control mb-3" required>

            <label>Expiry Date</label>
            <input type="text" class="form-control mb-3" required>

            <label>CVV</label>
            <input type="password" class="form-control mb-3" required>

            <button class="btn btn-warning w-100 mt-2">Pay Now</button>
        </form>
    </div>
</div>

</body>
</html>