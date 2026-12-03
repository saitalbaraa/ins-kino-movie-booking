<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - INS-KINO</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-dark text-white" 
style="background: url('images/cinema-bg.jpg') no-repeat center center fixed; background-size: cover;">

<div class="d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="card p-4 shadow-lg" 
        style="width:400px; backdrop-filter: blur(6px); background: rgba(0,0,0,0.65);">

        <h2 class="text-center mb-3 text-warning">Login to INS-KINO</h2>

        <form action="validate_login.php" method="POST">
            <label>Email</label>
            <input type="email" class="form-control mb-3" name="email" required>

            <label>Password</label>
            <input type="password" class="form-control mb-3" name="password" required>

            <button class="btn btn-warning w-100 mb-3">Login</button>

            <p class="text-center">
                No account? <a href="register.php" class="text-info">Register here</a>
            </p>
        </form>

    </div>
</div>
</body>
</html>