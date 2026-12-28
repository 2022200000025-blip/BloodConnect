
<?php
session_start();

require_once __DIR__ . '/config/database.php';

$bloodGroups = [
    'A+', 'A-', 'B+', 'B-',
    'AB+', 'AB-', 'O+', 'O-'
];

$blood_group = $_GET['blood_group'] ?? '';
$location = trim($_GET['location'] ?? '');

$isLoggedIn = !empty($_SESSION['user_id']);

$sql = "SELECT id, blood_group, units,
        hospital, location, required_date,
        status, created_at";

if ($isLoggedIn) {
    $sql .= ", contact_phone";
}

$sql .= " FROM blood_requests
          WHERE status = 'pending'
          AND required_date >= CURDATE()";

$params = [];

if (in_array($blood_group, $bloodGroups, true)) {
    $sql .= " AND blood_group = ?";
    $params[] = $blood_group;
}

if ($location !== '') {
    $sql .= " AND location LIKE ?";
    $params[] = '%' . $location . '%';
}

$sql .= " ORDER BY required_date ASC, created_at DESC";

$requests = [];
$error = '';

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'Unable to load blood requests.';
}

include __DIR__ . '/includes/header.php';
?>

<main class="active-requests-section">

    <div class="active-requests-heading">

        <h1>Active Blood Requests</h1>

        <p>
            Find people who need blood
            and help save lives.
        </p>

        <a href="request-blood.php"
           class="btn-primary">
            Create Blood Request
        </a>

    </div>

    <form method="GET"
          action="blood-requests.php"
          class="request-filter-form">

        <div class="request-form-group">

            <label for="blood_group">
                Blood Group
            </label>

            <select name="blood_group"
                    id="blood_group">

                <option value="">
                    All Blood Groups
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

            <label for="location">
                Location
            </label>

            <input type="text"
                   name="location"
                   id="location"
                   placeholder="Enter location"
                   value="<?= htmlspecialchars($location) ?>">

        </div>

        <button type="submit" class="btn-primary">
            Search Requests
        </button>

        <a href="blood-requests.php"
           class="btn-outline">
            Reset
        </a>

    </form>

    <div class="active-requests-container">

        <?php if ($error !== ''): ?>

            <p class="request-error">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php elseif (empty($requests)): ?>

            <div class="request-empty">

                <h3>No active blood requests found.</h3>

                <p>Try changing your search filters.</p>

            </div>

        <?php else: ?>

            <p class="request-result-count">
                <?= count($requests) ?> blood request(s) found
            </p>

            <div class="active-requests-grid">

                <?php foreach ($requests as $request): ?>

                    <article class="active-request-card">

                        <div class="request-card-top">

                            <div class="request-blood-badge">
                                <?= htmlspecialchars(
                                    $request['blood_group']
                                ) ?>
                            </div>

                            <span class="request-pending">
                                Pending
                            </span>

                        </div>

                        <h3>Blood Required</h3>

                        <p>
                            <strong>Required Units:</strong>
                            <?= (int)$request['units'] ?>
                        </p>

                        <p>
                            <strong>Hospital:</strong>
                            <?= htmlspecialchars(
                                $request['hospital']
                            ) ?>
                        </p>

                        <p>
                            <strong>Location:</strong>
                            <?= htmlspecialchars(
                                $request['location']
                            ) ?>
                        </p>

                        <p>
                            <strong>Required Date:</strong>
                            <?= date(
                                'd M Y',
                                strtotime($request['required_date'])
                            ) ?>
                        </p>

                        <div class="request-card-contact">

                            <?php if ($isLoggedIn): ?>

                                <p>
                                    <strong>Contact:</strong>
                                    <?= htmlspecialchars(
                                        $request['contact_phone']
                                    ) ?>
                                </p>

                                <?php if (preg_match(
                                    '/^\+?[0-9]{10,15}$/',
                                    $request['contact_phone']
                                )): ?>

                                    <a class="btn-primary"
                                       href="tel:<?= htmlspecialchars(
                                           $request['contact_phone']
                                       ) ?>">
                                        Call Requester
                                    </a>

                                <?php endif; ?>

                            <?php else: ?>

                                <a href="login.php"
                                   class="btn-primary">
                                    Login to Contact
                                </a>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

    <p class="request-medical-note">
        Donation eligibility must be confirmed
        by a qualified healthcare provider.
    </p>

</main>

<?php
include __DIR__ . '/includes/footer.php';
?>

