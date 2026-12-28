
<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/config/database.php';

$stmt = $conn->prepare(
    "SELECT name, email, phone, blood_group,
    location, is_donor, availability, share_phone,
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

$bloodGroups = [
    'A+', 'A-', 'B+', 'B-',
    'AB+', 'AB-', 'O+', 'O-'
];

$error = "";
$success = "";

if (empty($_SESSION['profile_token'])) {
    $_SESSION['profile_token'] =
        bin2hex(random_bytes(32));
}

/* Update Profile Information */

$success = $_SESSION['profile_success'] ?? '';
unset($_SESSION['profile_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $blood_group = $_POST['blood_group'] ?? '';
    $location = trim($_POST['location'] ?? '');

    $last_donation_date =
        $_POST['last_donation_date'] ?? '';

    $is_donor = isset($_POST['is_donor']) ? 1 : 0;

    $availability = (
        $is_donor && isset($_POST['availability'])
    ) ? 1 : 0;
$share_phone = (
    (int)$is_donor === 1 &&
    ($_POST['share_phone'] ?? '') === '1'
) ? 1 : 0;
    $validDate = true;

    if ($last_donation_date !== '') {

        $date = DateTime::createFromFormat(
            '!Y-m-d',
            $last_donation_date
        );

        $validDate = $date &&
            $date->format('Y-m-d') === $last_donation_date &&
            $last_donation_date <= date('Y-m-d');
    }

    if (!hash_equals(
        $_SESSION['profile_token'],
        $_POST['csrf_token'] ?? ''
    )) {

        $error = "Invalid request. Please try again.";

    } elseif (
        $name === '' ||
        $phone === '' ||
        $location === ''
    ) {

        $error = "Please fill in all required fields.";

    } elseif (
        strlen($name) > 100 ||
        strlen($location) > 150
    ) {

        $error = "One or more fields are too long.";

    } elseif (!preg_match(
        '/^[0-9+() -]{7,20}$/',
        $phone
    )) {

        $error = "Please enter a valid phone number.";

    } elseif (!in_array(
        $blood_group,
        $bloodGroups,
        true
    )) {

        $error = "Please select a valid blood group.";

    } elseif (!$validDate) {

        $error = "Please enter a valid donation date.";

    } else {

        if ($last_donation_date === '') {
            $last_donation_date = null;
        }

        try {

            $stmt = $conn->prepare(
                "UPDATE users SET
                 name = ?,
                 phone = ?,
                 blood_group = ?,
                 location = ?,
                 last_donation_date = ?,
                 is_donor = ?,
                 availability = ?,
share_phone = ?
                 WHERE id = ?"
            );

            $stmt->execute([
                $name,
                $phone,
                $blood_group,
                $location,
                $last_donation_date,
                $is_donor,
                $availability,
                $share_phone,
                $_SESSION['user_id']
            ]);

            $_SESSION['user_name'] = $name;

            $_SESSION['profile_success'] =
                "Profile updated successfully!";

            header("Location: edit-profile.php");
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = "Profile update failed. Please try again.";

        }

    }

}

include __DIR__ . '/includes/header.php';

?>

<main>

    <section class="auth-section">

        <div class="auth-container">

            <h2>Edit Profile</h2>

            <p class="auth-subtitle">
                Update your personal and donor information.
            </p>

            <?php if ($error): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success-message">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="edit-profile.php">

                <input type="hidden" name="csrf_token"
                       value="<?php echo htmlspecialchars(
                           $_SESSION['profile_token']
                       ); ?>">

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name"
                           maxlength="100"
                           value="<?php echo htmlspecialchars($user['name']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email"
                           value="<?php echo htmlspecialchars($user['email']); ?>"
                           readonly>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone"
                           maxlength="20"
                           value="<?php echo htmlspecialchars($user['phone']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="blood_group">Blood Group</label>

                    <select id="blood_group" name="blood_group" required>

                        <?php foreach ($bloodGroups as $group): ?>

                            <option value="<?php echo htmlspecialchars($group); ?>"
                                <?php echo $user['blood_group'] === $group
                                    ? 'selected' : ''; ?>>

                                <?php echo htmlspecialchars($group); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location"
                           maxlength="150"
                           value="<?php echo htmlspecialchars($user['location']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="last_donation_date">
                        Last Donation Date
                    </label>

                    <input type="date"
                           id="last_donation_date"
                           name="last_donation_date"
                           max="<?php echo date('Y-m-d'); ?>"
                           value="<?php echo htmlspecialchars(
                               $user['last_donation_date'] ?? ''
                           ); ?>">
                </div>

                <div class="checkbox-group">
                    <input type="checkbox"
                           id="is_donor"
                           name="is_donor"
                           value="1"
                           <?php echo $user['is_donor']
                               ? 'checked' : ''; ?>>

                    <label for="is_donor">
                        I want to be a blood donor.
                    </label>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox"
                           id="availability"
                           name="availability"
                           value="1"
                           <?php echo $user['availability']
                               ? 'checked' : ''; ?>>

                    <label for="availability">
                        I am willing to be contacted for donation.
                    </label>
                </div>

<div class="checkbox-group">

    <input type="checkbox"
           id="share_phone"
           name="share_phone"
           value="1"
           <?php echo !empty($user['share_phone'])
               ? 'checked' : ''; ?>>

    <label for="share_phone">
        Allow registered users to view my phone number.
    </label>

</div>

<p class="auth-subtitle">
    Your phone number will remain private unless
    you enable this option.
</p>

                <p class="auth-subtitle">
                    Donation eligibility must be confirmed
                    by a qualified healthcare provider.
                </p>

                <button type="submit" class="auth-btn">
                    Save Changes
                </button>

            </form>

            <p class="auth-link">
                <a href="profile.php">Back to My Profile</a>
            </p>

        </div>

    </section>

</main>

<?php
include __DIR__ . '/includes/footer.php';
?>
