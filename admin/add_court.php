<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['role'] != "Admin") {
    header("Location: ../index.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Add Court</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <section class="profile-banner">
                <div class="container">
                    <h1>ADD COURT</h1>
                    <p>Add a new pickleball court.</p>
                </div>
            </section>

            <div class="container">
                <div class="form-card">
                    <div class="form-group">
                        <form action="process_add_court.php" method="POST" enctype="multipart/form-data">
                            <label>Court Name</label>
                            <input
                                type="text"
                                name="court_name"
                                required>

                            <br><br>

                            <label>Location</label>
                            <input
                                type="text"
                                name="location"
                                required>

                            <br><br>

                            <label>Hourly Rate</label>
                            <input
                                type="number"
                                name="hourly_rate"
                                required>

                            <br><br>

                            <label>Image</label>
                            <input
                                type="file"
                                name="image"
                                accept="image/*"
                                required>

                            <br><br>

                            <label>Status</label>
                            <select name="status">
                                <option value="Available">
                                    Available
                                </option>

                                <option value="Unavailable">
                                    Unavailable
                                </option>
                            </select>

                            <br><br>

                            <div class="form-buttons">
                                <button type="submit" class="btn-submit">
                                    Add Court
                                </button>

                                <a href="courts.php" class="btn-delete">
                                    CANCEL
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