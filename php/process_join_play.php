<?php

session_start();

include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: ../join_play.php");
    exit();
}

$open_play_id = $_GET['id'];

// CHECK IF ALREADY JOINED
$check_sql = "SELECT *
              FROM open_play_players
              WHERE open_play_id = ?
              AND user_id = ?
              AND status = 'Joined'";

$check_params = array($open_play_id, $user_id);

$check_stmt = sqlsrv_query($conn, $check_sql, $check_params);
if ($check_stmt == false)
    die(print_r(sqlsrv_errors(), true));

if (sqlsrv_has_rows($check_stmt)) {
    header("Location: ../join_play.php?join=already#join-open-play");
    exit();
}

// CHECK PLAYER LIMIT
$count_sql = "SELECT COUNT(*) AS total_players
              FROM open_play_players
              WHERE open_play_id = ?
              AND status = 'Joined'";

$count_params = array($open_play_id);

$count_stmt = sqlsrv_query($conn, $count_sql, $count_params);
if ($count_stmt == false)
    die(print_r(sqlsrv_errors(), true));

$count_row = sqlsrv_fetch_array($count_stmt, SQLSRV_FETCH_ASSOC);
$current_players = $count_row['total_players'];

// GET MAX PLAYERS
$max_sql = "SELECT max_players
            FROM open_play_sessions
            WHERE session_id = ?";

$max_params = array($open_play_id);

$max_stmt = sqlsrv_query($conn, $max_sql, $max_params);
if ($max_stmt == false)
    die(print_r(sqlsrv_errors(), true));

$max_row = sqlsrv_fetch_array($max_stmt, SQLSRV_FETCH_ASSOC);
$max_players = $max_row['max_players'];

if ($current_players >= $max_players) {
    header("Location: ../join_play.php?join=full#join-open-play");
    exit();
}

// INSERT JOIN RECORD
$sql = "INSERT INTO open_play_players
        (open_play_id, user_id, joined_at, status)
        VALUES
        (?, ?, GETDATE(), 'Joined')";

$params = array($open_play_id, $user_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false) {
    header("Location: ../join_play.php?join=failed#join-open-play");
    exit();
}

header("Location: ../join_play.php?join=success#join-open-play");
exit();

?>