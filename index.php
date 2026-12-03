<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INS-KINO</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-dark text-white">

<?php include 'partials/navbar.php'; ?>


<!-- HERO SECTION -->
<div class="hero">
    <div class="hero-content text-center">
        <h1 class="display-3 text-warning fw-bold">INS-KINO</h1>
        <p class="lead">Experience cinema like never before.</p>
        <a href="#movies" class="btn btn-warning btn-lg mt-3">Browse Movies</a>
    </div>
</div>

<!-- MOVIES START HERE -->
<div class="container mt-5" id="movies">
    <div class="row mt-5">

    <?php
    // Movies array
    $movies = [
    [
        'title' => 'Avengers: Endgame',
        'genre' => 'Action',
        'duration' => 181,
        'poster' => 'endgame.jpg',
        'times' => ['3:00 PM', '6:30 PM', '9:45 PM']
    ],

    [
        'title' => 'Interstellar',
        'genre' => 'Sci-Fi',
        'duration' => 169,
        'poster' => 'interstellar.jpg',
        'times' => ['2:30 PM', '5:00 PM', '8:45 PM']
    ],

    [
        'title' => 'Joker',
        'genre' => 'Drama',
        'duration' => 122,
        'poster' => 'joker.jpg',
        'times' => ['4:15 PM', '7:30 PM']
    ]
];

    foreach ($movies as $m) {
        echo '
<div class="col-md-4 mb-4">
    <div class="card movie-card text-white">
        <img src="images/'.$m['poster'].'" class="card-img-top">
        <div class="card-body">
            <h5 class="card-title">'.$m['title'].'</h5>
            <p>'.$m['genre'].' | '.$m['duration'].' mins</p>

            <a href="movie.php?title='.$m['title'].'" class="btn btn-warning w-100 mt-2">View Details</a>

            <a href="reviews.php?movie='.$m['title'].'" 
               class="btn btn-outline-light mt-2 w-100">Reviews</a>
        </div>
    </div>
</div>';
    }
    ?>

    </div>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>