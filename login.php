
<?php

session_start();

require_once __DIR__ . '/config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if (empty($_SESSION['login_token'])) {
    $_SESSION['login_token'] =
        bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!hash_equals(
        $_SESSION['login_token'],
        $_POST['csrf_token'] ?? ''
    )) {

        $error = "Invalid request. Please try again.";

    } elseif ($email === '' || $password === '') {

        $error = "Please fill in all fields.";

    } elseif (!filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    )) {

        $error = "Please enter a valid email.";

    } else {

        try {

            $stmt = $conn->prepare(
                "SELECT id, name, email, password
                 FROM users WHERE email = ?"
            );

            $stmt->execute([$email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify(
                $password,
                $user['password']
            )) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];

                unset($_SESSION['login_token']);

                header("Location: dashboard.php");
                exit;

            } else {

                $error = "Invalid email or password.";

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = "Login failed. Please try again.";

        }

    }

}

include __DIR__ . '/includes/header.php';

?>

<main>

    <section class="auth-section">

        <div class="auth-container">

            <h2>Welcome Back</h2>

            <p class="auth-subtitle">
                Login to your BloodConnect account.
            </p>


<?php if (!empty($error)): ?>

    <div class="error-message">
        <?php echo htmlspecialchars($error); ?>
    </div>

<?php endif; ?>

<form method="POST" action="login.php">

    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars(
               $_SESSION['login_token']
           ); ?>">

                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Enter your email"
                           autocomplete="email"
                           required>

                </div>

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Enter your password"
                           autocomplete="current-password"
                           required>

                </div>

                <button type="submit" class="auth-btn">
                    Login
                </button>

            </form>

            <p class="auth-link">
                Don't have an account?
                <a href="register.php">Register Now</a>
            </p>

        </div>

    </section>

</main>

<?php
include __DIR__ . '/includes/footer.php';
?>

