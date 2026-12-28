
<?php

session_start();

require_once __DIR__ . '/config/database.php';

header('Cache-Control: no-store, private');

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$donor_id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

$donor = false;

if ($donor_id && $donor_id > 0) {

    $stmt = $conn->prepare(
        "SELECT name, blood_group, location, phone
         FROM users
         WHERE id = ?
         AND is_donor = 1
         AND availability = 1
         AND share_phone = 1
         AND phone IS NOT NULL
         AND TRIM(phone) <> ''"
    );

    $stmt->execute([$donor_id]);

    $donor = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$donor) {
    http_response_code(404);
}

include __DIR__ . '/includes/header.php';

?>

<main class="contact-donor-section">

    <div class="contact-donor-card">

        <?php if ($donor): ?>

            <div class="donor-blood-badge">

                <?php echo htmlspecialchars(
                    $donor['blood_group'] ?? ''
                ); ?>

            </div>

            <h2>
                <?php echo htmlspecialchars(
                    $donor['name']
                ); ?>
            </h2>

            <p>
                Location:
                <?php echo htmlspecialchars(
                    $donor['location'] ?? ''
                ); ?>
            </p>

            <div class="donor-contact-info">

                <h3>Contact Information</h3>

                <p>
                    Phone:
                    <?php echo htmlspecialchars(
                        $donor['phone']
                    ); ?>
                </p>

                <?php
                $phone = preg_replace(
                    '/[^0-9+]/',
                    '',
                    $donor['phone']
                );
                ?>

                <a href="tel:<?php echo htmlspecialchars($phone); ?>"
                   class="btn-primary">
                    Call Donor
                </a>

            </div>

            <p class="contact-notice">
                Please respect the donor's privacy.
                Contact them only for genuine
                blood donation requests.
                Donation eligibility must be confirmed
                by a qualified healthcare provider.
            </p>

        <?php else: ?>

            <h2>Contact Unavailable</h2>

            <p>
                This donor is currently unavailable
                or has not permitted phone sharing.
            </p>

        <?php endif; ?>

        <a href="find-donors.php"
           class="contact-back-link">
            Back to Find Donors
        </a>

    </div>

</main>

<?php

include __DIR__ . '/includes/footer.php';

?>
