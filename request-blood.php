
<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/config/database.php';

$bloodGroups = [
    'A+', 'A-', 'B+', 'B-',
    'AB+', 'AB-', 'O+', 'O-'
];

$errors = [];

$patient_name = '';
$blood_group = '';
$units = '';
$hospital_name = '';
$location = '';
$contact_phone = '';
$required_date = '';

if (empty($_SESSION['request_csrf'])) {
    $_SESSION['request_csrf'] =
        bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $patient_name = trim($_POST['patient_name'] ?? '');
    $blood_group = $_POST['blood_group'] ?? '';
    $units = trim($_POST['units'] ?? '');
    $hospital_name = trim($_POST['hospital_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $required_date = $_POST['required_date'] ?? '';

    if (!hash_equals(
        $_SESSION['request_csrf'],
        $_POST['csrf_token'] ?? ''
    )) {
        $errors[] = 'Invalid form submission.';
    }

    if ($patient_name === '' ||
        strlen($patient_name) > 100) {
        $errors[] = 'Enter a valid patient name.';
    }

    if (!in_array($blood_group, $bloodGroups, true)) {
        $errors[] = 'Select a valid blood group.';
    }

    if (!filter_var($units, FILTER_VALIDATE_INT) ||
        (int)$units < 1 || (int)$units > 20) {
        $errors[] = 'Enter between 1 and 20 units.';
    }

    if ($hospital_name === '' ||
        strlen($hospital_name) > 150) {
        $errors[] = 'Enter a valid hospital name.';
    }

    if ($location === '' || strlen($location) > 150) {
        $errors[] = 'Enter a valid location.';
    }

    if (!preg_match('/^\+?[0-9]{10,15}$/', $contact_phone)) {
        $errors[] = 'Enter a valid contact number.';
    }

    $date = DateTime::createFromFormat(
        '!Y-m-d',
        $required_date
    );

    if (!$date ||
        $date->format('Y-m-d') !== $required_date ||
        $required_date < date('Y-m-d')) {

        $errors[] = 'Select a valid required date.';
    }

    if (($_POST['consent'] ?? '') !== '1') {
        $errors[] = 'Contact sharing consent is required.';
    }

    if (empty($errors)) {

        try {

            $stmt = $conn->prepare(
    "INSERT INTO blood_requests
    (
        user_id,
        patient_name,
        blood_group,
        units,
        hospital,
        location,
        contact_phone,
        required_date
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

            $stmt->execute([
    $_SESSION['user_id'],
    $patient_name,
    $blood_group,
    (int)$units,
    $hospital_name,
    $location,
    $contact_phone,
    $required_date
]);
            unset($_SESSION['request_csrf']);

            $_SESSION['request_success'] =
                'Blood request submitted successfully.';

            header('Location: request-blood.php');
            exit;

                } catch (PDOException $e) {

            error_log($e->getMessage());

$errors[] = 'Unable to submit request. Please try again.';        }
    }
}

$success = $_SESSION['request_success'] ?? '';
unset($_SESSION['request_success']);

include __DIR__ . '/includes/header.php';
?>

<main class="blood-request-section">

    <div class="blood-request-card">

        <h2>Request Blood</h2>

        <p class="request-subtitle">
            Submit a blood request to connect
            with potential blood donors.
        </p>

        <?php if ($success): ?>

            <div class="request-success">
                <?= htmlspecialchars($success) ?>
            </div>

        <?php endif; ?>

        <?php foreach ($errors as $error): ?>

            <div class="request-error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endforeach; ?>

        <form method="POST" action="request-blood.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars(
                       $_SESSION['request_csrf']
                   ) ?>">

            <div class="request-form-group">

                <label for="patient_name">
                    Patient Name
                </label>

                <input type="text"
                       id="patient_name"
                       name="patient_name"
                       maxlength="100"
                       placeholder="Enter patient name"
                       value="<?= htmlspecialchars($patient_name) ?>"
                       required>

            </div>

            <div class="request-form-row">

                <div class="request-form-group">

                    <label for="blood_group">
                        Blood Group
                    </label>

                    <select id="blood_group"
                            name="blood_group"
                            required>

                        <option value="">
                            Select Blood Group
                        </option>

                        <?php foreach ($bloodGroups as $group): ?>

                            <option
                                value="<?= htmlspecialchars($group) ?>"
                                <?= $blood_group === $group
                                    ? 'selected' : '' ?>>

                                <?= htmlspecialchars($group) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="request-form-group">

                    <label for="units">
                        Required Units
                    </label>

                    <input type="number"
                           id="units"
                           name="units"
                           min="1"
                           max="20"
                           value="<?= htmlspecialchars($units) ?>"
                           required>

                </div>

            </div>

            <div class="request-form-group">

                <label for="hospital_name">
                    Hospital Name
                </label>

                <input type="text"
                       id="hospital_name"
                       name="hospital_name"
                       maxlength="150"
                       placeholder="Enter hospital name"
                       value="<?= htmlspecialchars($hospital_name) ?>"
                       required>

            </div>

            <div class="request-form-group">

                <label for="location">
                    Location
                </label>

                <input type="text"
                       id="location"
                       name="location"
                       maxlength="150"
                       placeholder="Enter hospital location"
                       value="<?= htmlspecialchars($location) ?>"
                       required>

            </div>

            <div class="request-form-group">

                <label for="contact_phone">
                    Contact Number
                </label>

                <input type="tel"
                       id="contact_phone"
                       name="contact_phone"
                       maxlength="16"
                       placeholder="Enter contact number"
                       value="<?= htmlspecialchars($contact_phone) ?>"
                       required>

            </div>

            <div class="request-form-group">

                <label for="required_date">
                    Required Date
                </label>

                <input type="date"
                       id="required_date"
                       name="required_date"
                       min="<?= date('Y-m-d') ?>"
                       value="<?= htmlspecialchars($required_date) ?>"
                       required>

            </div>

            <div class="checkbox-group">

                <input type="checkbox"
                       id="consent"
                       name="consent"
                       value="1"
                       required>

                <label for="consent">
                    I have permission to submit this
                    information and share the contact
                    number with registered users.
                </label>

            </div>

            <p class="request-subtitle">
                BloodConnect does not guarantee blood
                availability. For emergencies, contact
                your hospital or emergency services.
            </p>

            <button type="submit"
                    class="btn-primary request-submit">

                Submit Blood Request

            </button>

        </form>

    </div>

</main>

<?php
include __DIR__ . '/includes/footer.php';
?>

