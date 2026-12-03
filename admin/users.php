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

$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "SELECT
            user_id,
            first_name,
            last_name,
            username,
            email,
            contact_number,
            city,
            province,
            role
        FROM users
        WHERE first_name LIKE ?
           OR last_name LIKE ?
           OR username LIKE ?
           OR email LIKE ?
           OR role LIKE ?
        ORDER BY user_id ASC";

$params = array(
    "%".$search."%",
    "%".$search."%",
    "%".$search."%",
    "%".$search."%",
    "%".$search."%"
);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

?>

<!DOCTYPE html>
<html>
    <head>
        <title>User Management | JZ Pickle Co.</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <section class="profile-banner">
                <div class="container">
                    <h1>USER MANAGEMENT</h1>
                    <p>
                        Manage registered players and administrator accounts.
                    </p>
                </div>
            </section>

            <div class="container">
                <div class="d-flex flex-row flex-wrap align-items-center gap-2 mb-4">
                    <div class="search-box search-box-left m-0" style="width: auto;">
                        <form method="GET" action="users.php">
                            <input
                                type="text"
                                name="search"
                                class="search-input"
                                placeholder="Search user..."
                                value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">

                            <button type="submit" class="btn">
                                Search
                            </button>

                            <a href="users.php" class="btn-reset">
                                Reset
                            </a>

                            <button type="button" class="btn-submit" onclick="openAddUserModal()">
                                + Add User
                            </button>
                        </form>
                    </div>
                </div>

                <div class="table-container">
                    <table class="admin-table">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Location</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>

                        <?php
                            if (sqlsrv_has_rows($stmt)) {
                                while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                                    $user_id = (int)$row['user_id'];
                                    $first_name_attr = htmlspecialchars((string)$row['first_name'], ENT_QUOTES, "UTF-8");
                                    $last_name_attr = htmlspecialchars((string)$row['last_name'], ENT_QUOTES, "UTF-8");
                                    $full_name = htmlspecialchars($row['first_name']." ".$row['last_name'], ENT_QUOTES, "UTF-8");
                                    $username = htmlspecialchars($row['username'], ENT_QUOTES, "UTF-8");
                                    $email = htmlspecialchars($row['email'], ENT_QUOTES, "UTF-8");
                                    $contact = htmlspecialchars($row['contact_number'], ENT_QUOTES, "UTF-8");
                                    $city_attr = htmlspecialchars((string)$row['city'], ENT_QUOTES, "UTF-8");
                                    $province_attr = htmlspecialchars((string)$row['province'], ENT_QUOTES, "UTF-8");
                                    $address = htmlspecialchars($row['city'].", ".$row['province'], ENT_QUOTES, "UTF-8");
                                    $role_raw = trim((string)$row['role']);

                                    if (strcasecmp($role_raw, "Admin") === 0) {
                                        $role_badge = "<span class='role-admin'>Admin</span>";
                                        $role_attr = "Admin";
                                    } else {
                                        $role_badge = "<span class='role-user'>Player</span>";
                                        $role_attr = "Player";
                                    }

                                    echo "<tr>
                                            <td>".$user_id."</td>
                                            <td>".$full_name."</td>
                                            <td>".$username."</td>
                                            <td>".$email."</td>
                                            <td>".$contact."</td>
                                            <td>".$address."</td>
                                            <td>".$role_badge."</td>
                                            <td>
                                                <button type='button' class='btn-confirm'
                                                    data-id='".$user_id."'
                                                    data-first-name='".$first_name_attr."'
                                                    data-last-name='".$last_name_attr."'
                                                    data-username='".$username."'
                                                    data-email='".$email."'
                                                    data-contact='".$contact."'
                                                    data-city='".$city_attr."'
                                                    data-province='".$province_attr."'
                                                    data-role='".$role_attr."'
                                                    onclick='openEditUserModal(this)'>Edit</button>
                                                <button type='button' class='btn-cancel'
                                                    onclick='openDeleteUserModal(".$user_id.")'>Delete</button>
                                            </td>
                                        </tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='8' style='text-align:center;'>
                                            No users found.
                                        </td>
                                    </tr>";
                            }
                        ?>
                    </table>
                </div>
            </div>
        </section>

        <!-- ADD USER MODAL -->
        <div id="addUserModal" class="login-modal">
            <div class="login-box register-box">
                <span class="close-btn" onclick="closeAddUserModal()">&times;</span>

                <h2>Add User</h2>
                <p class="modal-subtitle">
                    Create a new player or administrator account.
                </p>

                <p class="required-note">
                    <span class="required">*</span> Indicates required fields.
                </p>

                <form action="process_add_user.php" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name <span class="required">*</span></label>
                            <input type="text" name="first_name" required>
                        </div>

                        <div class="form-group">
                            <label>Last Name <span class="required">*</span></label>
                            <input type="text" name="last_name" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Username <span class="required">*</span></label>
                            <input type="text" name="username" required>
                        </div>

                        <div class="form-group">
                            <label>Contact Number <span class="required">*</span></label>
                            <input type="text" name="contact_number" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email Address <span class="required">*</span></label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" name="city" placeholder="e.g., Imus">
                        </div>

                        <div class="form-group">
                            <label>Province</label>
                            <input type="text" name="province" placeholder="e.g., Cavite">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Password <span class="required">*</span></label>
                            <input type="password" name="password" required>
                        </div>

                        <div class="form-group">
                            <label>Role <span class="required">*</span></label>
                            <select name="role" required>
                                <option value="Player">Player</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="login-btn">
                        ADD USER
                    </button>
                </form>
            </div>
        </div>

        <!-- EDIT USER MODAL -->
        <div id="editUserModal" class="login-modal">
            <div class="login-box register-box">
                <span class="close-btn" onclick="closeEditUserModal()">&times;</span>

                <h2>Edit User</h2>
                <p class="modal-subtitle">
                    Update player or administrator account information.
                </p>

                <p class="required-note">
                    <span class="required">*</span> Indicates required fields.
                </p>

                <form action="process_edit_user.php" method="POST">
                    <input type="hidden" id="editUserId" name="user_id">

                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name <span class="required">*</span></label>
                            <input type="text" id="editFirstName" name="first_name" required>
                        </div>

                        <div class="form-group">
                            <label>Last Name <span class="required">*</span></label>
                            <input type="text" id="editLastName" name="last_name" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Username <span class="required">*</span></label>
                            <input type="text" id="editUsername" name="username" required>
                        </div>

                        <div class="form-group">
                            <label>Contact Number <span class="required">*</span></label>
                            <input type="text" id="editContact" name="contact_number" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email Address <span class="required">*</span></label>
                        <input type="email" id="editEmail" name="email" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" id="editCity" name="city">
                        </div>

                        <div class="form-group">
                            <label>Province</label>
                            <input type="text" id="editProvince" name="province">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Role <span class="required">*</span></label>
                            <select id="editRole" name="role" required>
                                <option value="Player">Player</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>New Password (Optional)</label>
                            <input type="password" name="password" placeholder="Leave blank to keep current">
                        </div>
                    </div>

                    <button type="submit" class="login-btn">
                        SAVE CHANGES
                    </button>
                </form>
            </div>
        </div>

        <!-- DELETE USER MODAL -->
        <div id="deleteUserModal" class="login-modal">
            <div class="login-box" style="max-width:430px; text-align:center;">
                <span class="close-btn" onclick="closeDeleteUserModal()">&times;</span>

                <h2>Delete User</h2>
                <p class="modal-subtitle">
                    Are you sure you want to delete this user?
                    <br>
                    This action cannot be undone.
                </p>

                <form action="delete_user.php" method="POST">
                    <input type="hidden" id="deleteUserId" name="user_id">

                    <div style="margin-top:30px; display:flex; justify-content:center; gap:15px;">
                        <button type="submit" class="btn-delete">
                            Delete
                        </button>

                        <button type="button" class="btn btn-secondary" onclick="closeDeleteUserModal()">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- FOOTER -->
        <?php include "footer.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="../js/login_modal.js"></script>
    </body>
</html>