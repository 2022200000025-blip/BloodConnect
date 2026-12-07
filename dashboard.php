
<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
if (empty($_SESSION['logout_token'])) {
    $_SESSION['logout_token'] =
        bin2hex(random_bytes(32));
}
include __DIR__ . '/includes/header.php';

?>

<main>

    <section class="welcome-section">

        <h1>
            Welcome,
            <?php echo htmlspecialchars(
                $_SESSION['user_name']
            ); ?>!
        </h1>

        <p>You have successfully logged in.</p>

        <p>Welcome to your BloodConnect dashboard.</p>
       
        <div class="dashboard-actions">

    <a href="profile.php" class="btn-primary">
        View My Profile
    </a>

    <a href="edit-profile.php" class="btn-primary">
        Edit Profile
    </a>

</div>

<form method="POST" action="logout.php"
      style="margin-top: 20px;">

    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars(
               $_SESSION['logout_token']
           ); ?>">

    <button type="submit" class="auth-btn"
            style="width: auto;">
        Logout
    </button>

</form>

    </section>

</main>

<?php
include __DIR__ . '/includes/footer.php';
?>
