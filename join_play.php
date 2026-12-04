<?php

session_start();

include "php/connection.php";

$current_page = "play";

$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

if ($search != "") {
    $sql = "SELECT *
            FROM open_play_sessions
            WHERE status = 'Available'
            AND (
                title LIKE ?
                OR court_name LIKE ?
            )
            ORDER BY play_date ASC, session_id ASC";

    $keyword = "%".$search."%";
    $params = array($keyword, $keyword);
    $stmt = sqlsrv_query($conn, $sql, $params);
} else {
    $sql = "SELECT *
            FROM open_play_sessions
            WHERE status = 'Available'
            ORDER BY play_date ASC, session_id ASC";

    $stmt = sqlsrv_query($conn, $sql);
}

if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

/**
 * Resolve a DateTimeImmutable from play_date if present,
 * otherwise compute the next matching date from play_day starting from a base date.
 */
function resolve_session_date($raw_date, string $play_day, DateTimeImmutable $base_date): DateTimeImmutable {
    if ($raw_date instanceof DateTimeInterface) {
        return DateTimeImmutable::createFromInterface($raw_date);
    }

    if (!empty($raw_date)) {
        $ts = strtotime((string)$raw_date);
        if ($ts !== false) {
            return (new DateTimeImmutable())->setTimestamp($ts);
        }
    }

    $day_map = [
        'sunday'    => 0,
        'monday'    => 1,
        'tuesday'   => 2,
        'wednesday' => 3,
        'thursday'  => 4,
        'friday'    => 5,
        'saturday'  => 6,
    ];

    $key = strtolower(trim($play_day));
    if (isset($day_map[$key])) {
        $target_dow = $day_map[$key];
        $current_dow = (int)$base_date->format('w');
        $days_ahead = ($target_dow - $current_dow + 7) % 7;
        return $base_date->modify("+{$days_ahead} days");
    }

    // Default fallback date when both play_date and play_day are missing
    return $base_date;
}

$base_session_date = new DateTimeImmutable('2026-12-04');

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Join Open Play | JZ Pickle Co.</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Your CSS -->
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <?php
            if (isset($_GET["join"])) {
                $class = "";
                $message = "";

                switch ($_GET["join"]) {
                    case "success":
                        $class = "success";
                        $message = "Successfully joined the Open Play session!";
                        break;

                    case "already":
                        $class = "warning";
                        $message = "You have already joined this session.";
                        break;

                    case "full":
                        $class = "warning";
                        $message = "This session is already full.";
                        break;

                    case "failed":
                        $class = "danger";
                        $message = "Unable to join the Open Play session.";
                        break;
                }

                if ($message != "") {
                    echo "<div class='container mt-4'>
                            <div class='alert alert-".$class." alert-dismissible fade show'>
                                ".$message."
                                <button
                                    type='button'
                                    class='btn-close'
                                    data-bs-dismiss='alert'>
                                </button>
                            </div>
                        </div>";
                }
            }
        ?>

        <!-- HERO -->
        <section class="profile-banner" id="join-open-play">
            <div class="container">
                <h1>JOIN OPEN PLAY</h1>
                <p>
                    Meet new players and join exciting pickleball sessions.
                </p>
            </div>
        </section>

        <!-- SEARCH -->
        <?php
            if (isset($_GET["join"])) {
                $class = "";
                $message = "";

                switch ($_GET["join"]) {
                    case "success":
                        $class = "success";
                        $message = "✓ Successfully joined the Open Play session!";
                        break;

                    case "already":
                        $class = "warning";
                        $message = "⚠ You have already joined this session.";
                        break;

                    case "full":
                        $class = "warning";
                        $message = "⚠ This session is already full.";
                        break;

                    case "failed":
                        $class = "danger";
                        $message = "✕ Unable to join the Open Play session.";
                        break;
                }

                echo "<div class='join-message join-".$class."'>
                        ".$message."
                    </div>";
            }
        ?>

        <section class="play-search" id="search">
            <div class="container">
                <h2 class="play-search-title">
                    Find an Open Play Session
                </h2>
                <p class="play-search-subtitle">
                    Search available pickleball sessions across Cavite.
                </p>

                <form method="GET" action="">
                    <div class="search-box">
                        <input
                            type="text"
                            name="search"
                            placeholder="Search session title or court..."
                            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search'], ENT_QUOTES, 'UTF-8') : ''; ?>">

                        <button type="submit" class="btn">
                            SEARCH
                        </button>

                        <a href="join_play.php" class="btn-reset">
                            RESET
                        </a>
                    </div>
                </form>

                <div class="play-grid">
                    <?php
                        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                            $session_id = (int)$row['session_id'];
                            $title = htmlspecialchars((string)$row['title'], ENT_QUOTES, 'UTF-8');
                            $court_name = htmlspecialchars((string)$row['court_name'], ENT_QUOTES, 'UTF-8');
                            $play_day = trim((string)($row['play_day'] ?? ''));
                            $start_time = ($row['start_time'] instanceof DateTimeInterface)
                                ? $row['start_time']->format('h:i A')
                                : date('h:i A', strtotime((string)$row['start_time']));
                            $end_time = ($row['end_time'] instanceof DateTimeInterface)
                                ? $row['end_time']->format('h:i A')
                                : date('h:i A', strtotime((string)$row['end_time']));
                            $skill_level = htmlspecialchars((string)$row['skill_level'], ENT_QUOTES, 'UTF-8');
                            $max_players = (int)$row['max_players'];

                            $resolved_date = resolve_session_date($row['play_date'] ?? null, $play_day, $base_session_date);
                            $date_display = $resolved_date->format('l, F j, Y');
                            $safe_date_display = htmlspecialchars($date_display, ENT_QUOTES, 'UTF-8');

                            $count_sql = "SELECT COUNT(*) AS total_players
                                          FROM open_play_players
                                          WHERE open_play_id = ?
                                          AND status = 'Joined'";

                            $count_params = array($session_id);
                            $count_stmt = sqlsrv_query($conn, $count_sql, $count_params);
                            if ($count_stmt == false)
                                die(print_r(sqlsrv_errors(), true));

                            $count_row = sqlsrv_fetch_array($count_stmt, SQLSRV_FETCH_ASSOC);
                            $players = (int)$count_row['total_players'];

                            echo "<div class='play-card'>
                                    <h3>".$title."</h3>
                                    <p>📍 ".$court_name."</p>
                                    <p>📅 ".$safe_date_display."</p>
                                    <p>🕒 ".$start_time." - ".$end_time."</p>
                                    <p>👥 ".$skill_level."</p>
                                    <p>👤 ".$players." / ".$max_players." Players Joined</p>";

                            if (isset($_SESSION['user_id'])) {
                                echo "<a href='php/process_join_play.php?id=".$session_id."' class='btn'>JOIN SESSION</a>";
                            } else {
                                echo "<a href='#' onclick='openLoginModal()' class='btn'>LOGIN TO JOIN</a>";
                            }

                            echo "</div>";
                        }
                    ?>
                </div>
            </div>
        </section>

        <br>

        <!-- FOOTER -->
        <footer>
            <div class="container">
                <div class="copyright">
                    © 2027 JZ Pickle Co. All Rights Reserved.
                </div>
            </div>
        </footer>

        <?php include "php/login_modal.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/login_modal.js"></script>
        <script src="js/navbar.js"></script>
        <script>
            if (window.location.search) {
                const searchSection = document.getElementById("search");

                if (searchSection) {
                    searchSection.scrollIntoView({
                        behavior: "smooth"
                    });
                }
            }
        </script>
        <script>
            if (window.location.hash) {
                document.querySelector(window.location.hash)
                .scrollIntoView({
                    behavior: "smooth"
                });
            }
        </script>
    </body>
</html>