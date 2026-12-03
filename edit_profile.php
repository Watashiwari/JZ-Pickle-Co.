<?php

session_start();

include "php/connection.php";

$current_page = "";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT *
        FROM users
        WHERE user_id = ?";

$params = array($user_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

$user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Edit Profile | JZ Pickle Co.</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <div class="container">
                <div class="profile-edit-container">
                    <div class="profile-edit-box">
                        <h2>Edit Profile</h2>
                        <p class="modal-subtitle">
                            Manage your JZ Pickle Co. account.
                        </p>

                        <?php
                            if (isset($_GET["update_error"])) {
                                $message = "";

                                switch ($_GET["update_error"]) {
                                    case "password":
                                        $message = "Current password is incorrect.";
                                        break;

                                    case "match":
                                        $message = "New passwords do not match.";
                                        break;

                                    case "username":
                                        $message = "Username is already taken.";
                                        break;

                                    case "email":
                                        $message = "Email address is already registered.";
                                        break;

                                    case "failed":
                                        $message = "Unable to update your profile.";
                                        break;
                                }

                                if ($message != "") {
                                    echo "<div class='form-error'>".$message."</div>";
                                }
                            }

                            if (isset($_GET["update_success"])) {
                                echo "<div class='profile-success'>Profile updated successfully!</div>";
                            }
                        ?>

                        <form action="php/update_profile.php" method="POST">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>
                                        First Name <span class="required">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="first_name"
                                        value="<?php echo $user['first_name']; ?>"
                                        required>
                                </div>

                                <div class="form-group">
                                    <label>
                                        Last Name <span class="required">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="last_name"
                                        value="<?php echo $user['last_name']; ?>"
                                        required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>
                                    Username <span class="required">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="username"
                                    value="<?php echo $user['username']; ?>"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>
                                    Email Address <span class="required">*</span>
                                </label>
                                <input
                                    type="email"
                                    name="email"
                                    value="<?php echo $user['email']; ?>"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>
                                    Contact Number <span class="required">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="contact_number"
                                    value="<?php echo $user['contact_number']; ?>"
                                    required>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>
                                        City
                                    </label>
                                    <input
                                        type="text"
                                        name="city"
                                        value="<?php echo $user['city']; ?>">
                                </div>

                                <div class="form-group">
                                    <label>
                                        Province
                                    </label>
                                    <input
                                        type="text"
                                        name="province"
                                        value="<?php echo $user['province']; ?>">
                                </div>
                            </div>

                            <hr>

                            <h4 class="text-center mb-3">
                                Change Password
                            </h4>

                            <p class="modal-subtitle">
                                Leave these blank if you don't want to change your password.
                            </p>

                            <div class="form-group">
                                <label>
                                    Current Password
                                </label>
                                <input
                                    type="password"
                                    name="current_password"
                                    placeholder="Enter your current password">
                            </div>

                            <div class="form-group">
                                <label>
                                    New Password
                                </label>
                                <input
                                    type="password"
                                    name="new_password"
                                    placeholder="Enter your new password">
                            </div>

                            <div class="form-group">
                                <label>
                                    Confirm New Password
                                </label>
                                <input
                                    type="password"
                                    name="confirm_password"
                                    placeholder="Confirm your new password">
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="login-btn">
                                    UPDATE PROFILE
                                </button>

                                <a href="profile.php" class="btn btn-secondary">
                                    CANCEL
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <?php include "includes/footer.php"; ?>
        <?php include "php/login_modal.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/login_modal.js"></script>
        <script src="js/navbar.js"></script>
    </body>
</html>