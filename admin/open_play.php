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

$sql = "SELECT *
        FROM open_play_sessions
        WHERE title LIKE ?
           OR court_name LIKE ?
           OR skill_level LIKE ?
           OR status LIKE ?
        ORDER BY play_date ASC";

$params = array(
    "%".$search."%",
    "%".$search."%",
    "%".$search."%",
    "%".$search."%"
);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false) {
    die(print_r(sqlsrv_errors(), true));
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
                    <h1>OPEN PLAY MANAGEMENT</h1>
                    <p>
                        Manage all Open Play sessions.
                    </p>
                </div>
            </section>

            <div class="container">
                <div class="d-flex flex-row flex-wrap align-items-center gap-2 mb-4">
                    <div class="search-box search-box-left m-0" style="width: auto;">
                        <form method="GET" action="open_play.php">
                            <input
                                type="text"
                                name="search"
                                class="search-input"
                                placeholder="Search session..."
                                value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">

                            <button type="submit" class="btn">
                                Search
                            </button>

                            <a href="open_play.php" class="btn-reset">
                                Reset
                            </a>

                            <button type="button" class="btn-submit" onclick="openAddSessionModal()">
                                + Add Session
                            </button>
                        </form>
                    </div>
                </div>

                <div class="table-container">
                    <table class="admin-table">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Court</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Skill</th>
                            <th>Players</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                        <?php
                            if (sqlsrv_has_rows($stmt)) {
                                while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                                    $session_id = (int)$row['session_id'];
                                    $title = htmlspecialchars((string)$row['title'], ENT_QUOTES, "UTF-8");
                                    $court_name = htmlspecialchars((string)$row['court_name'], ENT_QUOTES, "UTF-8");
                                    $play_date = isset($row['play_date']) && $row['play_date'] ? $row['play_date']->format('Y-m-d') : "";
                                    $start_time = isset($row['start_time']) && $row['start_time'] ? $row['start_time']->format('h:i A') : "";
                                    $end_time = isset($row['end_time']) && $row['end_time'] ? $row['end_time']->format('h:i A') : "";
                                    $start_24 = isset($row['start_time']) && $row['start_time'] ? $row['start_time']->format('H:i') : "";
                                    $end_24 = isset($row['end_time']) && $row['end_time'] ? $row['end_time']->format('H:i') : "";
                                    $time_range = trim($start_time." - ".$end_time, " -");
                                    $skill_level = htmlspecialchars((string)$row['skill_level'], ENT_QUOTES, "UTF-8");
                                    $max_players_val = (int)$row['max_players'];
                                    $status = htmlspecialchars((string)$row['status'], ENT_QUOTES, "UTF-8");

                                    // Count joined players for this session
                                    $count_sql = "SELECT COUNT(*) AS total_players
                                                  FROM open_play_players
                                                  WHERE open_play_id = ?
                                                    AND status = 'Joined'";
                                    $count_stmt = sqlsrv_query($conn, $count_sql, array($session_id));
                                    $joined_players = 0;
                                    if ($count_stmt !== false && ($c_row = sqlsrv_fetch_array($count_stmt, SQLSRV_FETCH_ASSOC))) {
                                        $joined_players = (int)$c_row['total_players'];
                                    }

                                    $players_link = "<a href='manage_open_play.php?id=".$session_id."' title='View session players' style='font-weight: 800; color: #032d0b; text-decoration: underline;'>".$joined_players." / ".$max_players_val."</a>";

                                    if ($row['status'] == "Available") {
                                        $status_badge = "<span class='status-available'>Available</span>";
                                    } elseif ($row['status'] == "Full") {
                                        $status_badge = "<span class='status-unavailable'>Full</span>";
                                    } else {
                                        $status_badge = "<span class='status-pending'>".$status."</span>";
                                    }

                                    echo "<tr>
                                            <td>".$session_id."</td>
                                            <td>".$title."</td>
                                            <td>".$court_name."</td>
                                            <td>".$play_date."</td>
                                            <td>".$time_range."</td>
                                            <td>".$skill_level."</td>
                                            <td>".$players_link."</td>
                                            <td>".$status_badge."</td>
                                            <td>
                                                <button type='button' class='btn-confirm'
                                                    data-id='".$session_id."'
                                                    data-title='".$title."'
                                                    data-court='".$court_name."'
                                                    data-date='".$play_date."'
                                                    data-skill='".$skill_level."'
                                                    data-start='".$start_24."'
                                                    data-end='".$end_24."'
                                                    data-max-players='".$max_players_val."'
                                                    data-status='".$status."'
                                                    onclick='openEditSessionModal(this)'>Edit</button>
                                                <button
                                                    type='button'
                                                    class='btn-cancel'
                                                    onclick='openDeleteModal(".$session_id.")'>
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='9' style='text-align:center;'>
                                            No Open Play sessions found.
                                        </td>
                                    </tr>";
                            }
                        ?>
                    </table>
                </div>
            </div>
        </section>

        <!-- ADD SESSION MODAL -->
        <div id="addSessionModal" class="login-modal">
            <div class="login-box register-box">
                <span class="close-btn" onclick="closeAddSessionModal()">&times;</span>

                <h2>Add Open Play Session</h2>
                <p class="modal-subtitle">
                    Create a new open play session for players to join.
                </p>

                <p class="required-note">
                    <span class="required">*</span> Indicates required fields.
                </p>

                <form action="process_add_open_play.php" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Session Title <span class="required">*</span></label>
                            <input type="text" name="title" placeholder="e.g., Friday Night Open Play" required>
                        </div>

                        <div class="form-group">
                            <label>Court Name <span class="required">*</span></label>
                            <select name="court_name" required>
                                <option value="">-- Select Court --</option>
                                <?php
                                    $sql_op_courts = "SELECT court_name FROM courts ORDER BY court_name ASC";
                                    $stmt_op_courts = sqlsrv_query($conn, $sql_op_courts);
                                    if ($stmt_op_courts !== false) {
                                        while ($op_row = sqlsrv_fetch_array($stmt_op_courts, SQLSRV_FETCH_ASSOC)) {
                                            $c_name = htmlspecialchars($op_row['court_name'], ENT_QUOTES, 'UTF-8');
                                            echo "<option value='".$c_name."'>".$c_name."</option>";
                                        }
                                    }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Play Date <span class="required">*</span></label>
                            <input type="date" name="play_date" required>
                        </div>

                        <div class="form-group">
                            <label>Skill Level <span class="required">*</span></label>
                            <select name="skill_level" required>
                                <option value="All Levels">All Levels</option>
                                <option value="Beginner">Beginner</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Advanced">Advanced</option>
                            </select>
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
                            <input type="number" name="max_players" min="2" placeholder="e.g., 16" required>
                        </div>

                        <div class="form-group">
                            <label>Status <span class="required">*</span></label>
                            <select name="status" required>
                                <option value="Available">Available</option>
                                <option value="Full">Full</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="login-btn">
                        ADD SESSION
                    </button>
                </form>
            </div>
        </div>

        <!-- EDIT SESSION MODAL -->
        <div id="editSessionModal" class="login-modal">
            <div class="login-box register-box">
                <span class="close-btn" onclick="closeEditSessionModal()">&times;</span>

                <h2>Edit Open Play Session</h2>
                <p class="modal-subtitle">
                    Update session schedule, skill level, capacity, or status.
                </p>

                <p class="required-note">
                    <span class="required">*</span> Indicates required fields.
                </p>

                <form action="process_edit_open_play.php" method="POST">
                    <input type="hidden" id="editSessionId" name="session_id">

                    <div class="form-row">
                        <div class="form-group">
                            <label>Session Title <span class="required">*</span></label>
                            <input type="text" id="editSessionTitle" name="title" required>
                        </div>

                        <div class="form-group">
                            <label>Court Name <span class="required">*</span></label>
                            <select id="editSessionCourt" name="court_name" required>
                                <option value="">-- Select Court --</option>
                                <?php
                                    $sql_edit_op_courts = "SELECT court_name FROM courts ORDER BY court_name ASC";
                                    $stmt_edit_op_courts = sqlsrv_query($conn, $sql_edit_op_courts);
                                    if ($stmt_edit_op_courts !== false) {
                                        while ($eop_row = sqlsrv_fetch_array($stmt_edit_op_courts, SQLSRV_FETCH_ASSOC)) {
                                            $ec_name = htmlspecialchars($eop_row['court_name'], ENT_QUOTES, 'UTF-8');
                                            echo "<option value='".$ec_name."'>".$ec_name."</option>";
                                        }
                                    }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Play Date <span class="required">*</span></label>
                            <input type="date" id="editSessionDate" name="play_date" required>
                        </div>

                        <div class="form-group">
                            <label>Skill Level <span class="required">*</span></label>
                            <select id="editSessionSkill" name="skill_level" required>
                                <option value="All Levels">All Levels</option>
                                <option value="Beginner">Beginner</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Advanced">Advanced</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Start Time <span class="required">*</span></label>
                            <input type="time" id="editSessionStart" name="start_time" required>
                        </div>

                        <div class="form-group">
                            <label>End Time <span class="required">*</span></label>
                            <input type="time" id="editSessionEnd" name="end_time" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Max Players <span class="required">*</span></label>
                            <input type="number" id="editSessionMaxPlayers" name="max_players" min="2" required>
                        </div>

                        <div class="form-group">
                            <label>Status <span class="required">*</span></label>
                            <select id="editSessionStatus" name="status" required>
                                <option value="Available">Available</option>
                                <option value="Full">Full</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="login-btn">
                        SAVE CHANGES
                    </button>
                </form>
            </div>
        </div>

        <!-- DELETE OPEN PLAY MODAL -->
        <div id="deleteOpenPlayModal" class="login-modal">
            <div class="login-box" style="max-width:430px; text-align:center;">
                <span class="close-btn" onclick="closeDeleteModal()">&times;</span>

                <h2>Delete Open Play</h2>
                <p class="modal-subtitle">
                    Are you sure you want to delete this open play session?
                    <br>
                    This action cannot be undone.
                </p>

                <form action="delete_open_play.php" method="POST">
                    <input
                        type="hidden"
                        id="deleteOpenPlayId"
                        name="open_play_id">

                    <div style="margin-top:30px; display:flex; justify-content:center; gap:15px;">
                        <button type="submit" class="btn-delete">
                            Delete
                        </button>

                        <button
                            type="button"
                            class="btn btn-secondary"
                            onclick="closeDeleteModal()">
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