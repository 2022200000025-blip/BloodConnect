
<?php

session_start();

require_once __DIR__ . '/config/database.php';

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

                <div class="donor-form-group">

                    <label for="location">Location</label>

                    <input type="text"
                           name="location"
                           id="location"
                           placeholder="Enter city or area">

                </div>

                <button type="submit" class="btn-primary">
                    Search Donors
                </button>

            </form>

        </div>

    </section>

    <section class="donor-results-section">

        <h2>Search Results</h2>

        <p>
            Donor search results will appear here.
        </p>

    </section>

</main>

<?php

include __DIR__ . '/includes/footer.php';

?>
