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

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Open Play Management | JZ Pickle Co.</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <section class="profile-banner">
                <div class="container">
                    <h1>ADD OPEN PLAY SESSION</h1>
                    <p>
                        Create a new pickleball session.
                    </p>
                </div>
            </section>

            <!-- PROFILE SECTION -->
            <div class="container">
                <div class="form-card">
                    <div class="form-group">
                        <form
                            action="../php/process_open_play.php"
                            method="POST"
                            class="admin-form">
                            <label>Session Title</label>
                            <input
                                type="text"
                                name="title"
                                required>

                            <label>Court Name</label>
                            <input
                                type="text"
                                name="court_name"
                                required>

                            <label>Play Date</label>
                            <input
                                type="date"
                                name="play_date"
                                required>

                            <label>Start Time</label>
                            <input
                                type="time"
                                name="start_time"
                                required>

                            <label>End Time</label>
                            <input
                                type="time"
                                name="end_time"
                                required>

                            <label>Skill Level</label>
                            <select name="skill_level">
                                <option value="Beginner">Beginner</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Advanced">Advanced</option>
                            </select>

                            <label>Maximum Players</label>
                            <input
                                type="number"
                                name="max_players"
                                min="2"
                                required>

                            <label>Status</label>
                            <select name="status">
                                <option value="Available">Available</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>

                            <br><br>

                            <div class="form-buttons">
                                <button type="submit" class="btn-submit">
                                    SAVE SESSION
                                </button>

                                <a href="open_play.php" class="btn-delete">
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