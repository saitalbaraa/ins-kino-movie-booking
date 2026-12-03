<?php
session_start();
require "config/db.php";

$movie = $_GET["movie"];

// Fetch all reviews
$query = $conn->prepare("SELECT * FROM reviews WHERE movie = ?");
$query->bind_param("s", $movie);
$query->execute();
$reviews = $query->get_result();

// Calculate average rating
$avgQuery = $conn->prepare("SELECT AVG(rating) AS avgRating FROM reviews WHERE movie = ?");
$avgQuery->bind_param("s", $movie);
$avgQuery->execute();
$avgResult = $avgQuery->get_result()->fetch_assoc();
$avgRating = round($avgResult["avgRating"], 1);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reviews - <?php echo $movie; ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">
<style>
.star { font-size: 22px; color: gold; }
.review-box { background: rgba(0,0,0,0.6); padding:20px; border-radius:10px; }
</style>
</head>

<body class="bg-dark text-white" 
style="background:url('images/cinema-bg.jpg') no-repeat center center fixed; background-size:cover;">

<?php include 'partials/navbar.php'; ?>

<div class="container mt-4">

    <h2 class="text-warning text-center mb-3"><?php echo $movie; ?> — Reviews</h2>

    <h4 class="text-center">⭐ Average Rating: 
        <span class="text-warning"><?php echo $avgRating ? $avgRating : "No reviews yet"; ?></span>
    </h4>

    <!-- Review List -->
    <div class="mt-4">
        <?php while($r = $reviews->fetch_assoc()): ?>
            <div class="review-box mb-3">
                <h5><?php echo $r["username"]; ?></h5>
                <p>
                    <?php for($i=1;$i<=5;$i++): ?>
                        <span class="star"><?php echo $i <= $r["rating"] ? "★" : "☆"; ?></span>
                    <?php endfor; ?>
                </p>
                <p><?php echo $r["comment"]; ?></p>
                <small>Posted on <?php echo $r["created_at"]; ?></small>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Add Review Form -->
    <?php if(isset($_SESSION["user_id"])): ?>
    <div class="card bg-dark text-white p-4 shadow mt-5" 
         style="backdrop-filter: blur(4px); background:rgba(0,0,0,0.6);">
        <h4>Add Your Review</h4>

        <form action="submit_review.php" method="POST">
            <input type="hidden" name="movie" value="<?php echo $movie; ?>">
            <input type="hidden" name="username" value="<?php echo $_SESSION["user_name"]; ?>">

            <label>Rating</label>
            <select name="rating" class="form-control mb-3" required>
                <option value="">Select rating</option>
                <option value="5">⭐ ⭐ ⭐ ⭐ ⭐</option>
                <option value="4">⭐ ⭐ ⭐ ⭐</option>
                <option value="3">⭐ ⭐ ⭐</option>
                <option value="2">⭐ ⭐</option>
                <option value="1">⭐</option>
            </select>

            <label>Comment</label>
            <textarea name="comment" class="form-control mb-3" required></textarea>

            <button class="btn btn-warning w-100">Submit Review</button>
        </form>
    </div>
    <?php else: ?>
    <p class="text-center mt-4">You must <a href="login.php" class="text-info">login</a> to write a review.</p>
    <?php endif; ?>

</div>

</body>
</html>