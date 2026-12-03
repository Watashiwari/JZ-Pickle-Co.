<?php

session_start();

include "../php/connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['role'] != "Admin") {
    header("Location: ../index.php");
    exit();
}

if (!isset($_POST['user_id'])) {
    header("Location: users.php");
    exit();
}

$user_id = $_POST['user_id'];

// PREVENT ADMIN FROM DELETING THEIR OWN ACCOUNT
if ($user_id == $_SESSION['user_id']) {
    die("You cannot delete your own account.");
}

// CHECK IF USER IS AN ADMIN
$sql = "SELECT role
        FROM users
        WHERE user_id = ?";

$params = array($user_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

// IF DELETING AN ADMIN, MAKE SURE THERE IS ANOTHER ADMIN
if ($row && $row['role'] == "Admin") {
    $sql_admin = "SELECT COUNT(*) AS total_admin
                  FROM users
                  WHERE role = 'Admin'";

    $stmt_admin = sqlsrv_query($conn, $sql_admin);
    if ($stmt_admin == false)
        die(print_r(sqlsrv_errors(), true));

    $row_admin = sqlsrv_fetch_array($stmt_admin, SQLSRV_FETCH_ASSOC);

    if ($row_admin['total_admin'] <= 1) {
        die("You cannot delete the last administrator.");
    }
}

// DELETE USER
$sql = "DELETE FROM users
        WHERE user_id = ?";

$params = array($user_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

header("Location: users.php");
exit();

?>