<?php

session_start();

include "../php/connection.php";

date_default_timezone_set("Asia/Manila");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['role'] != "Admin") {
    header("Location: ../index.php");
    exit();
}

$sql_complete = "UPDATE bookings
                 SET booking_status = 'Completed'
                 WHERE booking_status = 'Confirmed'
                 AND (booking_date < CAST(GETDATE() AS DATE)
                      OR (booking_date = CAST(GETDATE() AS DATE)
                          AND end_time <= CAST(GETDATE() AS TIME)))";

$stmt_complete = sqlsrv_query($conn, $sql_complete);
if ($stmt_complete == false)
    die(print_r(sqlsrv_errors(), true));

// TOTAL USERS
$sql_users = "SELECT COUNT(*) AS total_users FROM users";
$stmt_users = sqlsrv_query($conn, $sql_users);
if ($stmt_users == false)
    die(print_r(sqlsrv_errors(), true));
$row_users = sqlsrv_fetch_array($stmt_users, SQLSRV_FETCH_ASSOC);

// TOTAL COURTS
$sql_courts = "SELECT COUNT(*) AS total_courts FROM courts";
$stmt_courts = sqlsrv_query($conn, $sql_courts);
if ($stmt_courts == false)
    die(print_r(sqlsrv_errors(), true));
$row_courts = sqlsrv_fetch_array($stmt_courts, SQLSRV_FETCH_ASSOC);

// COMPLETED BOOKINGS
$sql_completed = "SELECT COUNT(*) AS completed
                  FROM bookings
                  WHERE booking_status = 'Completed'";
$stmt_completed = sqlsrv_query($conn, $sql_completed);
if ($stmt_completed == false)
    die(print_r(sqlsrv_errors(), true));
$row_completed = sqlsrv_fetch_array($stmt_completed, SQLSRV_FETCH_ASSOC);

// PENDING
$sql_pending = "SELECT COUNT(*) AS pending
                FROM bookings
                WHERE booking_status = 'Pending'";
$stmt_pending = sqlsrv_query($conn, $sql_pending);
if ($stmt_pending == false)
    die(print_r(sqlsrv_errors(), true));
$row_pending = sqlsrv_fetch_array($stmt_pending, SQLSRV_FETCH_ASSOC);

// CONFIRMED
$sql_confirmed = "SELECT COUNT(*) AS confirmed
                  FROM bookings
                  WHERE booking_status = 'Confirmed'";
$stmt_confirmed = sqlsrv_query($conn, $sql_confirmed);
if ($stmt_confirmed == false)
    die(print_r(sqlsrv_errors(), true));
$row_confirmed = sqlsrv_fetch_array($stmt_confirmed, SQLSRV_FETCH_ASSOC);

// CANCELLED
$sql_cancelled = "SELECT COUNT(*) AS cancelled
                  FROM bookings
                  WHERE booking_status = 'Cancelled'";
$stmt_cancelled = sqlsrv_query($conn, $sql_cancelled);
if ($stmt_cancelled == false)
    die(print_r(sqlsrv_errors(), true));
$row_cancelled = sqlsrv_fetch_array($stmt_cancelled, SQLSRV_FETCH_ASSOC);

$total_users = (int)$row_users['total_users'];
$total_courts = (int)$row_courts['total_courts'];
$completed_count = (int)$row_completed['completed'];
$pending_count = (int)$row_pending['pending'];
$confirmed_count = (int)$row_confirmed['confirmed'];
$cancelled_count = (int)$row_cancelled['cancelled'];

$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "SELECT
            bookings.booking_id,
            users.first_name,
            users.last_name,
            courts.court_name,
            bookings.booking_date,
            bookings.start_time,
            bookings.end_time,
            bookings.booking_status
        FROM bookings
        INNER JOIN users
            ON bookings.user_id = users.user_id
        INNER JOIN courts
            ON bookings.court_id = courts.court_id
        WHERE
            users.first_name LIKE ?
            OR users.last_name LIKE ?
            OR courts.court_name LIKE ?
            OR bookings.booking_status LIKE ?
        ORDER BY bookings.booking_id ASC";

$params = array(
    "%".$search."%",
    "%".$search."%",
    "%".$search."%",
    "%".$search."%"
);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Admin Dashboard | JZ Pickle Co.</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <section class="profile-banner">
                <div class="container">
                    <h1>ADMIN DASHBOARD</h1>
                    <p>
                        Manage bookings and monitor the system.
                    </p>
                </div>
            </section>

            <div class="container">
                <div class="admin-summary">
                    <div class="admin-card">
                        <h3>Total Users</h3>
                        <h2><?php echo $total_users; ?></h2>
                    </div>

                    <div class="admin-card">
                        <h3>Total Courts</h3>
                        <h2><?php echo $total_courts; ?></h2>
                    </div>

                    <div class="admin-card">
                        <h3>Completed Bookings</h3>
                        <h2><?php echo $completed_count; ?></h2>
                    </div>

                    <div class="admin-card">
                        <h3>Pending</h3>
                        <h2><?php echo $pending_count; ?></h2>
                    </div>

                    <div class="admin-card">
                        <h3>Confirmed</h3>
                        <h2><?php echo $confirmed_count; ?></h2>
                    </div>

                    <div class="admin-card">
                        <h3>Cancelled</h3>
                        <h2><?php echo $cancelled_count; ?></h2>
                    </div>
                </div>

                <h2 class="booking-title">
                    Booking Management
                </h2>

                <div class="search-box">
                    <form method="GET" action="dashboard.php">
                        <input
                            type="text"
                            name="search"
                            class="search-input"
                            placeholder="Search booking..."
                            value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">

                        <button type="submit" class="btn">
                            Search
                        </button>

                        <a href="dashboard.php" class="btn-reset">
                            Reset
                        </a>
                    </form>
                </div>

                <div class="table-container">
                    <table class="admin-table">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Court</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                        <?php
                            if (sqlsrv_has_rows($stmt)) {
                                while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                                    $booking_id = (int)$row['booking_id'];
                                    $customer_name = htmlspecialchars($row['first_name']." ".$row['last_name'], ENT_QUOTES, "UTF-8");
                                    $court_name = htmlspecialchars($row['court_name'], ENT_QUOTES, "UTF-8");
                                    $booking_date = isset($row['booking_date']) && $row['booking_date'] ? $row['booking_date']->format('Y-m-d') : "";
                                    $start_time = isset($row['start_time']) && $row['start_time'] ? $row['start_time']->format('h:i A') : "";
                                    $end_time = isset($row['end_time']) && $row['end_time'] ? $row['end_time']->format('h:i A') : "";
                                    $time_range = trim($start_time." - ".$end_time, " -");
                                    $booking_status = htmlspecialchars($row['booking_status'], ENT_QUOTES, "UTF-8");

                                    if ($row['booking_status'] == "Confirmed") {
                                        $status_badge = "<span class='status-confirmed'>Confirmed</span>";
                                        $action_html = "Confirmed";
                                    } elseif ($row['booking_status'] == "Cancelled") {
                                        $status_badge = "<span class='status-cancelled'>Cancelled</span>";
                                        $action_html = "Cancelled";
                                    } elseif ($row['booking_status'] == "Completed") {
                                        $status_badge = "<span class='status-completed'>Completed</span>";
                                        $action_html = "Completed";
                                    } else {
                                        $status_badge = "<span class='status-pending'>Pending</span>";
                                        $action_html = "<form action='confirm_booking.php' method='POST' style='display:inline;'>
                                                            <input type='hidden' name='booking_id' value='".$booking_id."'>
                                                            <button type='submit' class='btn-confirm'>Confirm</button>
                                                        </form>
                                                        <form action='cancel_booking.php' method='POST' style='display:inline;'>
                                                            <input type='hidden' name='booking_id' value='".$booking_id."'>
                                                            <button type='submit' class='btn-cancel'>Cancel</button>
                                                        </form>";
                                    }

                                    echo "<tr>
                                            <td>".$booking_id."</td>
                                            <td>".$customer_name."</td>
                                            <td>".$court_name."</td>
                                            <td>".$booking_date."</td>
                                            <td>".$time_range."</td>
                                            <td>".$status_badge."</td>
                                            <td>".$action_html."</td>
                                        </tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='7' style='text-align:center;'>
                                            No bookings found.
                                        </td>
                                    </tr>";
                            }
                        ?>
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