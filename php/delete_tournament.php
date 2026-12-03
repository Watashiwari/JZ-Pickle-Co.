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

if (!isset($_POST['tournament_id'])) {
    header("Location: ../admin/tournaments.php");
    exit();
}

$tournament_id = $_POST['tournament_id'];

$sql = "DELETE FROM tournaments
        WHERE tournament_id = ?";

$params = array($tournament_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false) {
    header("Location: ../admin/tournaments.php?error=delete");
    exit();
}

header("Location: ../admin/tournaments.php?success=deleted");
exit();

?>