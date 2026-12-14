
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

<!-- Blood Group Section -->

<section class="blood-groups">

    <div class="section-heading">

        <h2>Find Your Blood Group</h2>

        <p>
            Search for blood donors by blood group.
        </p>

    </div>

    <div class="blood-group-container">

        <?php
        $bloodGroups = [
            'A+', 'A-', 'B+', 'B-',
            'AB+', 'AB-', 'O+', 'O-'
        ];

        foreach ($bloodGroups as $group) {
        ?>

            <a class="blood-card"
               href="find-donors.php?blood_group=<?php echo urlencode($group); ?>">

                <span>🩸</span>

                <h3><?php echo htmlspecialchars($group); ?></h3>

                <p>Find Donors</p>

            </a>

        <?php } ?>

    </div>

</section>

<!-- Call to Action Section -->

<section class="cta-section">

    <h2>Become Someone's Hero Today</h2>

    <p>
        Your decision to donate blood can make
        a meaningful difference in someone's life.
        Join the BloodConnect community.
    </p>

    <a href="register.php" class="btn-white">
        Register Now
    </a>

</section>

</main>

<?php
include __DIR__ . '/includes/footer.php';
?>
