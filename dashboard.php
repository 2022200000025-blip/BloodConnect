
<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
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

    </section>

</main>

<?php
include __DIR__ . '/includes/footer.php';
?>
