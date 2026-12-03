<!DOCTYPE html>
<html>
    <head>
        <title>Create Account - PicklePlay</title>
        <link rel="stylesheet" href="CSS/style.css">
        <style>
            body {
                margin: 0;
                font-family: Arial, sans-serif;
                background: linear-gradient(to right, #d9f7e8, #d7ecff);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .register-container {
                background: white;
                width: 420px;
                padding: 35px;
                border-radius: 15px;
                box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
            }

            .register-container h2 {
                text-align: center;
                color: #1b8f4d;
                margin-bottom: 25px;
            }

            .register-container label {
                font-weight: bold;
                display: block;
                margin-bottom: 5px;
            }

            .register-container input {
                width: 100%;
                padding: 12px;
                margin-bottom: 15px;
                border: 1px solid #ccc;
                border-radius: 8px;
                box-sizing: border-box;
            }

            .register-container button {
                width: 100%;
                padding: 12px;
                background-color: #1b8f4d;
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: bold;
                cursor: pointer;
            }

            .register-container button:hover {
                background-color: #146c3a;
            }

            .login-link {
                text-align: center;
                margin-top: 20px;
            }

            .login-link a {
                color: #1b8f4d;
                text-decoration: none;
                font-weight: bold;
            }
        </style>
    </head>

    <body>
        <div class="register-container">
            <h2>Create Account</h2>

            <form action="php/register_process.php" method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" required>
                    </div>

                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Contact Number</label>
                        <input type="text" name="contact_number" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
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

            <div class="login-link">
                Already have an account?
                <a href="index.php">Login</a>
            </div>
        </div>
    </body>
</html>