<?php

session_start();

include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$contact_number = trim($_POST['contact_number'] ?? '');
$city = trim($_POST['city'] ?? '');
$province = trim($_POST['province'] ?? '');

$current_password = $_POST['current_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// CHECK DUPLICATE USERNAME
$sql = "SELECT user_id
        FROM users
        WHERE username = ?
        AND user_id <> ?";

$params = array($username, $user_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

if (sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    header("Location: ../profile.php?update_error=username");
    exit();
}

// CHECK DUPLICATE EMAIL
$sql = "SELECT user_id
        FROM users
        WHERE email = ?
        AND user_id <> ?";

$params = array($email, $user_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

if (sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    header("Location: ../profile.php?update_error=email");
    exit();
}

// FETCH CURRENT PROFILE PICTURE IF NOT IN SESSION
$profile_picture = !empty($_SESSION['profile_picture']) ? (string)$_SESSION['profile_picture'] : null;
if ($profile_picture === null) {
    $pic_sql = "SELECT profile_picture FROM users WHERE user_id = ?";
    $pic_stmt = sqlsrv_query($conn, $pic_sql, array($user_id));
    if ($pic_stmt !== false && ($pic_row = sqlsrv_fetch_array($pic_stmt, SQLSRV_FETCH_ASSOC))) {
        $profile_picture = !empty($pic_row['profile_picture']) ? (string)$pic_row['profile_picture'] : null;
    }
}

// HANDLE NEW PROFILE PICTURE UPLOAD (OPTIONAL)
if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
    $tmp_name = $_FILES['profile_picture']['tmp_name'];
    $orig_name = basename($_FILES['profile_picture']['name']);
    $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
    $allowed_ext = array('jpg', 'jpeg', 'png', 'webp');

    if (in_array($ext, $allowed_ext, true) && $_FILES['profile_picture']['size'] <= 5 * 1024 * 1024) {
        $upload_dir = __DIR__ . '/../uploads/avatars/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $new_filename = 'avatar_' . uniqid('', true) . '.' . $ext;
        if (move_uploaded_file($tmp_name, $upload_dir . $new_filename)) {
            $profile_picture = 'uploads/avatars/' . $new_filename;
        }
    }
}

// UPDATE WITHOUT PASSWORD
if (empty($new_password)) {
    $sql = "UPDATE users
            SET first_name = ?, last_name = ?, username = ?,
                email = ?, contact_number = ?, city = ?, province = ?,
                profile_picture = ?
            WHERE user_id = ?";

    $params = array(
        $first_name,
        $last_name,
        $username,
        $email,
        $contact_number,
        $city,
        $province,
        $profile_picture,
        $user_id
    );

    $stmt = sqlsrv_query($conn, $sql, $params);
} else {
    // CHECK CURRENT PASSWORD
    $sql = "SELECT password
            FROM users
            WHERE user_id = ?";

    $params = array($user_id);

    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt == false)
        die(print_r(sqlsrv_errors(), true));

    $user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    if ($user['password'] != $current_password) {
        header("Location: ../profile.php?update_error=password");
        exit();
    }

    if ($new_password != $confirm_password) {
        header("Location: ../profile.php?update_error=match");
        exit();
    }

    $sql = "UPDATE users
            SET first_name = ?, last_name = ?, username = ?,
                email = ?, contact_number = ?, city = ?,
                province = ?, password = ?, profile_picture = ?
            WHERE user_id = ?";

    $params = array(
        $first_name,
        $last_name,
        $username,
        $email,
        $contact_number,
        $city,
        $province,
        $new_password,
        $profile_picture,
        $user_id
    );

    $stmt = sqlsrv_query($conn, $sql, $params);
}

if ($stmt == false) {
    header("Location: ../profile.php?update_error=failed");
    exit();
}

// UPDATE SESSION
$_SESSION['first_name'] = $first_name;
$_SESSION['last_name'] = $last_name;
$_SESSION['username'] = $username;
$_SESSION['email'] = $email;
$_SESSION['contact_number'] = $contact_number;
$_SESSION['city'] = $city;
$_SESSION['province'] = $province;
$_SESSION['profile_picture'] = $profile_picture;

// SUCCESS
header("Location: ../profile.php?update_success=1");
exit();

?>