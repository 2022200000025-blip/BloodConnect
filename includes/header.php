<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BloodConnect</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="header">
    <nav class="navbar">

        <a href="index.php" class="logo">
            BloodConnect
        </a>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
          <li><a href="find-donors.php">Find Donors</a></li>
          <li>
    <a href="blood-requests.php">Blood Requests</a>
</li>
            <li><a href="blood-requests.php">Blood Requests</a></li>
           
<?php if (isset($_SESSION['user_id'])): ?>
<li>
    <a href="dashboard.php">Dashboard</a>
</li>

    <li>
    <a href="profile.php">My Profile</a>
</li>

<?php else: ?>

    <li>
        <a href="login.php">Login</a>
    </li>

    <li>
        <a href="register.php">Register</a>
    </li>

<?php endif; ?>

        </ul>

        <a href="request-blood.php" class="btn-primary">
            Request Blood
        </a>

    </nav>
</header>
