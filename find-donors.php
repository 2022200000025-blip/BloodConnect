
<?php

session_start();

require_once __DIR__ . '/config/database.php';

$bloodGroups = [
    'A+', 'A-', 'B+', 'B-',
    'AB+', 'AB-', 'O+', 'O-'
];

$blood_group = $_GET['blood_group'] ?? '';
$location = trim($_GET['location'] ?? '');

if (!in_array($blood_group, $bloodGroups, true)) {
    $blood_group = '';
}
$sql = "SELECT id, name, blood_group, location,
        availability, share_phone,
        CASE
            WHEN phone IS NOT NULL
            AND TRIM(phone) <> ''
            THEN 1 ELSE 0
        END AS has_phone

        FROM users
        WHERE is_donor = 1
        AND availability = 1";

$params = [];

if ($blood_group !== '') {

    $sql .= " AND blood_group = ?";
    $params[] = $blood_group;

}

if ($location !== '') {

    $sql .= " AND location LIKE ?";
    $params[] = "%" . $location . "%";

}

$sql .= " ORDER BY name ASC LIMIT 100";

$stmt = $conn->prepare($sql);

$stmt->execute($params);

$donors = $stmt->fetchAll(PDO::FETCH_ASSOC);


include __DIR__ . '/includes/header.php';


?>

<main>

    <section class="donor-hero">

        <div class="donor-hero-content">

            <h1>Find Blood Donors</h1>

            <p>
                Search for registered blood donors
                by blood group and location.
            </p>

        </div>

    </section>

    <section class="donor-search-section">

        <div class="donor-search-container">

            <h2>Search Blood Donors</h2>

            <form method="GET" action="find-donors.php"
                  class="donor-search-form">

                <div class="donor-form-group">

                    <label for="blood_group">
                        Blood Group
                    </label>

                    
<select name="blood_group" id="blood_group">

    <option value="">All Blood Groups</option>

    <?php foreach ($bloodGroups as $group): ?>

        <option value="<?php echo htmlspecialchars($group); ?>"
            <?php echo $blood_group === $group
                ? 'selected' : ''; ?>>

            <?php echo htmlspecialchars($group); ?>

        </option>

    <?php endforeach; ?>

</select>


                </div>

                <div class="donor-form-group">

                    <label for="location">Location</label>
<input type="text"
       name="location"
       id="location"
       placeholder="Enter city or area"
       maxlength="150"
       value="<?php echo htmlspecialchars($location); ?>">
                </div>

                <button type="submit" class="btn-primary">
                    Search Donors
                </button>

            </form>

        </div>

    </section>


<section class="donor-results-section">

    <h2>Search Results</h2>

    <p class="donor-result-count">

        <?php echo count($donors); ?> donor(s) displayed

    </p>

    <?php if (empty($donors)): ?>

        <div class="no-donors">

            <h3>No Donors Found</h3>

            <p>
                Try selecting another blood group
                or searching a different location.
            </p>

            <a href="find-donors.php" class="btn-primary">
                Reset Search
            </a>

        </div>

    <?php else: ?>

        <div class="donor-grid">

            <?php foreach ($donors as $donor): ?>

                <div class="donor-card">

                    <div class="donor-blood-badge">

                        <?php echo htmlspecialchars(
                            $donor['blood_group']
                        ); ?>

                    </div>

                    <h3>
                        <?php echo htmlspecialchars(
                            $donor['name']
                        ); ?>
                    </h3>

                    <p>
                        Location:
                        <?php echo htmlspecialchars(
                            $donor['location']
                        ); ?>
                    </p>

                    <span class="status-available">
                        Available for contact
                    </span>
<div class="donor-contact-action">

    <?php if (!empty($donor['share_phone'])
              && !empty($donor['has_phone'])): ?>

        <?php if (!empty($_SESSION['user_id'])): ?>

            <a href="contact-donor.php?id=<?php echo (int)$donor['id']; ?>"
               class="btn-primary">
                Contact Donor
            </a>

        <?php else: ?>

            <a href="login.php" class="btn-primary">
                Login to Contact
            </a>

        <?php endif; ?>

    <?php else: ?>

        <p class="contact-private">
            Contact information is private.
        </p>

    <?php endif; ?>

</div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>


</main>

<?php

include __DIR__ . '/includes/footer.php';

?>
