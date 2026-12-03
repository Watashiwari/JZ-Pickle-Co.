<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['role'] != "Admin") {
    header("Location: ../index.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Add User</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <section class="profile-banner">
                <div class="container">
                    <h1>ADD USER</h1>
                    <p>Add a new user account.</p>
                </div>
            </section>

            <div class="container">
                <div class="form-card">
                    <div class="form-group">
                        <form action="process_add_user.php" method="POST">
                            <label>First Name</label>
                            <input
                                type="text"
                                name="first_name"
                                required>

                            <br><br>

                            <label>Last Name</label>
                            <input
                                type="text"
                                name="last_name"
                                required>

                            <br><br>

                            <label>Username</label>
                            <input
                                type="text"
                                name="username"
                                required>

                            <br><br>

                            <label>Email</label>
                            <input
                                type="email"
                                name="email"
                                required>

                            <br><br>

                            <label>Contact Number</label>
                            <input
                                type="text"
                                name="contact_number"
                                required>

                            <br><br>

                            <label>City</label>
                            <input
                                type="text"
                                name="city"
                                required>

                            <br><br>

                            <label>Province</label>
                            <input
                                type="text"
                                name="province"
                                required>

                            <br><br>

                            <label>Password</label>
                            <input
                                type="password"
                                name="password"
                                required>

                            <br><br>

                            <label>Role</label>
                            <select name="role">
                                <option value="User">
                                    User
                                </option>

                                <option value="Admin">
                                    Admin
                                </option>
                            </select>

                            <br><br>

                            <div class="form-buttons">
                                <button type="submit" class="btn-submit">
                                    Add User
                                </button>

                                <a href="users.php" class="btn-delete">
                                    CANCEL
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <?php include "footer.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>