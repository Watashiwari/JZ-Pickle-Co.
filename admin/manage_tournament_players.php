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

if ($tournament_id <= 0 && isset($_POST['tournament_id'])) {
    $tournament_id = (int)$_POST['tournament_id'];
}

if ($tournament_id <= 0) {
    header("Location: tournaments.php");
    exit();
}

$message = "";
$error = "";

// Handle player status update or registration removal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = trim((string)($_POST['action'] ?? ''));
    $registration_id = isset($_POST['registration_id']) ? (int)$_POST['registration_id'] : 0;

    if ($registration_id > 0 && $action === 'update_status') {
        $new_status = trim((string)($_POST['status'] ?? 'Registered'));
        $allowed_statuses = array('Registered', 'Confirmed', 'Cancelled');

        if (!in_array($new_status, $allowed_statuses, true)) {
            $error = "Invalid registration status selected.";
        } else {
            $upd_sql = "UPDATE tournament_registrations
                        SET status = ?
                        WHERE registration_id = ? AND tournament_id = ?";
            $upd_stmt = sqlsrv_query($conn, $upd_sql, array($new_status, $registration_id, $tournament_id));
            if ($upd_stmt === false) {
                $error = "Failed to update registration status: " . print_r(sqlsrv_errors(), true);
            } else {
                $message = "Player registration status updated to " . htmlspecialchars($new_status, ENT_QUOTES, 'UTF-8') . ".";
            }
        }
    } elseif ($registration_id > 0 && $action === 'remove_player') {
        $del_sql = "DELETE FROM tournament_registrations
                    WHERE registration_id = ? AND tournament_id = ?";
        $del_stmt = sqlsrv_query($conn, $del_sql, array($registration_id, $tournament_id));
        if ($del_stmt === false) {
            $error = "Failed to remove player registration: " . print_r(sqlsrv_errors(), true);
        } else {
            $message = "Player registration removed from tournament.";
        }
    }
}

// Fetch tournament details
$sql_tournament = "SELECT
                       t.*,
                       COALESCE(c.court_name, 'TBA') AS court_name
                   FROM tournaments t
                   LEFT JOIN courts c
                       ON t.court_id = c.court_id
                   WHERE t.tournament_id = ?";
$stmt_tournament = sqlsrv_query($conn, $sql_tournament, array($tournament_id));
if ($stmt_tournament === false) {
    die(print_r(sqlsrv_errors(), true));
}

$tournament = sqlsrv_fetch_array($stmt_tournament, SQLSRV_FETCH_ASSOC);
if (!$tournament) {
    header("Location: tournaments.php");
    exit();
}

// Fetch registered players for this tournament
$sql_players = "SELECT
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

$stmt_players = sqlsrv_query($conn, $sql_players, array($tournament_id));
if ($stmt_players === false) {
    die(print_r(sqlsrv_errors(), true));
}

$players_list = array();
$registered_count = 0;
while ($p_row = sqlsrv_fetch_array($stmt_players, SQLSRV_FETCH_ASSOC)) {
    $players_list[] = $p_row;
    if (strcasecmp(trim((string)($p_row['status'] ?? 'Registered')), 'Cancelled') !== 0) {
        $registered_count++;
    }
}

$t_name = htmlspecialchars((string)$tournament['tournament_name'], ENT_QUOTES, 'UTF-8');
$court_name = htmlspecialchars((string)($tournament['court_name'] ?? 'TBA'), ENT_QUOTES, 'UTF-8');
$max_players = (int)($tournament['max_players'] ?? 0);
$fee_formatted = number_format((float)($tournament['registration_fee'] ?? 0), 2);
$t_status_raw = trim((string)($tournament['status'] ?? 'Upcoming'));
$status = htmlspecialchars($t_status_raw, ENT_QUOTES, 'UTF-8');

if (strcasecmp($t_status_raw, 'Upcoming') === 0) {
    $t_status_badge = 'status-upcoming';
} elseif (strcasecmp($t_status_raw, 'Ongoing') === 0) {
    $t_status_badge = 'status-available';
} else {
    $t_status_badge = 'status-unavailable';
}

$t_date_formatted = "TBA";
if (!empty($tournament['tournament_date'])) {
    if ($tournament['tournament_date'] instanceof DateTimeInterface) {
        $t_date_formatted = $tournament['tournament_date']->format('l, F j, Y');
    } else {
        $ts = strtotime((string)$tournament['tournament_date']);
        $t_date_formatted = $ts !== false ? date('l, F j, Y', $ts) : "TBA";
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
        <title>Manage Tournament Players | JZ Pickle Co.</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <section class="profile-banner">
                <div class="container">
                    <h1>MANAGE TOURNAMENT PLAYERS</h1>
                    <p>
                        Update registration status or remove players from this tournament.
                    </p>
                </div>
            </section>

            <div class="container">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="tournament_registrations.php?tournament_id=<?php echo $tournament_id; ?>" class="btn-reset">&larr; Roster View</a>
                    <a href="tournaments.php" class="btn-reset">&larr; Back to Tournament Management</a>
                </div>

                <?php if ($message !== ''): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>

                <!-- TOURNAMENT DETAILS CARD -->
                <div class="table-container mb-4" style="padding: 22px 26px;">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <h3 style="color: #032d0b; font-weight: 800; margin-bottom: 6px;"><?php echo $t_name; ?></h3>
                            <p class="mb-1"><strong>Court:</strong> <?php echo $court_name; ?></p>
                            <p class="mb-1"><strong>Date:</strong> <?php echo htmlspecialchars($t_date_formatted, ENT_QUOTES, 'UTF-8'); ?></p>
                            <p class="mb-0">
                                <strong>Time:</strong> <?php echo htmlspecialchars($time_range !== '' ? $time_range : 'TBA', ENT_QUOTES, 'UTF-8'); ?>
                                &nbsp;|&nbsp;
                                <strong>Entry Fee:</strong> ₱<?php echo $fee_formatted; ?>
                            </p>
                        </div>
                        <div class="text-end">
                            <div style="font-size: 20px; font-weight: 800; color: #032d0b;">
                                <?php echo $registered_count . " / " . $max_players; ?> Active Players
                            </div>
                            <span class="<?php echo $t_status_badge; ?>">
                                <?php echo $status; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- MANAGE REGISTERED PLAYERS TABLE -->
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
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>

                        <?php if (!empty($players_list)): ?>
                            <?php $num = 1; ?>
                            <?php foreach ($players_list as $player): ?>
                                <?php
                                    $reg_id = (int)($player['registration_id'] ?? 0);
                                    $full_name_raw = trim(($player['first_name'] ?? '') . ' ' . ($player['last_name'] ?? ''));
                                    $full_name = htmlspecialchars($full_name_raw, ENT_QUOTES, 'UTF-8');
                                    $username_raw = trim((string)($player['username'] ?? ''));
                                    $username = htmlspecialchars($username_raw !== '' ? '@' . $username_raw : '—', ENT_QUOTES, 'UTF-8');
                                    $email = htmlspecialchars((string)($player['email'] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $contact = htmlspecialchars((string)($player['contact_number'] ?? 'N/A'), ENT_QUOTES, 'UTF-8');
                                    $division = htmlspecialchars((string)($player['division'] ?? 'Open'), ENT_QUOTES, 'UTF-8');
                                    $partner_raw = trim((string)($player['partner_name'] ?? ''));
                                    $partner = htmlspecialchars($partner_raw !== '' ? $partner_raw : '—', ENT_QUOTES, 'UTF-8');
                                    $p_status_raw = trim((string)($player['status'] ?? 'Registered'));
                                    $p_status = htmlspecialchars($p_status_raw, ENT_QUOTES, 'UTF-8');

                                    $badge_class = strcasecmp($p_status_raw, 'Cancelled') === 0 ? 'status-unavailable' : 'status-available';
                                ?>
                                <tr>
                                    <td><?php echo $num++; ?></td>
                                    <td><?php echo $full_name; ?></td>
                                    <td><?php echo $username; ?></td>
                                    <td><?php echo $email; ?></td>
                                    <td><?php echo $contact; ?></td>
                                    <td><?php echo $division; ?></td>
                                    <td><?php echo $partner; ?></td>
                                    <td><span class="<?php echo $badge_class; ?>"><?php echo $p_status; ?></span></td>
                                    <td>
                                        <form method="POST" action="manage_tournament_players.php?tournament_id=<?php echo $tournament_id; ?>" class="d-inline-flex gap-1 align-items-center">
                                            <input type="hidden" name="tournament_id" value="<?php echo $tournament_id; ?>">
                                            <input type="hidden" name="registration_id" value="<?php echo $reg_id; ?>">
                                            <select name="status" class="form-select form-select-sm" style="width: auto;">
                                                <option value="Registered" <?php echo strcasecmp($p_status_raw, 'Registered') === 0 ? 'selected' : ''; ?>>Registered</option>
                                                <option value="Confirmed" <?php echo strcasecmp($p_status_raw, 'Confirmed') === 0 ? 'selected' : ''; ?>>Confirmed</option>
                                                <option value="Cancelled" <?php echo strcasecmp($p_status_raw, 'Cancelled') === 0 ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                            <button type="submit" name="action" value="update_status" class="btn-confirm">Save</button>
                                            <button type="button"
                                                class="btn-cancel"
                                                data-reg-id="<?php echo $reg_id; ?>"
                                                data-player-name="<?php echo $full_name; ?>"
                                                onclick="openRemovePlayerModal(this)">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" style="text-align: center;">
                                    No players have registered for this tournament yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </section>

        <!-- REMOVE PLAYER MODAL (MATCHING ADMIN DELETE MODAL UI) -->
        <div id="removePlayerModal" class="login-modal">
            <div class="login-box" style="max-width:430px; text-align:center;">
                <span class="close-btn" onclick="closeRemovePlayerModal()">&times;</span>

                <h2>Remove Player</h2>
                <p class="modal-subtitle">
                    Are you sure you want to remove <strong id="removePlayerName">this player</strong> from this tournament?
                    <br>
                    This action cannot be undone.
                </p>

                <form method="POST" action="manage_tournament_players.php?tournament_id=<?php echo $tournament_id; ?>">
                    <input type="hidden" name="tournament_id" value="<?php echo $tournament_id; ?>">
                    <input type="hidden" id="removePlayerRegistrationId" name="registration_id">
                    <input type="hidden" name="action" value="remove_player">

                    <div style="margin-top:30px; display:flex; justify-content:center; gap:15px;">
                        <button type="submit" class="btn-delete">
                            Delete
                        </button>

                        <button type="button" class="btn btn-secondary" onclick="closeRemovePlayerModal()">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <?php include "footer.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="../js/login_modal.js"></script>
        <script>
            function openRemovePlayerModal(btn) {
                const regId = btn.getAttribute("data-reg-id");
                const playerName = btn.getAttribute("data-player-name") || "this player";
                document.getElementById("removePlayerRegistrationId").value = regId;
                document.getElementById("removePlayerName").textContent = playerName;
                document.getElementById("removePlayerModal").style.display = "flex";
            }

            function closeRemovePlayerModal() {
                document.getElementById("removePlayerModal").style.display = "none";
            }
        </script>
    </body>
</html>