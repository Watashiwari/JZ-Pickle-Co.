<?php

session_start();

include "connection.php";

// GET FORM DATA
$email = trim($_POST["email"]);
$password = trim($_POST["password"]);

// CHECK EMPTY FIELDS
if (empty($email) || empty($password)) {
    header("Location: ../index.php?login_error=empty");
    exit();
}

// CHECK ACCOUNT
$sql = "SELECT *
        FROM users
        WHERE email = ?";

$params = array($email);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $user_id = $row["user_id"];
    $first_name = $row["first_name"];
    $last_name = $row["last_name"];
    $contact_number = $row["contact_number"];
    $username = $row["username"];
    $user_email = $row["email"];
    $city = $row["city"];
    $province = $row["province"];
    $role = $row["role"];
    $profile_picture = $row["profile_picture"] ?? null;
    $db_password = $row["password"];

    // CHECK PASSWORD
    if ($password == $db_password) {
        // SAVE USER SESSION
        $_SESSION["user_id"] = $user_id;
        $_SESSION["first_name"] = $first_name;
        $_SESSION["last_name"] = $last_name;
        $_SESSION["contact_number"] = $contact_number;
        $_SESSION["username"] = $username;
        $_SESSION["email"] = $user_email;
        $_SESSION["city"] = $city;
        $_SESSION["province"] = $province;
        $_SESSION["role"] = $role;
        $_SESSION["profile_picture"] = $profile_picture;
        $_SESSION["login_success"] = true;

        // REDIRECT BASED ON ROLE
        if ($role == "Admin") {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../index.php");
        }

        exit();
    }

    // PASSWORD INCORRECT
    header("Location: ../index.php?login_error=password");
    exit();
}

// ACCOUNT NOT FOUND
header("Location: ../index.php?login_error=email");
exit();

?>