<?php

session_start();

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Registration Successful</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body class="success-page">
        <div class="success-modal">
            <div class="success-box">
                <div class="success-icon">✓</div>
                <h2>Registration Successful</h2>
                <p>
                    Your account has been created successfully.<br>
                    Redirecting you to the login page...
                </p>
                <a href="../index.php?login=1" class="btn">
                    Continue
                </a>
            </div>
        </div>

        <script>
            setTimeout(function () {
                window.location.href = "../index.php?login=1";
            }, 5000);
        </script>
    </body>
</html>