<?php

session_start();

include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../profile.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$registration_id = isset($_POST['registration_id']) ? (int)$_POST['registration_id'] : 0;
$default_key = isset($_POST['default_key']) ? strtolower(trim((string)$_POST['default_key'])) : '';

// 1. Cancel database tournament registration
if ($registration_id > 0) {
    $delete_sql = "DELETE FROM tournament_registrations
                   WHERE registration_id = ? AND user_id = ?";
    $delete_stmt = sqlsrv_query($conn, $delete_sql, array($registration_id, $user_id));

    if ($delete_stmt !== false) {
        header("Location: ../profile.php?reg_cancel=success#my-registrations");
        exit();
    }

    header("Location: ../profile.php?reg_cancel=failed#my-registrations");
    exit();
}

// 2. Cancel session-stored default tournament registration
if ($default_key !== '' && !empty($_SESSION['registered_default_tournaments'][$user_id])) {
    $_SESSION['registered_default_tournaments'][$user_id] = array_values(
        array_filter(
            $_SESSION['registered_default_tournaments'][$user_id],
            function ($item) use ($default_key) {
                return strtolower((string)$item) !== $default_key;
            }
        )
    );

    header("Location: ../profile.php?reg_cancel=success#my-registrations");
    exit();
}

header("Location: ../profile.php");
exit();

?>