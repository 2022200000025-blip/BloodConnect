
<?php
require_once __DIR__ . '/config/database.php';
include __DIR__ . '/includes/header.php';
?>

<main>

    <!-- Hero Section -->

    <section class="hero">

        <div class="hero-container">

            <div class="hero-content">

                <span class="hero-label">
                    Donate Blood. Save Lives.
                </span>

                <h1>
                    Your Blood Can Save
                    Someone's Life.
                </h1>

                <p>
                    BloodConnect connects voluntary
                    blood donors with people who
                    need blood. Join our community
                    and make a difference.
                </p>

                <div class="hero-buttons">

                    <a href="register.php"
                       class="btn-primary">
                        Become a Donor
                    </a>

                    <a href="find-donors.php"
                       class="btn-outline">
                        Find Donors
                    </a>

                </div>

            </div>

            <div class="hero-visual">

                <div class="blood-icon">
                    🩸
                </div>

            </div>

        </div>

    </section>

</main>

<?php
include __DIR__ . '/includes/footer.php';
?>
