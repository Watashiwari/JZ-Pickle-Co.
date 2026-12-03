<?php

session_start();

include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['role'] != "Admin") {
    header("Location: ../index.php");
    exit();
}

// GET FORM DATA
$title = $_POST['title'];
$court_name = $_POST['court_name'];
$play_date = $_POST['play_date'];
$play_day = date('l', strtotime($play_date));
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$skill_level = $_POST['skill_level'];
$max_players = $_POST['max_players'];
$status = $_POST['status'];

// INSERT DATA (fixed extra '?' placeholder so it matches the 9 bound parameters + GETDATE())
$sql = "INSERT INTO open_play_sessions
        (title, court_name, play_date, play_day, start_time,
         end_time, skill_level, max_players, status, created_at)
        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?, ?, GETDATE())";

$params = array(
    $title,
    $court_name,
    $play_date,
    $play_day,
    $start_time,
    $end_time,
    $skill_level,
    $max_players,
    $status
);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

header("Location: ../admin/open_play.php");
exit();

?>