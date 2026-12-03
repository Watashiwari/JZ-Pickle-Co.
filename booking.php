<?php

session_start();

include "php/connection.php";

$current_page = "courts";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['court_id'])) {
    header("Location: courts.php");
    exit();
}

$court_id = (int)$_GET['court_id'];

$sql = "SELECT *
        FROM courts
        WHERE court_id = ?";

$params = array($court_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

$court = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
if (!$court)
    die("Court not found.");

// Fetch already-booked dates & times for this specific court
$booked_slots = array();
$slots_sql = "SELECT booking_date, start_time, end_time
              FROM bookings
              WHERE court_id = ?
                AND booking_status <> 'Cancelled'";
$slots_stmt = sqlsrv_query($conn, $slots_sql, array($court_id));

if ($slots_stmt !== false) {
    while ($b_row = sqlsrv_fetch_array($slots_stmt, SQLSRV_FETCH_ASSOC)) {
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
            $booked_slots[] = array(
                'date' => $date_str,
                'time' => $time_str
            );
        }
    }
}

$selected_date = isset($_GET['date']) ? trim($_GET['date']) : date('Y-m-d');

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Booking | JZ Pickle Co.</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Your CSS -->
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <!-- Booking Banner -->
        <section class="booking-banner">
            <div class="container">
                <h1>BOOK YOUR COURT</h1>
                <p>
                    Reserve your pickleball court and enjoy the game.
                </p>
            </div>
        </section>

        <?php if (isset($_GET['error']) && $_GET['error'] == "booked"): ?>
            <div class="popup-overlay" id="bookingErrorPopup" style="display: flex; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.65); align-items: center; justify-content: center; z-index: 20000;">
                <div class="popup-box" style="display: block; background: #ffffff; border-radius: 20px; padding: 36px 30px; max-width: 440px; width: 92%; text-align: center; border-top: 5px solid #dc2626; box-shadow: 0 18px 45px rgba(0, 0, 0, 0.35);">
                    <div class="success-icon" style="background: #dc2626; color: #ffffff; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; width: 72px; height: 72px; font-size: 36px; font-weight: 800; margin: 0 auto 18px;">
                        !
                    </div>
                    <h2 style="color: #032d0b; font-size: 26px; font-weight: 800; margin-bottom: 12px;">
                        Unavailable
                    </h2>
                    <p style="color: #374151; font-size: 15.5px; line-height: 1.6; margin-bottom: 24px;">
                        Sorry, <strong><?php echo htmlspecialchars((string)$court['court_name'], ENT_QUOTES, 'UTF-8'); ?></strong> is already booked for the selected date and time. Please pick another slot.
                    </p>
                    <button type="button" onclick="closePopup()" class="btn w-100">
                        CHOOSE ANOTHER SLOT
                    </button>
                </div>
            </div>
        <?php endif; ?>

        <!-- Booking Section -->
        <section class="booking-section">
            <div class="container">
                <div class="booking-box" style="border-top: 5px solid #14532d;">
                    <h2>Booking Information</h2>

                    <div style="background: #f2f9f4; border: 1px solid #d4e8da; border-radius: 14px; padding: 18px 20px; margin-bottom: 24px;">
                        <h3 style="color: #032d0b; font-size: 21px; font-weight: 800; margin-bottom: 8px;">
                            <?php echo htmlspecialchars((string)$court['court_name'], ENT_QUOTES, 'UTF-8'); ?>
                        </h3>
                        <p style="margin-bottom: 4px; color: #374151;">📍 <strong>Location:</strong> <?php echo htmlspecialchars((string)$court['location'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <p style="margin-bottom: 4px; color: #15803d; font-weight: 700;">💵 <strong>Hourly Rate:</strong> ₱<?php echo number_format((float)$court['hourly_rate'], 2); ?></p>
                        <p style="margin-bottom: 0; color: #374151;">✅ <strong>Status:</strong> <?php echo htmlspecialchars((string)$court['status'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>

                    <form action="php/process_booking.php" method="POST" id="bookingForm">
                        <input
                            type="hidden"
                            name="court_id"
                            value="<?php echo (int)$court['court_id']; ?>">

                        <label>Full Name</label>
                        <div style="display: flex; gap: 12px;">
                            <input
                                type="text"
                                name="first_name"
                                value="<?php echo htmlspecialchars((string)$_SESSION['first_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                readonly>

                            <input
                                type="text"
                                name="last_name"
                                value="<?php echo htmlspecialchars((string)$_SESSION['last_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                readonly>
                        </div>

                        <label>Email Address</label>
                        <input
                            type="email"
                            name="email"
                            value="<?php echo htmlspecialchars((string)$_SESSION['email'], ENT_QUOTES, 'UTF-8'); ?>"
                            readonly>

                        <label>Contact Number</label>
                        <input
                            type="text"
                            name="contact_number"
                            value="<?php echo htmlspecialchars((string)$_SESSION['contact_number'], ENT_QUOTES, 'UTF-8'); ?>"
                            readonly>

                        <label>Select Date</label>
                        <input
                            type="date"
                            name="date"
                            id="bookingDate"
                            min="<?php echo date('Y-m-d'); ?>"
                            value="<?php echo htmlspecialchars($selected_date, ENT_QUOTES, 'UTF-8'); ?>"
                            onchange="updateAvailableTimes()"
                            required>

                        <label>Select Time</label>
                        <div class="slot-picker-grid" id="timeSlotGrid">
                            <button type="button" class="time-slot-pill" data-time="8:00 AM - 9:00 AM" onclick="pickBookingTime(this)">
                                8:00 AM - 9:00 AM
                            </button>
                            <button type="button" class="time-slot-pill" data-time="10:00 AM - 11:00 AM" onclick="pickBookingTime(this)">
                                10:00 AM - 11:00 AM
                            </button>
                            <button type="button" class="time-slot-pill" data-time="2:00 PM - 3:00 PM" onclick="pickBookingTime(this)">
                                2:00 PM - 3:00 PM
                            </button>
                            <button type="button" class="time-slot-pill" data-time="5:00 PM - 6:00 PM" onclick="pickBookingTime(this)">
                                5:00 PM - 6:00 PM
                            </button>
                        </div>
                        <input type="hidden" name="time" id="selectedTimeInput" required>
                        <div class="slot-status-note" id="slotStatusNote"></div>

                        <label>Number of Players</label>
                        <select name="players" required>
                            <option value="">Choose Players</option>
                            <option value="2">2 Players</option>
                            <option value="4">4 Players</option>
                            <option value="6">6 Players</option>
                            <option value="8">8 Players</option>
                        </select>

                        <label>Special Request</label>
                        <textarea
                            name="message"
                            placeholder="Message"></textarea>

                        <button type="submit" class="btn">CONFIRM BOOKING</button>
                    </form>
                </div>
            </div>
        </section>

        <?php include "includes/footer.php"; ?>
        <?php include "php/login_modal.php"; ?>

        <script>
            window.bookedSlots = <?php echo json_encode($booked_slots); ?>;
        </script>
        <script src="js/login_modal.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/navbar.js"></script>
    </body>
</html>