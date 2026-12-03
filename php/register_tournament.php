<?php

session_start();

include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Accept both POST (from the modal form) and GET (if linked directly)
$user_id = (int)$_SESSION['user_id'];
$tournament_id = 0;
if (isset($_POST['tournament_id'])) {
    $tournament_id = (int)$_POST['tournament_id'];
} elseif (isset($_GET['tournament_id'])) {
    $tournament_id = (int)$_GET['tournament_id'];
}

$tournament_name = isset($_POST['tournament_name']) ? trim((string)$_POST['tournament_name']) : '';

// If neither tournament_id nor tournament_name was sent, return to tournaments page
if ($tournament_id <= 0 && $tournament_name === '') {
    header("Location: ../tournaments.php");
    exit();
}

// Fetch tournament name from DB when tournament_id > 0
if ($tournament_id > 0) {
    $name_sql = "SELECT tournament_name
                 FROM tournaments
                 WHERE tournament_id = ?";
    $name_stmt = sqlsrv_query($conn, $name_sql, array($tournament_id));
    if ($name_stmt !== false) {
        $name_row = sqlsrv_fetch_array($name_stmt, SQLSRV_FETCH_ASSOC);
        if ($name_row && !empty($name_row['tournament_name'])) {
            $tournament_name = (string)$name_row['tournament_name'];
        }
    }
}

if ($tournament_name === '') {
    $tournament_name = "this tournament";
}

$event_name = urlencode($tournament_name);

// 1. Database tournament registration (tournament_id > 0)
if ($tournament_id > 0) {
    // Check if already registered
    $check_sql = "SELECT registration_id
                  FROM tournament_registrations
                  WHERE tournament_id = ? AND user_id = ?";
    $check_stmt = sqlsrv_query($conn, $check_sql, array($tournament_id, $user_id));

    if ($check_stmt !== false && sqlsrv_fetch_array($check_stmt, SQLSRV_FETCH_ASSOC)) {
        header("Location: ../tournaments.php?register=already&event=" . $event_name);
        exit();
    }

    // Insert registration
    $sql = "INSERT INTO tournament_registrations (tournament_id, user_id)
            VALUES (?, ?)";
    $insert = sqlsrv_query($conn, $sql, array($tournament_id, $user_id));

    if ($insert === false) {
        header("Location: ../tournaments.php?register=failed&event=" . $event_name);
        exit();
    }

    header("Location: ../tournaments.php?register=success&event=" . $event_name);
    exit();
}

// 2. Default card tournament registration (tournament_id === 0)
if (!isset($_SESSION['registered_default_tournaments'][$user_id])) {
    $_SESSION['registered_default_tournaments'][$user_id] = array();
}

$key = strtolower($tournament_name);
if (in_array($key, $_SESSION['registered_default_tournaments'][$user_id], true)) {
    header("Location: ../tournaments.php?register=already&event=" . $event_name);
    exit();
}

$_SESSION['registered_default_tournaments'][$user_id][] = $key;
header("Location: ../tournaments.php?register=success&event=" . $event_name);
exit();

?>