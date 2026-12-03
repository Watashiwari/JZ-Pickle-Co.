<?php
    $edit_avatar = trim((string)($_SESSION['profile_picture'] ?? ''));
    $edit_name = trim((string)($_SESSION['first_name'] ?? '') . ' ' . (string)($_SESSION['last_name'] ?? ''));
    $edit_initial = strtoupper(substr($edit_name !== '' ? $edit_name : 'P', 0, 1));
?>

<!-- EDIT PROFILE MODAL -->
<div id="editProfileModal" class="login-modal">
    <div class="login-box register-box">
        <span class="close-btn" onclick="closeEditProfileModal()">&times;</span>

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

        <form action="php/update_profile.php" method="POST" enctype="multipart/form-data">
            <div class="d-flex align-items-center gap-3 mb-3">
                <?php if ($edit_avatar !== '' && file_exists(__DIR__ . '/../' . $edit_avatar)): ?>
                    <img
                        src="<?php echo htmlspecialchars($edit_avatar, ENT_QUOTES, 'UTF-8'); ?>"
                        alt="Profile Picture"
                        style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid #14532d; flex-shrink: 0;">
                <?php else: ?>
                    <div style="width: 64px; height: 64px; border-radius: 50%; background: #dcfce7; color: #14532d; font-size: 24px; font-weight: 800; display: flex; align-items: center; justify-content: center; border: 2px solid #14532d; flex-shrink: 0;">
                        <?php echo htmlspecialchars($edit_initial, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <div class="form-group mb-0 flex-grow-1">
                    <label>Profile Picture (Optional)</label>
                    <input
                        type="file"
                        name="profile_picture"
                        accept="image/jpeg,image/png,image/webp">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>First Name <span class="required">*</span></label>
                    <input
                        type="text"
                        name="first_name"
                        value="<?php echo htmlspecialchars((string)($_SESSION['first_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Last Name <span class="required">*</span></label>
                    <input
                        type="text"
                        name="last_name"
                        value="<?php echo htmlspecialchars((string)($_SESSION['last_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                        required>
                </div>
            </div>

            <div class="form-group">
                <label>Username <span class="required">*</span></label>
                <input
                    type="text"
                    name="username"
                    value="<?php echo htmlspecialchars((string)($_SESSION['username'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Email Address <span class="required">*</span></label>
                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars((string)($_SESSION['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Contact Number <span class="required">*</span></label>
                <input
                    type="text"
                    name="contact_number"
                    value="<?php echo htmlspecialchars((string)($_SESSION['contact_number'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                    required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>City</label>
                    <input
                        type="text"
                        name="city"
                        value="<?php echo htmlspecialchars((string)($_SESSION['city'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group">
                    <label>Province</label>
                    <input
                        type="text"
                        name="province"
                        value="<?php echo htmlspecialchars((string)($_SESSION['province'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                </div>
            </div>

            <hr>

            <h4 class="text-center">Change Password</h4>
            <p class="modal-subtitle">
                Leave blank if you don't want to change your password.
            </p>

            <div class="form-group">
                <label>Current Password</label>
                <input
                    type="password"
                    name="current_password">
            </div>

            <div class="form-group">
                <label>New Password</label>
                <input
                    type="password"
                    name="new_password">
            </div>

            <div class="form-group">
                <label>Confirm New Password</label>
                <input
                    type="password"
                    name="confirm_password">
            </div>

            <button class="login-btn">
                UPDATE PROFILE
            </button>
        </form>

        <div class="d-grid mt-2">
            <button
                type="button"
                class="btn btn-secondary"
                onclick="closeEditProfileModal()">
                Cancel
            </button>
        </div>
    </div>
</div>