<?php

session_start();

include "../php/connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['role'] != "Admin") {
    header("Location: ../index.php");
    exit();
}

$sql = "SELECT *
        FROM courts
        WHERE status = 'Available'
        ORDER BY court_name";

$stmt = sqlsrv_query($conn, $sql);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Add Tournament</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <section class="profile-banner">
                <div class="container">
                    <h1>ADD TOURNAMENT</h1>
                    <p>Create a new pickleball tournament.</p>
                </div>
            </section>

            <div class="container">
                <div class="form-card">
                    <div class="form-group">
                        <form
                            action="../php/process_add_tournament.php"
                            method="POST"
                            enctype="multipart/form-data"
                            class="admin-form">
                            <div class="form-group">
                                <label>Tournament Name</label>
                                <input type="text" name="tournament_name" required>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" rows="4" required></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Court</label>
                                    <select name="court_id" required>
                                        <option value="">Select Court</option>
                                        <?php
                                            while ($court = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                                                $court_id = $court['court_id'];
                                                $court_name = $court['court_name'];

                                                echo "<option value='".$court_id."'>
                                                        ".$court_name."
                                                    </option>";
                                            }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Tournament Date</label>
                                    <input type="date" name="tournament_date" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Start Time</label>
                                    <input type="time" name="start_time" required>
                                </div>

                                <div class="form-group">
                                    <label>End Time</label>
                                    <input type="time" name="end_time" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Maximum Players</label>
                                    <input type="number" name="max_players" min="2" required>
                                </div>

                                <div class="form-group">
                                    <label>Registration Fee</label>
                                    <input type="number" name="registration_fee" step="0.01" min="0" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Registration Deadline</label>
                                    <input type="date" name="registration_deadline" required>
                                </div>

                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status">
                                        <option value="Upcoming">Upcoming</option>
                                        <option value="Ongoing">Ongoing</option>
                                        <option value="Finished">Finished</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Tournament Image</label>
                                <input
                                    type="file"
                                    name="tournament_image"
                                    accept=".jpg,.jpeg,.png"
                                    required>
                            </div>

                            <div class="form-buttons">
                                <button type="submit" class="btn-submit">
                                    Save Tournament
                                </button>

                                <a href="tournaments.php" class="btn-delete">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <?php include "footer.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>