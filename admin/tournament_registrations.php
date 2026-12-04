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

$tournament_id = isset($_GET['tournament_id'])
    ? (int)$_GET['tournament_id']
    : (isset($_GET['id']) ? (int)$_GET['id'] : 0);

if ($tournament_id <= 0) {
    header("Location: tournaments.php");
    exit();
}

$sql = "SELECT
            tournaments.*,
            COALESCE(courts.court_name, 'TBA') AS court_name
        FROM tournaments
        LEFT JOIN courts
            ON tournaments.court_id = courts.court_id
        WHERE tournaments.tournament_id = ?";

$stmt = sqlsrv_query($conn, $sql, array($tournament_id));
if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$tournament = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
if (!$tournament) {
    header("Location: tournaments.php");
    exit();
}

$sql_regs = "SELECT
                 tr.*,
                 u.first_name,
                 u.last_name,
                 u.username,
                 u.email,
                 u.contact_number
             FROM tournament_registrations tr
             INNER JOIN users u
                 ON tr.user_id = u.user_id
             WHERE tr.tournament_id = ?
             ORDER BY tr.registration_id ASC";

$stmt_regs = sqlsrv_query($conn, $sql_regs, array($tournament_id));
if ($stmt_regs === false) {
    die(print_r(sqlsrv_errors(), true));
}

$registrations = array();
$active_count = 0;
while ($r_row = sqlsrv_fetch_array($stmt_regs, SQLSRV_FETCH_ASSOC)) {
    $registrations[] = $r_row;
    if (strcasecmp(trim((string)($r_row['status'] ?? 'Registered')), 'Cancelled') !== 0) {
        $active_count++;
    }
}

$tournament_name = htmlspecialchars((string)$tournament['tournament_name'], ENT_QUOTES, 'UTF-8');
$court_name = htmlspecialchars((string)($tournament['court_name'] ?? 'TBA'), ENT_QUOTES, 'UTF-8');
$max_players = (int)($tournament['max_players'] ?? 0);
$fee_formatted = number_format((float)($tournament['registration_fee'] ?? 0), 2);
$t_status_raw = trim((string)($tournament['status'] ?? 'Upcoming'));
$t_status = htmlspecialchars($t_status_raw, ENT_QUOTES, 'UTF-8');

if (strcasecmp($t_status_raw, 'Upcoming') === 0) {
    $t_status_badge = 'status-upcoming';
} elseif (strcasecmp($t_status_raw, 'Ongoing') === 0) {
    $t_status_badge = 'status-available';
} else {
    $t_status_badge = 'status-unavailable';
}

$tournament_date = "TBA";
if (!empty($tournament['tournament_date'])) {
    if ($tournament['tournament_date'] instanceof DateTimeInterface) {
        $tournament_date = $tournament['tournament_date']->format("l, F j, Y");
    } else {
        $ts = strtotime((string)$tournament['tournament_date']);
        $tournament_date = $ts !== false ? date("l, F j, Y", $ts) : "TBA";
    }
}

$start_time = "";
if (!empty($tournament['start_time'])) {
    if ($tournament['start_time'] instanceof DateTimeInterface) {
        $start_time = $tournament['start_time']->format('h:i A');
    } else {
        $ts = strtotime((string)$tournament['start_time']);
        $start_time = $ts !== false ? date('h:i A', $ts) : "";
    }
}

$end_time = "";
if (!empty($tournament['end_time'])) {
    if ($tournament['end_time'] instanceof DateTimeInterface) {
        $end_time = $tournament['end_time']->format('h:i A');
    } else {
        $ts = strtotime((string)$tournament['end_time']);
        $end_time = $ts !== false ? date('h:i A', $ts) : "";
    }
}

$time_range = trim($start_time . " - " . $end_time, " -");

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Tournament Roster | JZ Pickle Co.</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <section class="profile-banner">
                <div class="container">
                    <h1>TOURNAMENT ROSTER</h1>
                    <p>
                        View players registered in this tournament.
                    </p>
                </div>
            </section>

            <div class="container">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="tournaments.php" class="btn-reset">&larr; Back to Tournament Management</a>
                    <a href="manage_tournament_players.php?tournament_id=<?php echo $tournament_id; ?>" class="btn">Manage Players</a>
                </div>

                <!-- TOURNAMENT DETAILS CARD -->
                <div class="table-container mb-4" style="padding: 22px 26px;">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <h3 style="color: #032d0b; font-weight: 800; margin-bottom: 6px;"><?php echo $tournament_name; ?></h3>
                            <p class="mb-1"><strong>Court:</strong> <?php echo $court_name; ?></p>
                            <p class="mb-1"><strong>Date:</strong> <?php echo htmlspecialchars($tournament_date, ENT_QUOTES, 'UTF-8'); ?></p>
                            <p class="mb-0">
                                <strong>Time:</strong> <?php echo htmlspecialchars($time_range !== '' ? $time_range : 'TBA', ENT_QUOTES, 'UTF-8'); ?>
                                &nbsp;|&nbsp;
                                <strong>Entry Fee:</strong> ₱<?php echo $fee_formatted; ?>
                            </p>
                        </div>
                        <div class="text-end">
                            <div style="font-size: 20px; font-weight: 800; color: #032d0b;">
                                <?php echo $active_count . " / " . $max_players; ?> Active Players
                            </div>
                            <div class="text-muted small mb-2">
                                Total entries in list: <?php echo count($registrations); ?>
                            </div>
                            <span class="<?php echo $t_status_badge; ?>">
                                <?php echo $t_status; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- REGISTERED PLAYERS TABLE -->
                <div class="table-container">
                    <table class="admin-table">
                        <tr>
                            <th>#</th>
                            <th>Player Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Contact Number</th>
                            <th>Division</th>
                            <th>Partner</th>
                            <th>Registered At</th>
                            <th>Status</th>
                        </tr>

                        <?php if (!empty($registrations)): ?>
                            <?php $num = 1; ?>
                            <?php foreach ($registrations as $row): ?>
                                <?php
                                    $player_name = htmlspecialchars(trim(($row['first_name'] ?? '') . " " . ($row['last_name'] ?? '')), ENT_QUOTES, 'UTF-8');
                                    $username_raw = trim((string)($row['username'] ?? ''));
                                    $username = htmlspecialchars($username_raw !== '' ? '@' . $username_raw : '—', ENT_QUOTES, 'UTF-8');
                                    $email = htmlspecialchars((string)($row['email'] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $contact = htmlspecialchars((string)($row['contact_number'] ?? 'N/A'), ENT_QUOTES, 'UTF-8');
                                    $division = htmlspecialchars((string)($row['division'] ?? 'Open'), ENT_QUOTES, 'UTF-8');
                                    $partner_raw = trim((string)($row['partner_name'] ?? ''));
                                    $partner = htmlspecialchars($partner_raw !== '' ? $partner_raw : '—', ENT_QUOTES, 'UTF-8');
                                    $reg_status_raw = trim((string)($row['status'] ?? 'Registered'));
                                    $reg_status = htmlspecialchars($reg_status_raw, ENT_QUOTES, 'UTF-8');

                                    $registered_at = "—";
                                    if (!empty($row['registered_at'])) {
                                        if ($row['registered_at'] instanceof DateTimeInterface) {
                                            $registered_at = $row['registered_at']->format("M d, Y h:i A");
                                        } else {
                                            $reg_ts = strtotime((string)$row['registered_at']);
                                            $registered_at = $reg_ts !== false ? date("M d, Y h:i A", $reg_ts) : "—";
                                        }
                                    }

                                    $badge_class = strcasecmp($reg_status_raw, 'Cancelled') === 0 ? 'status-unavailable' : 'status-available';
                                ?>
                                <tr>
                                    <td><?php echo $num++; ?></td>
                                    <td><?php echo $player_name; ?></td>
                                    <td><?php echo $username; ?></td>
                                    <td><?php echo $email; ?></td>
                                    <td><?php echo $contact; ?></td>
                                    <td><?php echo $division; ?></td>
                                    <td><?php echo $partner; ?></td>
                                    <td><?php echo htmlspecialchars($registered_at, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><span class="<?php echo $badge_class; ?>"><?php echo $reg_status; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" style="text-align: center;">
                                    No players registered for this tournament yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <?php include "footer.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="../js/login_modal.js"></script>
    </body>
</html>