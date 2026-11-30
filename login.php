
<?php
include __DIR__ . '/includes/header.php';
?>

<main>

    <section class="auth-section">

        <div class="auth-container">

            <h2>Welcome Back</h2>

            <p class="auth-subtitle">
                Login to your BloodConnect account.
            </p>

            <form method="POST" action="login.php">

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

