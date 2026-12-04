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

$session_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($session_id <= 0) {
    header("Location: open_play.php");
    exit();
}

// Fetch Open Play session details
$sql_session = "SELECT *
                FROM open_play_sessions
                WHERE session_id = ?";
$stmt_session = sqlsrv_query($conn, $sql_session, array($session_id));
if ($stmt_session === false) {
    die(print_r(sqlsrv_errors(), true));
}

$session = sqlsrv_fetch_array($stmt_session, SQLSRV_FETCH_ASSOC);
if (!$session) {
    header("Location: open_play.php");
    exit();
}

// Fetch players who joined this session
$sql_players = "SELECT
                    opp.*,
                    u.first_name,
                    u.last_name,
                    u.username,
                    u.email,
                    u.contact_number
                FROM open_play_players opp
                INNER JOIN users u
                    ON opp.user_id = u.user_id
                WHERE opp.open_play_id = ?
                ORDER BY opp.joined_at ASC";

$stmt_players = sqlsrv_query($conn, $sql_players, array($session_id));
if ($stmt_players === false) {
    die(print_r(sqlsrv_errors(), true));
}

$players_list = array();
$joined_count = 0;
while ($p_row = sqlsrv_fetch_array($stmt_players, SQLSRV_FETCH_ASSOC)) {
    $players_list[] = $p_row;
    if (strcasecmp(trim((string)$p_row['status']), 'Joined') === 0) {
        $joined_count++;
    }
}

$title = htmlspecialchars((string)$session['title'], ENT_QUOTES, 'UTF-8');
$court_name = htmlspecialchars((string)$session['court_name'], ENT_QUOTES, 'UTF-8');
$skill_level = htmlspecialchars((string)$session['skill_level'], ENT_QUOTES, 'UTF-8');
$max_players = (int)$session['max_players'];
$status = htmlspecialchars((string)$session['status'], ENT_QUOTES, 'UTF-8');

$play_date_formatted = "TBA";
if (!empty($session['play_date'])) {
    $play_date_formatted = ($session['play_date'] instanceof DateTimeInterface)
        ? $session['play_date']->format('l, F j, Y')
        : date('l, F j, Y', strtotime((string)$session['play_date']));
}

$start_time = (!empty($session['start_time']) && $session['start_time'] instanceof DateTimeInterface)
    ? $session['start_time']->format('h:i A')
    : (!empty($session['start_time']) ? date('h:i A', strtotime((string)$session['start_time'])) : '');
$end_time = (!empty($session['end_time']) && $session['end_time'] instanceof DateTimeInterface)
    ? $session['end_time']->format('h:i A')
    : (!empty($session['end_time']) ? date('h:i A', strtotime((string)$session['end_time'])) : '');
$time_range = trim($start_time . " - " . $end_time, " -");

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Manage Open Play Players | JZ Pickle Co.</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <section class="profile-banner">
                <div class="container">
                    <h1>OPEN PLAY ROSTER</h1>
                    <p>
                        View players registered in this Open Play session.
                    </p>
                </div>
            </section>

            <div class="container">
                <div class="mb-3">
                    <a href="open_play.php" class="btn-reset">&larr; Back to Open Play Management</a>
                </div>

                <!-- SESSION DETAILS CARD -->
                <div class="table-container mb-4" style="padding: 22px 26px;">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <h3 style="color: #032d0b; font-weight: 800; margin-bottom: 6px;"><?php echo $title; ?></h3>
                            <p class="mb-1"><strong>Court:</strong> <?php echo $court_name; ?></p>
                            <p class="mb-1"><strong>Date:</strong> <?php echo htmlspecialchars($play_date_formatted, ENT_QUOTES, 'UTF-8'); ?></p>
                            <p class="mb-0"><strong>Time:</strong> <?php echo htmlspecialchars($time_range, ENT_QUOTES, 'UTF-8'); ?> &nbsp;|&nbsp; <strong>Skill:</strong> <?php echo $skill_level; ?></p>
                        </div>
                        <div class="text-end">
                            <div style="font-size: 20px; font-weight: 800; color: #032d0b;">
                                <?php echo $joined_count . " / " . $max_players; ?> Players Joined
                            </div>
                            <span class="<?php echo strcasecmp($status, 'Available') === 0 ? 'status-available' : 'status-unavailable'; ?>">
                                <?php echo $status; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- JOINED PLAYERS TABLE -->
                <div class="table-container">
                    <table class="admin-table">
                        <tr>
                            <th>#</th>
                            <th>Player Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Contact Number</th>
                            <th>Joined At</th>
                            <th>Status</th>
                        </tr>

                        <?php if (!empty($players_list)): ?>
                            <?php $num = 1; ?>
                            <?php foreach ($players_list as $player): ?>
                                <?php
                                    $full_name = htmlspecialchars(trim(($player['first_name'] ?? '') . ' ' . ($player['last_name'] ?? '')), ENT_QUOTES, 'UTF-8');
                                    $username = htmlspecialchars((string)($player['username'] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $email = htmlspecialchars((string)($player['email'] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $contact = htmlspecialchars((string)($player['contact_number'] ?? 'N/A'), ENT_QUOTES, 'UTF-8');
                                    $p_status_raw = trim((string)($player['status'] ?? 'Joined'));
                                    $p_status = htmlspecialchars($p_status_raw, ENT_QUOTES, 'UTF-8');

                                    $joined_at = "—";
                                    if (!empty($player['joined_at'])) {
                                        $joined_at = ($player['joined_at'] instanceof DateTimeInterface)
                                            ? $player['joined_at']->format('M d, Y h:i A')
                                            : date('M d, Y h:i A', strtotime((string)$player['joined_at']));
                                    }

                                    $badge_class = strcasecmp($p_status_raw, 'Joined') === 0 ? 'status-available' : 'status-unavailable';
                                ?>
                                <tr>
                                    <td><?php echo $num++; ?></td>
                                    <td><?php echo $full_name; ?></td>
                                    <td>@<?php echo $username; ?></td>
                                    <td><?php echo $email; ?></td>
                                    <td><?php echo $contact; ?></td>
                                    <td><?php echo htmlspecialchars($joined_at, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><span class="<?php echo $badge_class; ?>"><?php echo $p_status; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">
                                    No players have joined this session yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </section>

        <?php include "footer.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="../js/login_modal.js"></script>
    </body>
</html>