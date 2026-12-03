<?php

session_start();

include "php/connection.php";

$current_page = "tournaments";

if (!isset($_GET['tournament_id'])) {
    header("Location: tournaments.php");
    exit();
}

$tournament_id = (int)$_GET['tournament_id'];

$sql = "SELECT
            tournaments.*,
            courts.court_name
        FROM tournaments
        INNER JOIN courts
        ON tournaments.court_id = courts.court_id
        WHERE tournaments.tournament_id = ?";

$params = array($tournament_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
if (!$row) {
    header("Location: tournaments.php");
    exit();
}

$tournament_id_val = (int)$row['tournament_id'];
$tournament_name = (string)$row['tournament_name'];
$tournament_name_upper = strtoupper($tournament_name);
$tournament_image = htmlspecialchars((string)$row['tournament_image'], ENT_QUOTES, 'UTF-8');
$status = trim((string)$row['status']);
$court_name = htmlspecialchars((string)$row['court_name'], ENT_QUOTES, 'UTF-8');
$tournament_date = $row['tournament_date']->format("F d, Y");
$start_time = date("g:i A", strtotime($row['start_time']->format("H:i:s")));
$end_time = date("g:i A", strtotime($row['end_time']->format("H:i:s")));
$max_players = (int)$row['max_players'];
$registration_fee = number_format((float)$row['registration_fee'], 2);
$registration_deadline = $row['registration_deadline']->format("F d, Y");
$description = nl2br(htmlspecialchars((string)$row['description'], ENT_QUOTES, 'UTF-8'));

?>

<!DOCTYPE html>
<html>
    <head>
        <title><?php echo htmlspecialchars($tournament_name, ENT_QUOTES, 'UTF-8'); ?> | JZ Pickle Co.</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Your CSS -->
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <!-- TOURNAMENT DETAILS BANNER -->
        <section class="profile-banner" id="tournament-details">
            <div class="container">
                <h1><?php echo htmlspecialchars($tournament_name_upper, ENT_QUOTES, 'UTF-8'); ?></h1>
                <p>
                    View tournament information and register to participate.
                </p>
            </div>
        </section>

        <!-- TOURNAMENT DETAILS CARD -->
        <section class="details-section">
            <div class="details-container">
                <div class="details-card">
                    <div class="details-image">
                        <img src="images/<?php echo $tournament_image; ?>" alt="<?php echo htmlspecialchars($tournament_name, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="details-info">
                        <div class="details-header">
                            <h2><?php echo htmlspecialchars($tournament_name, ENT_QUOTES, 'UTF-8'); ?></h2>

                            <?php
                                if ($status === "Upcoming") {
                                    echo "<span class='status-confirmed'>Upcoming</span>";
                                } elseif ($status === "Ongoing") {
                                    echo "<span class='status-pending'>Ongoing</span>";
                                } else {
                                    echo "<span class='status-completed'>".htmlspecialchars($status, ENT_QUOTES, 'UTF-8')."</span>";
                                }
                            ?>
                        </div>

                        <table class="details-table">
                            <tr>
                                <td>Court</td>
                                <td><?php echo $court_name; ?></td>
                            </tr>

                            <tr>
                                <td>Date</td>
                                <td><?php echo htmlspecialchars($tournament_date, ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>

                            <tr>
                                <td>Time</td>
                                <td><?php echo htmlspecialchars($start_time." - ".$end_time, ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>

                            <tr>
                                <td>Max Players</td>
                                <td><?php echo $max_players; ?></td>
                            </tr>

                            <tr>
                                <td>Registration Fee</td>
                                <td class="details-fee">₱<?php echo $registration_fee; ?></td>
                            </tr>

                            <tr>
                                <td>Deadline</td>
                                <td><?php echo htmlspecialchars($registration_deadline, ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        </table>

                        <div class="details-description">
                            <h3>Description</h3>
                            <p><?php echo $description; ?></p>
                        </div>

                        <div class="details-actions">
                            <?php
                                if (isset($_SESSION['user_id'])) {
                                    echo "<a href='php/register_tournament.php?tournament_id=".$tournament_id_val."' class='btn'>REGISTER NOW</a>";
                                } else {
                                    echo "<a href='#' onclick='openLoginModal(); return false;' class='btn'>LOGIN TO REGISTER</a>";
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <input
            type="hidden"
            id="tournament_id"
            value="<?php echo $tournament_id_val; ?>">

        <?php include "includes/footer.php"; ?>
        <?php include "php/login_modal.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/login_modal.js"></script>
        <script src="js/navbar.js"></script>
    </body>
</html>