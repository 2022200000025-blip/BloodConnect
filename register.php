
<?php
include __DIR__ . '/includes/header.php';
?>

<main>

    <section class="auth-section">

        <div class="auth-container">

            <h2>Create Your Account</h2>

            <p class="auth-subtitle">
                Join our life-saving community.
            </p>

            <form method="POST" action="register.php">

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
