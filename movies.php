<?php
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
foreach($movies as $m){
echo '<div class="col-md-4 mb-3"><div class="card bg-secondary text-white">
<a href="movie.php?title='.$m['title'].'">
    <img src="images/'.$m['poster'].'" class="card-img-top">
</a>
<div class="card-body">
<h5>'.$m['title'].'</h5>
<p>'.$m['genre'].' | '.$m['duration'].' mins</p>
<a href="booking.php?movie='.$m['title'].'" class="btn btn-warning">Book Now</a>
</div></div></div>';
}
?>