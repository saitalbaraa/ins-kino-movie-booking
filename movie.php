<?php
session_start();
require "config/db.php";

$movie = $_GET["title"];

// Dummy descriptions 
$descriptions = [
    "Avengers: Endgame" => "The Avengers assemble once more to undo Thanos’ destruction.",
    "Interstellar" => "A team travels through a wormhole in search of a new home for humanity.",
    "Joker" => "A failed comedian spirals into madness, becoming the infamous Joker."
];

// Fetch average rating
$avg = $conn->prepare("SELECT AVG(rating) AS avgRate FROM reviews WHERE movie=?");
$avg->bind_param("s", $movie);
$avg->execute();
$avgRes = $avg->get_result()->fetch_assoc();
$avgRate = round($avgRes["avgRate"],1) ?: "No reviews yet";

// Poster map
$posters = [
    "Avengers: Endgame" => "endgame.jpg",
    "Interstellar" => "interstellar.jpg",
    "Joker" => "joker.jpg"
];

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $movie; ?> - INS-KINO</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-dark text-white">

<?php include 'partials/navbar.php'; ?>

<div class="container mt-5">
    <div class="row">

        <!-- Poster -->
        <div class="col-md-4">
            <img src="images/<?php echo $posters[$movie]; ?>" class="img-fluid rounded shadow">
        </div>

        <!-- Details -->
        <div class="col-md-8">
            <h1 class="text-warning"><?php echo $movie; ?></h1>
            <h4>⭐ Rating: <?php echo $avgRate; ?></h4>
            <p class="mt-3"><?php echo $descriptions[$movie]; ?></p>

<!-- ⭐⭐ ADD SHOWTIMES HERE ⭐⭐ -->

<h5 class="mt-4">Showtimes</h5>

<?php
$showtimes = [
    "Avengers: Endgame" => ['3:00 PM','6:30 PM','9:45 PM'],
    "Interstellar" => ['2:30 PM','5:00 PM','8:45 PM'],
    "Joker" => ['4:15 PM','7:30 PM']
];

foreach($showtimes[$movie] as $time){
    echo '<span class="badge bg-warning text-dark me-2">'.$time.'</span>';
}
?>

<!-- ⭐⭐ END OF SHOWTIMES ⭐⭐ -->

            <a href="booking.php?movie=<?php echo urlencode($movie); ?>" class="btn btn-warning btn-lg mt-3">
                🎟 Book Tickets
            </a>

            <a href="reviews.php?movie=<?php echo urlencode($movie); ?>" class="btn btn-outline-light btn-lg mt-3">
                ⭐ See Reviews
            </a>
        </div>

    </div>
</div>

</body>
</html>