<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require "config/db.php";

$movie = $_GET["movie"];

// Fetch taken seats
$query = $conn->prepare("SELECT seat FROM seats WHERE movie = ? AND is_taken = 1");
$query->bind_param("s", $movie);
$query->execute();
$result = $query->get_result();

$takenSeats = [];
while ($row = $result->fetch_assoc()) {
    $takenSeats[] = $row["seat"];
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Book Seats - INS-KINO</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-dark text-white" 
style="background:url('images/cinema-bg.jpg') no-repeat center center fixed; background-size:cover;">

<?php include 'partials/navbar.php'; ?>

<div class="container mt-5">
    <div class="card bg-dark text-white p-4 shadow-lg" 
         style="backdrop-filter: blur(5px); background:rgba(0,0,0,0.6);">

        <h2 class="text-center mb-4">🎫 Book Seats for 
            <span class="text-warning"><?php echo $movie; ?></span>
        </h2>

        <div id="seat-grid" 
             data-taken='<?php echo json_encode($takenSeats); ?>'
             class="d-flex flex-wrap justify-content-center mb-4"
             style="width:550px;">
        </div>

        <form action="payment.php" method="POST" class="text-center">
            <input type="hidden" name="movie" value="<?php echo $movie; ?>">
            <input type="hidden" name="seat" id="seatInput">

            <button class="btn btn-warning px-4 py-2">Proceed to Payment</button>
        </form>
    </div>
</div>

<script src="js/seats.js"></script>

</body>
</html>