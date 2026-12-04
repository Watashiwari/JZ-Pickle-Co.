<?php
session_start();
include "connection.php";

// GET FORM DATA
$first_name = trim($_POST["first_name"] ?? "");
$last_name = trim($_POST["last_name"] ?? "");
$contact_number = trim($_POST["contact_number"] ?? "");
$email = trim($_POST["email"] ?? "");
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";

$city = "N/A";
$province = "N/A";
$role = "Player";
$profile_picture = null;

// CHECK EMPTY FIELDS
if (
    empty($first_name) ||
    empty($last_name) ||
    empty($contact_number) ||
    empty($email) ||
    empty($username) ||
    empty($password) ||
    empty($confirm_password)
) {
    header("Location: ../index.php?register_error=empty");
    exit();
}

// PASSWORD MATCH
if ($password != $confirm_password) {
    header("Location: ../index.php?register_error=password");
    exit();
}

// CHECK USERNAME
$sql = "SELECT user_id
        FROM users
        WHERE username = ?";

$params = array($username);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false) {
    die(print_r(sqlsrv_errors(), true));
}

if (sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    header("Location: ../index.php?register_error=username");
    exit();
}

// CHECK EMAIL
$sql = "SELECT user_id
        FROM users
        WHERE email = ?";

$params = array($email);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false) {
    die(print_r(sqlsrv_errors(), true));
}

if (sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    header("Location: ../index.php?register_error=email");
    exit();
}

// HANDLE PROFILE PICTURE UPLOAD (OPTIONAL)
if (isset($_FILES["profile_picture"]) && $_FILES["profile_picture"]["error"] === UPLOAD_ERR_OK) {
    $tmp_name = $_FILES["profile_picture"]["tmp_name"];
    $orig_name = basename($_FILES["profile_picture"]["name"]);
    $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
    $allowed_ext = array("jpg", "jpeg", "png", "webp");

    if (in_array($ext, $allowed_ext, true) && $_FILES["profile_picture"]["size"] <= 5 * 1024 * 1024) {
        $upload_dir = __DIR__ . "/../uploads/avatars/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $new_filename = "avatar_" . uniqid("", true) . "." . $ext;
        if (move_uploaded_file($tmp_name, $upload_dir . $new_filename)) {
            $profile_picture = "uploads/avatars/" . $new_filename;
        }
    }
}

// INSERT USER
$sql = "INSERT INTO users
        (first_name, last_name, email, username, password,
         contact_number, city, province, profile_picture, created_at)
        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?, ?, GETDATE())";

$params = array(
    $first_name,
    $last_name,
    $email,
    $username,
    $password,
    $contact_number,
    $city,
    $province,
    $profile_picture
);

$result = sqlsrv_query($conn, $sql, $params);
if ($result == false) {
    header("Location: ../index.php?register_error=failed");
    exit();
}

// PASS CREATED ACCOUNT DETAILS TO REGISTER SUCCESS PAGE
$_SESSION["newly_registered_user"] = array(
    "first_name" => $first_name,
    "last_name" => $last_name,
    "username" => $username,
    "email" => $email,
    "contact_number" => $contact_number,
    "city" => $city,
    "province" => $province,
    "role" => $role
);

// SUCCESS
header("Location: register_success.php");
exit();
?>