<?php

session_start();

include "php/connection.php";

$current_page = "";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$today = date('Y-m-d');

// FETCH USER PROFILE PICTURE FROM DATABASE
$user_pic_sql = "SELECT profile_picture FROM users WHERE user_id = ?";
$user_pic_stmt = sqlsrv_query($conn, $user_pic_sql, array($user_id));
$db_profile_picture = '';
if ($user_pic_stmt !== false && ($u_row = sqlsrv_fetch_array($user_pic_stmt, SQLSRV_FETCH_ASSOC))) {
    $db_profile_picture = trim((string)($u_row['profile_picture'] ?? ''));
    if ($db_profile_picture !== '') {
        $_SESSION['profile_picture'] = $db_profile_picture;
    }
}
$profile_picture = $db_profile_picture !== '' ? $db_profile_picture : trim((string)($_SESSION['profile_picture'] ?? ''));
$full_display_name = trim((string)($_SESSION['first_name'] ?? '') . ' ' . (string)($_SESSION['last_name'] ?? ''));
$avatar_initial = strtoupper(substr($full_display_name !== '' ? $full_display_name : 'P', 0, 1));

$sql = "SELECT
            bookings.booking_id,
            bookings.court_id,
            bookings.booking_date,
            bookings.start_time,
            bookings.end_time,
            bookings.duration,
            bookings.booking_status,
            bookings.total_price,
            courts.court_name,
            courts.location
        FROM bookings
        LEFT JOIN courts
        ON bookings.court_id = courts.court_id
        WHERE bookings.user_id = ?
        ORDER BY bookings.booking_date DESC, bookings.start_time DESC";

$params = array($user_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

// BOOKING SUMMARY COUNT
$summary_sql = "SELECT
                COUNT(*) AS total_bookings,

                SUM(CASE
                    WHEN booking_status = 'Pending'
                    THEN 1 ELSE 0 END) AS pending,

                SUM(CASE
                    WHEN booking_status = 'Confirmed'
                    THEN 1 ELSE 0 END) AS confirmed,

                SUM(CASE
                    WHEN booking_status = 'Completed'
                    THEN 1 ELSE 0 END) AS completed,

                SUM(CASE
                    WHEN booking_status = 'Cancelled'
                    THEN 1 ELSE 0 END) AS cancelled

                FROM bookings
                WHERE user_id = ?";

$summary_params = array($user_id);

$summary_stmt = sqlsrv_query($conn, $summary_sql, $summary_params);
if ($summary_stmt == false)
    die(print_r(sqlsrv_errors(), true));

$summary = sqlsrv_fetch_array($summary_stmt, SQLSRV_FETCH_ASSOC);

// TOURNAMENT REGISTRATIONS (DATABASE + SESSION DEFAULT TOURNAMENTS)
$my_registrations = array();

$reg_sql = "SELECT
                tr.registration_id,
                t.tournament_name,
                t.tournament_date,
                t.registration_fee,
                t.status AS tournament_status,
                c.court_name
            FROM tournament_registrations tr
            INNER JOIN tournaments t
                ON tr.tournament_id = t.tournament_id
            LEFT JOIN courts c
                ON t.court_id = c.court_id
            WHERE tr.user_id = ?
            ORDER BY t.tournament_date DESC";

$reg_stmt = sqlsrv_query($conn, $reg_sql, array($user_id));
if ($reg_stmt !== false) {
    while ($r_row = sqlsrv_fetch_array($reg_stmt, SQLSRV_FETCH_ASSOC)) {
        $raw_tdate = $r_row['tournament_date'] ?? '';
        $tdate_str = ($raw_tdate instanceof DateTimeInterface)
            ? $raw_tdate->format('Y-m-d')
            : (!empty($raw_tdate) ? date('Y-m-d', strtotime((string)$raw_tdate)) : '');

        $t_status = trim((string)($r_row['tournament_status'] ?? 'Confirmed'));
        $status_map = strtolower($t_status);

        // Automatically mark as Completed if the tournament date is already in the past
        if ($tdate_str !== '' && $tdate_str < $today && $status_map !== 'cancelled') {
            $t_status = 'Completed';
            $status_map = 'completed';
        } elseif ($status_map === 'upcoming' || $status_map === 'registered') {
            $t_status = 'Registered';
            $status_map = 'confirmed';
        } elseif ($status_map !== 'pending' && $status_map !== 'confirmed' && $status_map !== 'completed' && $status_map !== 'cancelled') {
            $status_map = 'confirmed';
        }

        $my_registrations[] = array(
            'registration_id' => (int)$r_row['registration_id'],
            'default_key' => '',
            'name' => (string)($r_row['tournament_name'] ?? 'Tournament'),
            'venue' => (string)($r_row['court_name'] ?? 'TBA'),
            'date' => ($tdate_str !== '' ? $tdate_str : 'TBA'),
            'fee' => '₱' . number_format((float)($r_row['registration_fee'] ?? 0), 2),
            'status_label' => $t_status,
            'status_class' => $status_map
        );
    }
}

if (!empty($_SESSION['registered_default_tournaments'][$user_id])) {
    $default_catalog = array(
        'cavite classic doubles' => array(
            'name' => 'Cavite Classic Doubles',
            'venue' => 'The Pickle Yard, Dasmarinas',
            'date' => '2026-06-18',
            'fee' => '₱550.00'
        ),
        'dasma smash invitational' => array(
            'name' => 'Dasma Smash Invitational',
            'venue' => 'Positive Ground Pickleball',
            'date' => '2026-08-22',
            'fee' => '₱700.00'
        ),
        'jz year-end grand slam' => array(
            'name' => 'JZ Year-End Grand Slam',
            'venue' => 'Pickle 211, Dasmarinas',
            'date' => '2026-11-14',
            'fee' => '₱850.00'
        )
    );

    foreach ($_SESSION['registered_default_tournaments'][$user_id] as $reg_key) {
        if (isset($default_catalog[$reg_key])) {
            $entry = $default_catalog[$reg_key];
            $is_past = ($entry['date'] < $today);

            $entry['registration_id'] = 0;
            $entry['default_key'] = $reg_key;
            $entry['status_label'] = $is_past ? 'Completed' : 'Registered';
            $entry['status_class'] = $is_past ? 'completed' : 'confirmed';
            $my_registrations[] = $entry;
        }
    }
}

// OPEN PLAY JOINED SESSIONS (MATCHING open_play_players & open_play_sessions)
$my_open_play = array();

$play_sql = "SELECT
                opp.open_play_id,
                opp.status AS join_status,
                ops.title,
                ops.court_name,
                ops.play_day,
                ops.play_date,
                ops.start_time,
                ops.end_time,
                ops.skill_level
            FROM open_play_players opp
            INNER JOIN open_play_sessions ops
                ON opp.open_play_id = ops.session_id
            WHERE opp.user_id = ?
            ORDER BY ops.play_date DESC";

$play_stmt = sqlsrv_query($conn, $play_sql, array($user_id));
if ($play_stmt !== false) {
    while ($p_row = sqlsrv_fetch_array($play_stmt, SQLSRV_FETCH_ASSOC)) {
        $raw_pdate = $p_row['play_date'] ?? '';
        $pdate_str = ($raw_pdate instanceof DateTimeInterface)
            ? $raw_pdate->format('Y-m-d')
            : (!empty($raw_pdate) ? date('Y-m-d', strtotime((string)$raw_pdate)) : '');

        $play_day = trim((string)($p_row['play_day'] ?? ''));
        $schedule_date = ($pdate_str !== '' && $play_day !== '')
            ? ($play_day . ' (' . $pdate_str . ')')
            : ($pdate_str !== '' ? $pdate_str : ($play_day !== '' ? $play_day : 'TBA'));

        $raw_start = $p_row['start_time'] ?? '';
        $start_str = ($raw_start instanceof DateTimeInterface)
            ? $raw_start->format('h:i A')
            : (!empty($raw_start) ? date('h:i A', strtotime((string)$raw_start)) : '');

        $raw_end = $p_row['end_time'] ?? '';
        $end_str = ($raw_end instanceof DateTimeInterface)
            ? $raw_end->format('h:i A')
            : (!empty($raw_end) ? date('h:i A', strtotime((string)$raw_end)) : '');

        $time_range = ($start_str !== '' && $end_str !== '')
            ? ($start_str . ' - ' . $end_str)
            : ($start_str !== '' ? $start_str : 'TBA');

        $j_status = trim((string)($p_row['join_status'] ?? 'Joined'));
        $s_map = strtolower($j_status);

        // Automatically mark as Completed if play_date is already in the past
        if ($pdate_str !== '' && $pdate_str < $today && $s_map !== 'cancelled') {
            $j_status = 'Completed';
            $s_map = 'completed';
        } elseif ($s_map === 'joined' || $s_map === 'confirmed' || $s_map === 'available') {
            $s_map = 'confirmed';
        } elseif ($s_map !== 'pending' && $s_map !== 'completed' && $s_map !== 'cancelled') {
            $s_map = 'confirmed';
        }

        $my_open_play[] = array(
            'open_play_id' => (int)$p_row['open_play_id'],
            'title' => (string)($p_row['title'] ?? 'Open Play Session'),
            'court' => (string)($p_row['court_name'] ?? 'TBA'),
            'date' => $schedule_date,
            'time' => $time_range,
            'skill' => (string)($p_row['skill_level'] ?? 'All Levels'),
            'status_label' => $j_status,
            'status_class' => $s_map
        );
    }
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Profile | JZ Pickle Co.</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Your CSS -->
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <!-- PROFILE BANNER -->
        <section class="profile-banner">
            <div class="container">
                <h1>MY PROFILE</h1>
                <p>
                    Manage your account, bookings, registrations, and open play sessions.
                </p>
            </div>
        </section>

        <!-- PROFILE SECTION -->
        <section class="profile-section">
            <div class="container">
                <div class="row g-4 mb-4">
                    <!-- ACCOUNT INFORMATION -->
                    <div class="col-lg-6">
                        <div class="profile-info-card h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h2 class="profile-card-heading">Account Information</h2>

                                <div class="d-flex align-items-center gap-4 mb-4">
                                    <?php if ($profile_picture !== '' && file_exists(__DIR__ . '/' . $profile_picture)): ?>
                                        <img
                                            src="<?php echo htmlspecialchars($profile_picture, ENT_QUOTES, 'UTF-8'); ?>"
                                            alt="<?php echo htmlspecialchars($full_display_name, ENT_QUOTES, 'UTF-8'); ?>"
                                            style="width: 136px; height: 136px; border-radius: 50%; object-fit: cover; border: 4px solid #14532d; flex-shrink: 0;">
                                    <?php else: ?>
                                        <div style="width: 136px; height: 136px; border-radius: 50%; background: #dcfce7; color: #14532d; font-size: 44px; font-weight: 800; display: flex; align-items: center; justify-content: center; border: 4px solid #14532d; flex-shrink: 0;">
                                            <?php echo htmlspecialchars($avatar_initial, ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    <?php endif; ?>

                                    <div>
                                        <h3 class="mb-1" style="color: #032d0b; font-weight: 800; font-size: 24px;">
                                            <?php echo htmlspecialchars($full_display_name, ENT_QUOTES, 'UTF-8'); ?>
                                        </h3>
                                        <div class="text-muted" style="font-size: 15px;">
                                            @<?php echo htmlspecialchars((string)$_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-list">
                                    <div class="info-row">
                                        <span class="info-label">First Name</span>
                                        <span class="info-value"><?php echo htmlspecialchars((string)$_SESSION['first_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Last Name</span>
                                        <span class="info-value"><?php echo htmlspecialchars((string)$_SESSION['last_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Username</span>
                                        <span class="info-value"><?php echo htmlspecialchars((string)$_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Email</span>
                                        <span class="info-value"><?php echo htmlspecialchars((string)$_SESSION['email'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Contact Number</span>
                                        <span class="info-value"><?php echo htmlspecialchars((string)$_SESSION['contact_number'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">City</span>
                                        <span class="info-value"><?php echo htmlspecialchars((string)($_SESSION['city'] ?? 'N/A'), ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Province</span>
                                        <span class="info-value"><?php echo htmlspecialchars((string)($_SESSION['province'] ?? 'N/A'), ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <a href="#" class="edit-profile-btn d-inline-block text-decoration-none" onclick="openEditProfileModal(); return false;">
                                    Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- BOOKING SUMMARY -->
                    <div class="col-lg-6">
                        <div class="profile-info-card h-100">
                            <h2 class="profile-card-heading">Booking Summary</h2>

                            <div class="summary-grid">
                                <div class="summary-tile summary-total">
                                    <span class="summary-count"><?php echo (int)($summary['total_bookings'] ?? 0); ?></span>
                                    <span class="summary-label">Total Bookings</span>
                                </div>

                                <div class="summary-tile summary-pending">
                                    <span class="summary-count"><?php echo (int)($summary['pending'] ?? 0); ?></span>
                                    <span class="summary-label">Pending</span>
                                </div>

                                <div class="summary-tile summary-confirmed">
                                    <span class="summary-count"><?php echo (int)($summary['confirmed'] ?? 0); ?></span>
                                    <span class="summary-label">Confirmed</span>
                                </div>

                                <div class="summary-tile summary-completed">
                                    <span class="summary-count"><?php echo (int)($summary['completed'] ?? 0); ?></span>
                                    <span class="summary-label">Completed</span>
                                </div>

                                <div class="summary-tile summary-cancelled">
                                    <span class="summary-count"><?php echo (int)($summary['cancelled'] ?? 0); ?></span>
                                    <span class="summary-label">Cancelled</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                    if (isset($_GET['booking']) && $_GET['booking'] == "success") {
                        echo "<div class='success-message'>Booking Successful!</div>";
                    }
                ?>

                <!-- MY BOOKINGS -->
                <div class="bookings-section-card" id="my-bookings">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <h2 class="booking-title mb-0">My Bookings</h2>
                        <a href="courts.php#search" class="edit-profile-btn text-decoration-none">
                            Book Court
                        </a>
                    </div>

                    <?php
                        if (sqlsrv_has_rows($stmt)) {
                            echo "<div class='bookings-grid'>";

                            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                                $booking_id = (int)$row['booking_id'];
                                $raw_court_name = trim((string)($row['court_name'] ?? ''));
                                $raw_location = trim((string)($row['location'] ?? ''));

                                $court_label = $raw_court_name !== '' ? $raw_court_name : ('Court ' . (int)($row['court_id'] ?? 0));
                                $court_name = htmlspecialchars($court_label, ENT_QUOTES, 'UTF-8');
                                $court_location = htmlspecialchars($raw_location, ENT_QUOTES, 'UTF-8');

                                $booking_date = $row['booking_date']->format('Y-m-d');
                                $start_time = $row['start_time']->format('h:i A');
                                $end_time = $row['end_time']->format('h:i A');
                                $duration = (int)$row['duration'];
                                $duration_label = $duration === 1 ? "1 hour" : $duration." hours";
                                $total_price = number_format((float)$row['total_price'], 2);
                                $booking_status = htmlspecialchars($row['booking_status'], ENT_QUOTES, 'UTF-8');
                                $status_class = strtolower($booking_status);

                                echo "<div class='booking-card ".$status_class."'>
                                        <h3>".$court_name."</h3>"
                                        . ($court_location !== '' ? "<p><strong>Venue / Location:</strong> ".$court_location."</p>" : "") .
                                        "<p><strong>Date:</strong> ".$booking_date."</p>
                                        <p><strong>Time:</strong> ".$start_time." - ".$end_time."</p>
                                        <p><strong>Duration:</strong> ".$duration_label."</p>
                                        <p><strong>Price:</strong> ₱".$total_price."</p>
                                        <p><strong>Status:</strong> <span class='status ".$status_class."'>".$booking_status."</span></p>";

                                if ($row['booking_status'] == "Pending") {
                                    echo "<form action='php/cancel_booking.php' method='POST'>
                                            <input
                                                type='hidden'
                                                name='booking_id'
                                                value='".$booking_id."'>
                                            <button type='submit' class='cancel-btn'>CANCEL BOOKING</button>
                                        </form>";
                                }

                                echo "</div>";
                            }

                            echo "</div>";
                        } else {
                            echo "<p class='no-bookings'>No bookings yet.</p>";
                        }
                    ?>
                </div>

                <!-- MY REGISTRATIONS -->
                <div class="bookings-section-card mt-4" id="my-registrations">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <h2 class="booking-title mb-0">My Registrations</h2>
                        <a href="tournaments.php#upcoming-tournaments" class="edit-profile-btn text-decoration-none">
                            Join Tournament
                        </a>
                    </div>

                    <?php
                        if (isset($_GET['reg_cancel']) && $_GET['reg_cancel'] === 'success') {
                            echo "<div class='success-message'>Tournament registration cancelled.</div>";
                        }
                    ?>

                    <?php if (!empty($my_registrations)): ?>
                        <div class="bookings-grid">
                            <?php foreach ($my_registrations as $reg): ?>
                                <?php
                                    $reg_id = (int)($reg['registration_id'] ?? 0);
                                    $reg_default_key = htmlspecialchars((string)($reg['default_key'] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $reg_name = htmlspecialchars($reg['name'], ENT_QUOTES, 'UTF-8');
                                    $reg_venue = htmlspecialchars($reg['venue'], ENT_QUOTES, 'UTF-8');
                                    $reg_date = htmlspecialchars($reg['date'], ENT_QUOTES, 'UTF-8');
                                    $reg_fee = htmlspecialchars($reg['fee'], ENT_QUOTES, 'UTF-8');
                                    $reg_status_label = htmlspecialchars($reg['status_label'], ENT_QUOTES, 'UTF-8');
                                    $reg_status_class = htmlspecialchars($reg['status_class'], ENT_QUOTES, 'UTF-8');
                                ?>
                                <div class="booking-card <?php echo $reg_status_class; ?>">
                                    <h3><?php echo $reg_name; ?></h3>
                                    <p><strong>Venue:</strong> <?php echo $reg_venue; ?></p>
                                    <p><strong>Date:</strong> <?php echo $reg_date; ?></p>
                                    <p><strong>Entry Fee:</strong> <?php echo $reg_fee; ?></p>
                                    <p><strong>Status:</strong> <span class="status <?php echo $reg_status_class; ?>"><?php echo $reg_status_label; ?></span></p>

                                    <?php if ($reg_status_class !== 'cancelled' && $reg_status_class !== 'completed'): ?>
                                        <form action="php/cancel_registration.php" method="POST">
                                            <input type="hidden" name="registration_id" value="<?php echo $reg_id; ?>">
                                            <input type="hidden" name="default_key" value="<?php echo $reg_default_key; ?>">
                                            <button type="submit" class="cancel-btn">CANCEL REGISTRATION</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="no-bookings">No tournament registrations yet.</p>
                    <?php endif; ?>
                </div>

                <!-- MY OPEN PLAY SESSIONS -->
                <div class="bookings-section-card mt-4" id="my-open-play">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <h2 class="booking-title mb-0">My Open Play Sessions</h2>
                        <a href="join_play.php" class="edit-profile-btn text-decoration-none">
                            Join Open Play
                        </a>
                    </div>

                    <?php
                        if (isset($_GET['play_cancel']) && $_GET['play_cancel'] === 'success') {
                            echo "<div class='success-message'>Open play session cancelled.</div>";
                        }
                    ?>

                    <?php if (!empty($my_open_play)): ?>
                        <div class="bookings-grid">
                            <?php foreach ($my_open_play as $session): ?>
                                <?php
                                    $open_play_id = (int)$session['open_play_id'];
                                    $s_title = htmlspecialchars($session['title'], ENT_QUOTES, 'UTF-8');
                                    $s_court = htmlspecialchars($session['court'], ENT_QUOTES, 'UTF-8');
                                    $s_date = htmlspecialchars($session['date'], ENT_QUOTES, 'UTF-8');
                                    $s_time = htmlspecialchars($session['time'], ENT_QUOTES, 'UTF-8');
                                    $s_skill = htmlspecialchars($session['skill'], ENT_QUOTES, 'UTF-8');
                                    $s_status_label = htmlspecialchars($session['status_label'], ENT_QUOTES, 'UTF-8');
                                    $s_status_class = htmlspecialchars($session['status_class'], ENT_QUOTES, 'UTF-8');
                                ?>
                                <div class="booking-card <?php echo $s_status_class; ?>">
                                    <h3><?php echo $s_title; ?></h3>
                                    <p><strong>Court:</strong> <?php echo $s_court; ?></p>
                                    <p><strong>Schedule:</strong> <?php echo $s_date; ?></p>
                                    <p><strong>Time:</strong> <?php echo $s_time; ?></p>
                                    <p><strong>Skill Level:</strong> <?php echo $s_skill; ?></p>
                                    <p><strong>Status:</strong> <span class="status <?php echo $s_status_class; ?>"><?php echo $s_status_label; ?></span></p>

                                    <?php if ($s_status_class !== 'cancelled' && $s_status_class !== 'completed'): ?>
                                        <form action="php/leave_open_play.php" method="POST">
                                            <input type="hidden" name="open_play_id" value="<?php echo $open_play_id; ?>">
                                            <button type="submit" class="cancel-btn">LEAVE SESSION</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="no-bookings">No open play sessions joined yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer>
            <div class="container">
                <div class="copyright">
                    © 2027 JZ Pickle Co. All Rights Reserved.
                </div>
            </div>
        </footer>

        <?php include "php/login_modal.php"; ?>
        <?php include "php/edit_profile_modal.php"; ?>

        <script>
            window.addEventListener("load", function () {
                <?php
                    if (isset($_GET["update_error"]) || isset($_GET["update_success"])) {
                        echo "openEditProfileModal();";
                    }
                ?>
            });
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/login_modal.js"></script>
        <script src="js/navbar.js"></script>
    </body>
</html>