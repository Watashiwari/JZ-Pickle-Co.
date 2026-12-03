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

if (!isset($_GET['tournament_id'])) {
    header("Location: tournaments.php");
    exit();
}

$tournament_id = $_GET['tournament_id'];

$sql = "SELECT
            tournaments.tournament_name,
            tournaments.tournament_date,
            tournaments.status,
            courts.court_name
        FROM tournaments
        INNER JOIN courts
            ON tournaments.court_id = courts.court_id
        WHERE tournaments.tournament_id = ?";

$params = array($tournament_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

$tournament = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
if (!$tournament) {
    header("Location: tournaments.php");
    exit();
}

$tournament_name = $tournament['tournament_name'];
$court_name = $tournament['court_name'];
$tournament_date = $tournament['tournament_date']->format("F d, Y");

$sql = "SELECT
            tournament_registrations.registration_id,
            tournament_registrations.registered_at,
            tournament_registrations.status,
            users.first_name,
            users.last_name,
            users.email
        FROM tournament_registrations
        INNER JOIN users
            ON tournament_registrations.user_id = users.user_id
        WHERE tournament_registrations.tournament_id = ?
        ORDER BY tournament_registrations.registered_at ASC";

$params = array($tournament_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Tournament Registrations</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <section class="profile-banner">
                <div class="container">
                    <h1><?php echo $tournament_name; ?></h1>
                    <p>
                        Court: <?php echo $court_name; ?>
                        <br>
                        Tournament Date: <?php echo $tournament_date; ?>
                    </p>
                </div>
            </section>

            <div class="table-container">
                <table class="admin-table">
                    <tr>
                        <th>ID</th>
                        <th>Player Name</th>
                        <th>Email</th>
                        <th>Registered At</th>
                        <th>Status</th>
                    </tr>

                    <?php
                        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                            $registration_id = $row['registration_id'];
                            $player_name = $row['first_name']." ".$row['last_name'];
                            $email = $row['email'];
                            $registered_at = $row['registered_at']->format("M d, Y h:i A");
                            $reg_status = $row['status'];

                            echo "<tr>
                                    <td>".$registration_id."</td>
                                    <td>".$player_name."</td>
                                    <td>".$email."</td>
                                    <td>".$registered_at."</td>
                                    <td>".$reg_status."</td>
                                </tr>";
                        }
                    ?>
                </table>
            </div>

            <div style="text-align:center; margin-top:30px;">
                <a href="tournaments.php" class="btn">
                    Back to Tournament Management
                </a>
            </div>
        </section>

        <br>
        <br>

        <!-- FOOTER -->
        <?php include "footer.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>