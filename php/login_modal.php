<!-- LOGIN MODAL -->
<div id="loginModal" class="login-modal">
    <div class="login-box">
        <span class="close-btn" onclick="closeLoginModal()">&times;</span>

        <h2>Welcome Back</h2>
        <p class="modal-subtitle">
            Login to continue your pickleball journey.
        </p>

        <?php
            if (isset($_GET["login_error"])) {
                $message = "";

                switch ($_GET["login_error"]) {
                    case "empty":
                        $message = "Please enter your email address and password.";
                        break;

                    case "email":
                        $message = "We couldn't find an account with that email address.";
                        break;

                    case "password":
                        $message = "The password you entered is incorrect.";
                        break;
                }

                if ($message != "") {
                    echo "<div class='form-error'>".$message."</div>";
                }
            }
        ?>

        <form action="php/login_process.php" method="POST">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit" class="login-btn">
                LOGIN
            </button>
        </form>

        <p class="switch-form">
            Don't have an account?
            <a href="#" onclick="openRegisterModal()">Create Account</a>
        </p>
    </div>
</div>

<!-- REGISTER MODAL -->
<div id="registerModal" class="login-modal">
    <div class="login-box register-box">
        <span class="close-btn" onclick="closeRegisterModal()">&times;</span>

        <h2>Create Account</h2>
        <p class="modal-subtitle">
            Join the JZ Pickle Co. community.
        </p>

        <?php
            if (isset($_GET["register_error"])) {
                $message = "";

                switch ($_GET["register_error"]) {
                    case "empty":
                        $message = "Please fill in all required fields.";
                        break;

                    case "password":
                        $message = "Passwords do not match. Please try again.";
                        break;

                    case "username":
                        $message = "That username is already taken. Please choose another one.";
                        break;

                    case "email":
                        $message = "An account with this email address already exists.";
                        break;

                    case "failed":
                        $message = "Something went wrong while creating your account. Please try again.";
                        break;
                }

                if ($message != "") {
                    echo "<div class='form-error'>".$message."</div>";
                }
            }
        ?>

        <p class="required-note">
            <span class="required">*</span> Indicates required fields.
        </p>

        <form action="php/register_process.php" method="POST" enctype="multipart/form-data">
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
                    <label>Contact Number <span class="required">*</span></label>
                    <input type="text" name="contact_number" required>
                </div>

                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <input type="email" name="email" required>
                </div>
            </div>

            <div class="form-group">
                <label>Username <span class="required">*</span></label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Password <span class="required">*</span></label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Confirm Password <span class="required">*</span></label>
                <input type="password" name="confirm_password" required>
            </div>

            <div class="form-group">
                <label>Profile Picture (Optional)</label>
                <input type="file" name="profile_picture" accept="image/jpeg,image/png,image/webp">
            </div>

            <button type="submit" class="login-btn">
                CREATE ACCOUNT
            </button>
        </form>

        <p class="switch-form">
            Already have an account?
            <a href="#" onclick="closeRegisterModal(); openLoginModal();">Login</a>
        </p>
    </div>
</div>