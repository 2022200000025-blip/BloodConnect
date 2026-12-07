
<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/config/database.php';

$stmt = $conn->prepare(
    "SELECT id, name, email, phone, blood_group,
     location, is_donor, availability,
     last_donation_date
     FROM users WHERE id = ?"
);

$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

include __DIR__ . '/includes/header.php';

?>

<main>

    <section class="profile-section">

        <div class="profile-container">

            <div class="profile-header">

                <div class="profile-avatar">👤</div>

                <h2>
                    <?php echo htmlspecialchars($user['name']); ?>
                </h2>

                <p>BloodConnect Member</p>

                <div class="profile-blood-group">
                    <?php echo htmlspecialchars($user['blood_group']); ?>
                </div>

                <?php if ($user['is_donor'] && $user['availability']): ?>

                    <span class="status-available">
                        Available for donation
                    </span>

                <?php else: ?>

                    <span class="status-unavailable">
                        Not available for donation
                    </span>

                <?php endif; ?>

            </div>

            <div class="profile-details">

                <h2>Personal Information</h2>

                <div class="profile-grid">

                    <div class="profile-item">
                        <label>Full Name</label>
                        <p><?php echo htmlspecialchars($user['name']); ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Email Address</label>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Phone Number</label>
                        <p><?php echo htmlspecialchars($user['phone']); ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Location</label>
                        <p><?php echo htmlspecialchars($user['location']); ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Blood Group</label>
                        <p><?php echo htmlspecialchars($user['blood_group']); ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Last Donation Date</label>
                        <p>
                            <?php echo htmlspecialchars(
                                $user['last_donation_date'] ?? 'Not recorded'
                            ); ?>
                        </p>
                    </div>

                    <div class="profile-item">
                        <label>Donor Status</label>
                        <p>
                            <?php echo $user['is_donor']
                                ? 'Registered Donor'
                                : 'General Member'; ?>
                        </p>
                    </div>

                </div>

                <a href="edit-profile.php" class="btn-primary">
                    Edit Profile
                </a>

            </div>

        </div>

    </section>

</main>

<?php
include __DIR__ . '/includes/footer.php';
?>
