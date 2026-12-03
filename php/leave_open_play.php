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

$user_id = (int)$_SESSION['user_id'];$open_play_id = isset($_POST['open_play_id']) ? (int)$_POST['open_play_id'] : 0;

if ($open_play_id > 0) {$delete_sql = "DELETE FROM open_play_players
                   WHERE open_play_id = ? AND user_id = ?";
    $delete_stmt = sqlsrv_query($conn,$delete_sql, array($open_play_id,$user_id));

    if ($delete_stmt !== false) {
        header("Location: ../profile.php?play_cancel=success#my-open-play");
        exit();
    }

    header("Location: ../profile.php?play_cancel=failed#my-open-play");
    exit();
}

header("Location: ../profile.php");
exit();

?>