

<?php

session_start();

require_once __DIR__ . '/config/database.php';

$error = "";
$success = $_SESSION['registration_success'] ?? "";
unset($_SESSION['registration_success']);

if (empty($_SESSION['register_token'])) {
    $_SESSION['register_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $blood_group = $_POST['blood_group'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $is_donor = isset($_POST['is_donor']) ? 1 : 0;

    $bloodGroups = [
        'A+', 'A-', 'B+', 'B-',
        'AB+', 'AB-', 'O+', 'O-'
    ];

    if (!hash_equals(
        $_SESSION['register_token'],
        $_POST['csrf_token'] ?? ''
    )) {

        $error = "Invalid request. Please try again.";

    } elseif (
        $name === '' || $email === '' ||
        $phone === '' || $location === '' ||
        $blood_group === '' || $password === ''
    ) {

        $error = "Please fill in all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (
        strlen($name) > 100 ||
        strlen($email) > 150 ||
        strlen($location) > 150
    ) {

        $error = "One or more fields are too long.";

    } elseif (!preg_match('/^[0-9+() -]{7,20}$/', $phone)) {

        $error = "Please enter a valid phone number.";

    } elseif (!in_array($blood_group, $bloodGroups, true)) {

        $error = "Please select a valid blood group.";

    } elseif (strlen($password) < 8 || strlen($password) > 72) {

        $error = "Password must be between 8 and 72 bytes.";

    } elseif ($password !== $confirm_password) {

        $error = "Passwords do not match.";

    } else {

        try {

            $stmt = $conn->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $stmt->execute([$email]);

            if ($stmt->fetch()) {

                $error = "This email is already registered.";

            } else {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $conn->prepare(
                    "INSERT INTO users
                    (name, email, password, phone,
                    blood_group, location, is_donor,
                    availability)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $name,
                    $email,
                    $hashedPassword,
                    $phone,
                    $blood_group,
                    $location,
                    $is_donor,
                    0
                ]);

                $_SESSION['registration_success'] =
                    "Registration successful! You can now log in.";

                unset($_SESSION['register_token']);

                header("Location: register.php");
                exit;

            }

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $error = "This email is already registered.";
            } else {
                error_log($e->getMessage());
                $error = "Registration failed. Please try again.";
            }

        }

    }

}

include __DIR__ . '/includes/header.php';

?>


<main>

    <section class="auth-section">

        <div class="auth-container">

            <h2>Create Your Account</h2>

            <p class="auth-subtitle">
                Join our life-saving community.
            </p>

<?php if (!empty($error)): ?>

    <div class="error-message">
        <?php echo htmlspecialchars($error); ?>
    </div>

<?php endif; ?>

<?php if (!empty($success)): ?>

    <div class="success-message">
        <?php echo htmlspecialchars($success); ?>
    </div>

<?php endif; ?>

            <form method="POST" action="register.php">
<input type="hidden" name="csrf_token"
       value="<?php echo htmlspecialchars(
           $_SESSION['register_token']
       ); ?>">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name"
                           name="name"
                           maxlength="100"
                           placeholder="Enter your full name"
                           required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email"
                           name="email"
                           maxlength="150"
                           placeholder="Enter your email"
                           required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone"
                           name="phone"
                           maxlength="20"
                           placeholder="Enter your phone number"
                           required>
                </div>

                <div class="form-group">
                    <label for="blood_group">Blood Group</label>

                    <select id="blood_group"
                            name="blood_group" required>

                        <option value="">Select Blood Group</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>

                    </select>
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location"
                           name="location"
                           maxlength="150"
                           placeholder="Enter your location"
                           required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password"
                           name="password"
                           minlength="8"
                           autocomplete="new-password"
                           placeholder="Create a password"
                           required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">
                        Confirm Password
                    </label>

                    <input type="password"
                           id="confirm_password"
                           name="confirm_password"
                           autocomplete="new-password"
                           placeholder="Confirm your password"
                           required>
                </div>

                <div class="checkbox-group">

                    <input type="checkbox"
                           name="is_donor"
                           id="is_donor"
                           value="1">

                    <label for="is_donor">
                        I want to become a blood donor.
                    </label>

                </div>

                <button type="submit" class="auth-btn">
                    Create Account
                </button>

            </form>

            <p class="auth-link">
                Already have an account?
                <a href="login.php">Login</a>
            </p>

        </div>

    </section>

</main>

<?php
include __DIR__ . '/includes/footer.php';
?>
