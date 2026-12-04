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

$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "SELECT
            tournaments.tournament_id,
            tournaments.tournament_name,
            tournaments.court_id,
            courts.court_name,
            tournaments.tournament_date,
            tournaments.start_time,
            tournaments.end_time,
            tournaments.max_players,
            tournaments.registration_fee,
            tournaments.registration_deadline,
            tournaments.status,
            COUNT(tournament_registrations.registration_id) AS registered_count
        FROM tournaments
        LEFT JOIN courts
            ON tournaments.court_id = courts.court_id
        LEFT JOIN tournament_registrations
            ON tournaments.tournament_id = tournament_registrations.tournament_id
           AND tournament_registrations.status <> 'Cancelled'
        WHERE tournaments.tournament_name LIKE ?
           OR courts.court_name LIKE ?
           OR tournaments.status LIKE ?
        GROUP BY
            tournaments.tournament_id,
            tournaments.tournament_name,
            tournaments.court_id,
            courts.court_name,
            tournaments.tournament_date,
            tournaments.start_time,
            tournaments.end_time,
            tournaments.max_players,
            tournaments.registration_fee,
            tournaments.registration_deadline,
            tournaments.status
        ORDER BY tournaments.tournament_id ASC";

$params = array(
    "%".$search."%",
    "%".$search."%",
    "%".$search."%"
);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false) {
    die(print_r(sqlsrv_errors(), true));
}

$tournaments = [];
while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $tournaments[] = $r;
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Tournament Management | JZ Pickle Co.</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <section class="profile-banner">
                <div class="container">
                    <h1>TOURNAMENT MANAGEMENT</h1>
                    <p>
                        Create and manage pickleball tournaments.
                    </p>
                </div>
            </section>

            <div class="container">
                <div class="d-flex flex-row flex-wrap align-items-center gap-2 mb-4">
                    <div class="search-box search-box-left m-0" style="width: auto;">
                        <form method="GET" action="tournaments.php">
                            <input
                                type="text"
                                name="search"
                                class="search-input"
                                placeholder="Search tournament..."
                                value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">

                            <button type="submit" class="btn">
                                Search
                            </button>

                            <a href="tournaments.php" class="btn-reset">
                                Reset
                            </a>

                            <button type="button" class="btn-submit" onclick="openAddTournamentModal()">
                                + Add Tournament
                            </button>
                        </form>
                    </div>
                </div>

                <div class="table-container">
                    <table class="admin-table">
                        <tr>
                            <th>ID</th>
                            <th>Tournament</th>
                            <th>Court</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Players</th>
                            <th>Fee</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                        <?php
                            if (!empty($tournaments)) {
                                foreach ($tournaments as $row) {
                                    $tournament_id = (int)$row['tournament_id'];
                                    $tournament_name = htmlspecialchars((string)$row['tournament_name'], ENT_QUOTES, "UTF-8");
                                    $court_id_val = (int)($row['court_id'] ?? 0);
                                    $court_name = htmlspecialchars((string)($row['court_name'] ?? "TBA"), ENT_QUOTES, "UTF-8");
                                    $tournament_date = isset($row['tournament_date']) && $row['tournament_date'] ? $row['tournament_date']->format('Y-m-d') : "";
                                    $start_time = isset($row['start_time']) && $row['start_time'] ? $row['start_time']->format('h:i A') : "";
                                    $end_time = isset($row['end_time']) && $row['end_time'] ? $row['end_time']->format('h:i A') : "";
                                    $start_val = isset($row['start_time']) && $row['start_time'] ? $row['start_time']->format('H:i') : "";
                                    $end_val = isset($row['end_time']) && $row['end_time'] ? $row['end_time']->format('H:i') : "";
                                    $time_range = trim($start_time." - ".$end_time, " -");
                                    $max_players = (int)$row['max_players'];
                                    $registered_count = (int)($row['registered_count'] ?? 0);
                                    $players_link = "<a href='tournament_registrations.php?tournament_id=".$tournament_id."' title='View tournament registrations' style='font-weight: 800; color: #032d0b; text-decoration: underline;'>".$registered_count." / ".$max_players."</a>";
                                    $fee_raw_val = htmlspecialchars((string)$row['registration_fee'], ENT_QUOTES, "UTF-8");
                                    $fee = number_format((float)$row['registration_fee'], 2);
                                    $deadline = isset($row['registration_deadline']) && $row['registration_deadline'] ? $row['registration_deadline']->format('Y-m-d') : "";
                                    $status_raw = trim((string)$row['status']);
                                    $status = htmlspecialchars($status_raw, ENT_QUOTES, "UTF-8");

                                    if (strcasecmp($status_raw, "Upcoming") === 0) {
                                        $status_badge = "<span class='status-upcoming'>Upcoming</span>";
                                    } elseif (strcasecmp($status_raw, "Ongoing") === 0) {
                                        $status_badge = "<span class='status-available'>Ongoing</span>";
                                    } else {
                                        $status_badge = "<span class='status-unavailable'>".$status."</span>";
                                    }

                                    echo "<tr>
                                            <td>".$tournament_id."</td>
                                            <td>".$tournament_name."</td>
                                            <td>".$court_name."</td>
                                            <td>".$tournament_date."</td>
                                            <td>".$time_range."</td>
                                            <td>".$players_link."</td>
                                            <td>₱".$fee."</td>
                                            <td>".$deadline."</td>
                                            <td>".$status_badge."</td>
                                            <td>
                                                <button type='button' class='btn-confirm'
                                                    data-id='".$tournament_id."'
                                                    data-name='".$tournament_name."'
                                                    data-court-id='".$court_id_val."'
                                                    data-date='".$tournament_date."'
                                                    data-deadline='".$deadline."'
                                                    data-start='".$start_val."'
                                                    data-end='".$end_val."'
                                                    data-max-players='".$max_players."'
                                                    data-fee='".$fee_raw_val."'
                                                    data-status='".$status."'
                                                    onclick='openEditTournamentModal(this)'>Edit</button>
                                                <button type='button' class='btn-cancel'
                                                    onclick='openDeleteTournamentModal(".$tournament_id.")'>Delete</button>
                                            </td>
                                        </tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='10' style='text-align:center;'>
                                            No tournaments found.
                                        </td>
                                    </tr>";
                            }
                        ?>
                    </table>
                </div>
            </div>
        </section>

        <!-- ADD TOURNAMENT MODAL -->
        <div id="addTournamentModal" class="login-modal">
            <div class="login-box register-box">
                <span class="close-btn" onclick="closeAddTournamentModal()">&times;</span>

                <h2>Add Tournament</h2>
                <p class="modal-subtitle">
                    Schedule a new pickleball tournament event.
                </p>

                <p class="required-note">
                    <span class="required">*</span> Indicates required fields.
                </p>

                <form action="process_add_tournament.php" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tournament Name <span class="required">*</span></label>
                            <input type="text" name="tournament_name" placeholder="e.g., JZ Summer Pickleball Cup" required>
                        </div>

                        <div class="form-group">
                            <label>Court <span class="required">*</span></label>
                            <select name="court_id" required>
                                <option value="">-- Select Court --</option>
                                <?php
                                    $sql_court_opts = "SELECT court_id, court_name FROM courts ORDER BY court_name ASC";
                                    $stmt_court_opts = sqlsrv_query($conn, $sql_court_opts);
                                    if ($stmt_court_opts !== false) {
                                        while ($c_row = sqlsrv_fetch_array($stmt_court_opts, SQLSRV_FETCH_ASSOC)) {
                                            echo "<option value='".(int)$c_row['court_id']."'>".htmlspecialchars($c_row['court_name'], ENT_QUOTES, 'UTF-8')."</option>";
                                        }
                                    }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tournament Date <span class="required">*</span></label>
                            <input type="date" name="tournament_date" required>
                        </div>

                        <div class="form-group">
                            <label>Registration Deadline <span class="required">*</span></label>
                            <input type="date" name="registration_deadline" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Start Time <span class="required">*</span></label>
                            <input type="time" name="start_time" required>
                        </div>

                        <div class="form-group">
                            <label>End Time <span class="required">*</span></label>
                            <input type="time" name="end_time" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Max Players <span class="required">*</span></label>
                            <input type="number" name="max_players" min="2" placeholder="e.g., 32" required>
                        </div>

                        <div class="form-group">
                            <label>Registration Fee (₱) <span class="required">*</span></label>
                            <input type="number" step="0.01" name="registration_fee" placeholder="e.g., 500.00" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status <span class="required">*</span></label>
                        <select name="status" required>
                            <option value="Upcoming">Upcoming</option>
                            <option value="Ongoing">Ongoing</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>

                    <button type="submit" class="login-btn">
                        ADD TOURNAMENT
                    </button>
                </form>
            </div>
        </div>

        <!-- EDIT TOURNAMENT MODAL -->
        <div id="editTournamentModal" class="login-modal">
            <div class="login-box register-box">
                <span class="close-btn" onclick="closeEditTournamentModal()">&times;</span>

                <h2>Edit Tournament</h2>
                <p class="modal-subtitle">
                    Update tournament schedule, capacity, fee, or status.
                </p>

                <p class="required-note">
                    <span class="required">*</span> Indicates required fields.
                </p>

                <form action="process_edit_tournament.php" method="POST">
                    <input type="hidden" id="editTournamentId" name="tournament_id">

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tournament Name <span class="required">*</span></label>
                            <input type="text" id="editTournamentName" name="tournament_name" required>
                        </div>

                        <div class="form-group">
                            <label>Court <span class="required">*</span></label>
                            <select id="editTournamentCourtId" name="court_id" required>
                                <option value="">-- Select Court --</option>
                                <?php
                                    $sql_edit_t_courts = "SELECT court_id, court_name FROM courts ORDER BY court_name ASC";
                                    $stmt_edit_t_courts = sqlsrv_query($conn, $sql_edit_t_courts);
                                    if ($stmt_edit_t_courts !== false) {
                                        while ($tc_row = sqlsrv_fetch_array($stmt_edit_t_courts, SQLSRV_FETCH_ASSOC)) {
                                            echo "<option value='".(int)$tc_row['court_id']."'>".htmlspecialchars($tc_row['court_name'], ENT_QUOTES, 'UTF-8')."</option>";
                                        }
                                    }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tournament Date <span class="required">*</span></label>
                            <input type="date" id="editTournamentDate" name="tournament_date" required>
                        </div>

                        <div class="form-group">
                            <label>Registration Deadline <span class="required">*</span></label>
                            <input type="date" id="editTournamentDeadline" name="registration_deadline" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Start Time <span class="required">*</span></label>
                            <input type="time" id="editTournamentStart" name="start_time" required>
                        </div>

                        <div class="form-group">
                            <label>End Time <span class="required">*</span></label>
                            <input type="time" id="editTournamentEnd" name="end_time" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Max Players <span class="required">*</span></label>
                            <input type="number" id="editTournamentMaxPlayers" name="max_players" min="2" required>
                        </div>

                        <div class="form-group">
                            <label>Registration Fee (₱) <span class="required">*</span></label>
                            <input type="number" step="0.01" id="editTournamentFee" name="registration_fee" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status <span class="required">*</span></label>
                        <select id="editTournamentStatus" name="status" required>
                            <option value="Upcoming">Upcoming</option>
                            <option value="Ongoing">Ongoing</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>

                    <button type="submit" class="login-btn">
                        SAVE CHANGES
                    </button>
                </form>
            </div>
        </div>

        <!-- DELETE TOURNAMENT MODAL -->
        <div id="deleteTournamentModal" class="login-modal">
            <div class="login-box" style="max-width:430px; text-align:center;">
                <span class="close-btn" onclick="closeDeleteTournamentModal()">&times;</span>

                <h2>Delete Tournament</h2>
                <p class="modal-subtitle">
                    Are you sure you want to delete this tournament?
                    <br>
                    This action cannot be undone.
                </p>

                <form action="delete_tournament.php" method="POST">
                    <input type="hidden" id="deleteTournamentId" name="tournament_id">

                    <div style="margin-top:30px; display:flex; justify-content:center; gap:15px;">
                        <button type="submit" class="btn-delete">
                            Delete
                        </button>

                        <button type="button" class="btn btn-secondary" onclick="closeDeleteTournamentModal()">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- FOOTER -->
        <?php include "footer.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="../js/login_modal.js"></script>
    </body>
</html>