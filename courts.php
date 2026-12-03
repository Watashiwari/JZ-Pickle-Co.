<?php

session_start();

include "php/connection.php";

$current_page = "courts";

$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "SELECT *
        FROM courts
        WHERE
            court_name LIKE ?
            OR location LIKE ?
        ORDER BY court_name";

$params = array(
    "%".$search."%",
    "%".$search."%"
);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

// Fetch active bookings grouped by court_id so the popup modal can mark taken slots Unavailable
$booked_by_court = array();
$slots_sql = "SELECT court_id, booking_date, start_time, end_time
              FROM bookings
              WHERE booking_status <> 'Cancelled'";
$slots_stmt = sqlsrv_query($conn, $slots_sql);

if ($slots_stmt !== false) {
    while ($b_row = sqlsrv_fetch_array($slots_stmt, SQLSRV_FETCH_ASSOC)) {
        $c_id = (int)($b_row['court_id'] ?? 0);
        if ($c_id <= 0) continue;

        $raw_date = $b_row['booking_date'] ?? '';
        $date_str = ($raw_date instanceof DateTimeInterface)
            ? $raw_date->format('Y-m-d')
            : (!empty($raw_date) ? date('Y-m-d', strtotime((string)$raw_date)) : '');

        $st = ($b_row['start_time'] instanceof DateTimeInterface)
            ? $b_row['start_time']->format('H:i:s')
            : (!empty($b_row['start_time']) ? date('H:i:s', strtotime((string)$b_row['start_time'])) : '');

        $et = ($b_row['end_time'] instanceof DateTimeInterface)
            ? $b_row['end_time']->format('H:i:s')
            : (!empty($b_row['end_time']) ? date('H:i:s', strtotime((string)$b_row['end_time'])) : '');

        $time_str = '';
        if ($st === '08:00:00' && $et === '09:00:00') {
            $time_str = '8:00 AM - 9:00 AM';
        } elseif ($st === '10:00:00' && $et === '11:00:00') {
            $time_str = '10:00 AM - 11:00 AM';
        } elseif ($st === '14:00:00' && $et === '15:00:00') {
            $time_str = '2:00 PM - 3:00 PM';
        } elseif ($st === '17:00:00' && $et === '18:00:00') {
            $time_str = '5:00 PM - 6:00 PM';
        } elseif ($st !== '' && $et !== '') {
            $time_str = date("g:i A", strtotime($st)) . " - " . date("g:i A", strtotime($et));
        }

        if ($date_str !== '' && $time_str !== '') {
            if (!isset($booked_by_court[$c_id])) {
                $booked_by_court[$c_id] = array();
            }
            $booked_by_court[$c_id][] = array(
                'date' => $date_str,
                'time' => $time_str
            );
        }
    }
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Courts | JZ Pickle Co.</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Your CSS -->
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <!-- Court Banner -->
        <section class="court-banner">
            <div class="container">
                <h1>FIND YOUR COURT</h1>
                <p>
                    Discover pickleball courts available for your next game.
                </p>
            </div>
        </section>

        <!-- Court Listings -->
        <section class="court-list">
            <section class="court-search" id="search">
                <div class="container">
                    <h2 class="court-search-title">
                        Find Your Court
                    </h2>
                    <p class="court-search-subtitle">
                        Search the best pickleball courts across Cavite.
                    </p>

                    <form method="GET" action="courts.php#search">
                        <div class="search-box">
                            <input
                                type="text"
                                name="search"
                                class="search-input-field"
                                placeholder="Search court or location..."
                                value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">

                            <button type="submit" class="search-submit-btn">
                                SEARCH
                            </button>

                            <a href="courts.php#search" class="search-reset-btn">
                                RESET
                            </a>
                        </div>
                    </form>
                </div>
            </section>

            <div class="container">
                <div class="court-grid">
                    <?php
                        if (sqlsrv_has_rows($stmt)) {
                            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                                $court_id = (int)$row['court_id'];
                                $court_name_raw = (string)$row['court_name'];
                                $location_raw = (string)$row['location'];
                                $hourly_rate_raw = (float)$row['hourly_rate'];
                                $status_raw = trim((string)$row['status']);

                                $court_name = htmlspecialchars($court_name_raw, ENT_QUOTES, 'UTF-8');
                                $location = htmlspecialchars($location_raw, ENT_QUOTES, 'UTF-8');
                                $hourly_rate = number_format($hourly_rate_raw, 2);
                                $status = htmlspecialchars($status_raw, ENT_QUOTES, 'UTF-8');
                                $image = htmlspecialchars((string)$row['image'], ENT_QUOTES, 'UTF-8');

                                $badge_class = (strcasecmp($status_raw, "Available") === 0)
                                    ? "court-badge-available"
                                    : "court-badge-unavailable";

                                echo "<div class='court-card'>
                                        <div class='court-img-wrap'>
                                            <img src='images/".$image."' alt='".$court_name."'>
                                        </div>
                                        <div class='court-content'>
                                            <div class='court-card-header'>
                                                <h3>".$court_name."</h3>
                                                <span class='court-status-badge ".$badge_class."'>".$status."</span>
                                            </div>
                                            <p class='court-location'>📍 ".$location."</p>
                                            <h4 class='court-rate'>₱".$hourly_rate." <span>/ hour</span></h4>";

                                if (isset($_SESSION['user_id'])) {
                                    $js_name = htmlspecialchars(json_encode($court_name_raw), ENT_QUOTES, 'UTF-8');
                                    $js_loc = htmlspecialchars(json_encode($location_raw), ENT_QUOTES, 'UTF-8');
                                    $js_status = htmlspecialchars(json_encode($status_raw), ENT_QUOTES, 'UTF-8');
                                    echo "<a href='#' onclick='openBookModal(".$court_id.", ".$js_name.", ".$js_loc.", ".$hourly_rate_raw.", ".$js_status."); return false;' class='btn'>BOOK NOW</a>";
                                } else {
                                    echo "<a href='#' onclick='openLoginModal(); return false;' class='btn'>BOOK NOW</a>";
                                }

                                echo "</div>
                                    </div>";
                            }
                        } else {
                            echo "<p class='no-courts-msg'>No courts found matching your search.</p>";
                        }
                    ?>
                </div>
            </div>
        </section>

        <!-- BOOK COURT MODAL (SAME UI AS LOGIN MODAL) -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <div id="bookModal" class="login-modal">
                <div class="login-box register-box" style="max-height: 90vh; overflow-y: auto;">
                    <span class="close-btn" onclick="closeBookModal()">&times;</span>

                    <h2 id="bookModalCourtTitle" style="margin-bottom: 6px;">Book Your Court</h2>
                    <p class="modal-subtitle" id="bookModalCourtMeta" style="margin-bottom: 18px;">
                        Reserve your pickleball court and enjoy the game.
                    </p>

                    <form action="php/process_booking.php" method="POST" id="bookModalForm">
                        <input type="hidden" name="court_id" id="bookModalCourtId" value="">

                        <div class="form-group">
                            <label>Full Name</label>
                            <div style="display: flex; gap: 10px;">
                                <input
                                    type="text"
                                    name="first_name"
                                    value="<?php echo htmlspecialchars((string)($_SESSION['first_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                    readonly>
                                <input
                                    type="text"
                                    name="last_name"
                                    value="<?php echo htmlspecialchars((string)($_SESSION['last_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                    readonly>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input
                                type="email"
                                name="email"
                                value="<?php echo htmlspecialchars((string)($_SESSION['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label>Contact Number</label>
                            <input
                                type="text"
                                name="contact_number"
                                value="<?php echo htmlspecialchars((string)($_SESSION['contact_number'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label for="bookModalDate">Select Date <span class="required">*</span></label>
                            <input
                                type="date"
                                name="date"
                                id="bookModalDate"
                                min="<?php echo date('Y-m-d'); ?>"
                                value="<?php echo date('Y-m-d'); ?>"
                                onchange="updateBookModalTimes()"
                                required>
                        </div>

                        <div class="form-group booking-box" style="padding: 0; margin: 0; background: transparent; box-shadow: none; border: none;">
                            <label>Select Time <span class="required">*</span></label>
                            <div class="slot-picker-grid" id="bookModalTimeGrid">
                                <button type="button" class="time-slot-pill" data-time="8:00 AM - 9:00 AM" onclick="pickBookModalTime(this)">
                                    8:00 AM - 9:00 AM
                                </button>
                                <button type="button" class="time-slot-pill" data-time="10:00 AM - 11:00 AM" onclick="pickBookModalTime(this)">
                                    10:00 AM - 11:00 AM
                                </button>
                                <button type="button" class="time-slot-pill" data-time="2:00 PM - 3:00 PM" onclick="pickBookModalTime(this)">
                                    2:00 PM - 3:00 PM
                                </button>
                                <button type="button" class="time-slot-pill" data-time="5:00 PM - 6:00 PM" onclick="pickBookModalTime(this)">
                                    5:00 PM - 6:00 PM
                                </button>
                            </div>
                            <input type="hidden" name="time" id="bookModalSelectedTime" required>
                            <div class="slot-status-note" id="bookModalSlotNote"></div>
                        </div>

                        <div class="form-group">
                            <label>Number of Players <span class="required">*</span></label>
                            <select name="players" required>
                                <option value="">Choose Players</option>
                                <option value="2">2 Players</option>
                                <option value="4">4 Players</option>
                                <option value="6">6 Players</option>
                                <option value="8">8 Players</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Special Request</label>
                            <textarea
                                name="message"
                                rows="2"
                                placeholder="Message"
                                style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 10px;"></textarea>
                        </div>

                        <button type="submit" class="login-btn">CONFIRM BOOKING</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- BOOKING STATUS CONFIRMATION / UNAVAILABLE POPUP -->
        <?php if (isset($_GET['booking'])): ?>
            <?php
                $b_status = $_GET['booking'];
                $b_court = isset($_GET['court']) ? htmlspecialchars($_GET['court'], ENT_QUOTES, 'UTF-8') : 'the court';
                $b_loc = isset($_GET['location']) ? htmlspecialchars($_GET['location'], ENT_QUOTES, 'UTF-8') : '';
                $b_date = isset($_GET['date']) ? htmlspecialchars($_GET['date'], ENT_QUOTES, 'UTF-8') : '';
                $b_time = isset($_GET['time']) ? htmlspecialchars($_GET['time'], ENT_QUOTES, 'UTF-8') : '';

                $loc_part = ($b_loc !== '') ? " (<strong>{$b_loc}</strong>)" : "";
                $slot_part = ($b_date !== '' && $b_time !== '') ? "<br><span style='font-size:14px; color:#555;'>📅 {$b_date} • 🕒 {$b_time}</span>" : "";

                if ($b_status === 'success') {
                    $b_icon = '✓';
                    $b_heading = 'Court Booked!';
                    $b_text = "You are now booked! to <strong>{$b_court}</strong>{$loc_part}{$slot_part}.";
                    $b_bg = '#28a745';
                } elseif ($b_status === 'unavailable') {
                    $b_icon = '!';
                    $b_heading = 'Unavailable';
                    $b_text = "Unavailable — <strong>{$b_court}</strong>{$loc_part} is already booked for that date and time{$slot_part}. Please choose another slot.";
                    $b_bg = '#dc2626';
                } else {
                    $b_icon = '✕';
                    $b_heading = 'Booking Failed';
                    $b_text = "Unable to complete your booking for <strong>{$b_court}</strong>{$loc_part}. Please try again.";
                    $b_bg = '#dc2626';
                }
            ?>

            <div class="popup-overlay" id="courtBookingPopup" style="display: flex; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.65); align-items: center; justify-content: center; z-index: 20000;">
                <div class="popup-box" style="display: block; background: #ffffff; border-radius: 20px; padding: 36px 30px; max-width: 450px; width: 92%; text-align: center; border-top: 5px solid #14532d; box-shadow: 0 18px 45px rgba(0, 0, 0, 0.35);">
                    <div class="success-icon" style="background: <?php echo $b_bg; ?>; color: #ffffff; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; width: 72px; height: 72px; font-size: 36px; font-weight: 800; margin: 0 auto 18px;">
                        <?php echo $b_icon; ?>
                    </div>

                    <h2 style="color: #032d0b; font-size: 26px; font-weight: 800; margin-bottom: 12px;">
                        <?php echo $b_heading; ?>
                    </h2>

                    <p style="color: #374151; font-size: 15.5px; line-height: 1.6; margin-bottom: 24px;">
                        <?php echo $b_text; ?>
                    </p>

                    <button type="button" class="btn w-100" onclick="closeCourtBookingPopup()">
                        AWESOME, GOT IT!
                    </button>
                </div>
            </div>
        <?php endif; ?>

        <!-- Footer -->
        <?php include "includes/footer.php"; ?>
        <?php include "php/login_modal.php"; ?>

        <script>
            window.bookedSlotsByCourt = <?php echo json_encode($booked_by_court); ?>;
        </script>
        <script src="js/login_modal.js"></script>
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/navbar.js"></script>
    </body>
</html>