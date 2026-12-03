<?php

session_start();

include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$tournament_id = $_POST['tournament_id'];
$tournament_name = $_POST['tournament_name'];
$description = $_POST['description'];
$court_id = $_POST['court_id'];
$tournament_date = $_POST['tournament_date'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$max_players = $_POST['max_players'];
$registration_fee = $_POST['registration_fee'];
$registration_deadline = $_POST['registration_deadline'];
$status = $_POST['status'];

$sql = "SELECT tournament_image
        FROM tournaments
        WHERE tournament_id = ?";

$params = array($tournament_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$image_name = $row['tournament_image'];

if (isset($_FILES['tournament_image']) && $_FILES['tournament_image']['error'] == 0) {
    $image_name = time()."_".$_FILES['tournament_image']['name'];

    move_uploaded_file(
        $_FILES['tournament_image']['tmp_name'],
        "../images/".$image_name
    );
}

$sql = "UPDATE tournaments
        SET tournament_name = ?, description = ?, court_id = ?,
            tournament_date = ?, start_time = ?, end_time = ?,
            max_players = ?, registration_fee = ?, registration_deadline = ?,
            tournament_image = ?, status = ?
        WHERE tournament_id = ?";

$params = array(
    $tournament_name,
    $description,
    $court_id,
    $tournament_date,
    $start_time,
    $end_time,
    $max_players,
    $registration_fee,
    $registration_deadline,
    $image_name,
    $status,
    $tournament_id
);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false) {
    echo "<script>
            alert('Failed to update tournament.');
            window.history.back();
          </script>";
    exit();
}

echo "<script>
        alert('Tournament updated successfully.');
        window.location='../admin/tournaments.php';
      </script>";

?>