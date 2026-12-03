<?php

$current_page = basename($_SERVER['PHP_SELF']);

?>

<!-- ================= ADMIN NAVBAR ================= -->

<header>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm fixed-top">

    <div class="container">

        <!-- LOGO -->

        <a class="navbar-brand" href="dashboard.php">

            <img src="../images/logo.png"
                 alt="JZ Pickle Co."
                 height="60">

        </a>

        <!-- MOBILE BUTTON -->

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#adminNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="adminNavbar">

            <!-- LINKS -->

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">

                    <a class="nav-link <?php echo in_array($current_page, array(
                        "dashboard.php"
                    )) ? "active" : ""; ?>"
                    href="dashboard.php">

                        DASHBOARD

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link <?php echo in_array($current_page, array(
                        "courts.php",
                        "add_court.php",
                        "edit_court.php",
                        "delete_court.php",
                        "process_add_court.php",
                        "process_edit_court.php"
                    )) ? "active" : ""; ?>"
                    href="courts.php">

                        COURTS

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link <?php echo in_array($current_page, array(
                        "users.php",
                        "add_user.php",
                        "edit_user.php",
                        "process_add_user.php",
                        "process_edit_user.php",
                        "delete_user.php"
                    )) ? "active" : ""; ?>"
                    href="users.php">

                        USERS

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link <?php echo in_array($current_page, array(
                        "tournaments.php",
                        "add_tournament.php",
                        "edit_tournament.php",
                        "tournament_registration.php"
                    )) ? "active" : ""; ?>"
                    href="tournaments.php">

                        TOURNAMENTS

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link <?php echo in_array($current_page, array(
                        "open_play.php",
                        "manage_open_play.php",
                        "add_open_play.php",
                        "edit_open_play.php",
                        "delete_open_play.php"
                    )) ? "active" : ""; ?>"
                    href="open_play.php">

                        OPEN PLAY

                    </a>

                </li>

            </ul>

            <!-- RIGHT SIDE -->

            <div class="d-flex align-items-center">

                <span class="text-white fw-semibold me-3">

                    Welcome,
                    <?php echo htmlspecialchars($_SESSION['first_name'], ENT_QUOTES, "UTF-8"); ?>

                </span>

                <button type="button"
                        class="btn btn-success"
                        onclick="openLogoutModal()">

                    LOGOUT

                </button>

            </div>

        </div>

    </div>

</nav>

</header>

<!-- ================= LOGOUT MODAL ================= -->

<div id="logoutModal" class="login-modal">

    <div class="login-box" style="text-align:center;">

        <span class="close-btn" onclick="closeLogoutModal()">&times;</span>

        <h2>Logout</h2>

        <p class="modal-subtitle">

            Are you sure you want to log out of your admin account?

        </p>

        <form action="../php/logout.php" method="POST">

            <div style="display:flex; justify-content:center; gap:12px;">

                <button type="submit"
                        class="login-btn"
                        style="background:#dc3545;">

                    LOGOUT

                </button>

                <button type="button"
                        class="login-btn"
                        style="background:#6c757d;"
                        onclick="closeLogoutModal()">

                    CANCEL

                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================= WELCOME ADMIN MODAL ================= -->

<?php

if (isset($_SESSION['login_success']) && $_SESSION['login_success'] == true) {

    $welcome_name = htmlspecialchars(strtoupper($_SESSION['first_name']), ENT_QUOTES, "UTF-8");
    unset($_SESSION['login_success']);

    echo "<div id='welcomeModal' class='login-modal' style='display:flex;'>

            <div class='login-box' style='text-align:center;'>

                <span class='close-btn' onclick='closeWelcomeModal()'>&times;</span>

                <h2>WELCOME, ".$welcome_name."!</h2>

                <p class='modal-subtitle'>

                    You are logged into the JZ Pickle Co. admin panel. Manage bookings, courts, open play sessions, tournaments, and users.

                </p>

                <button type='button'
                        class='login-btn'
                        onclick='closeWelcomeModal()'>

                    CONTINUE

                </button>

            </div>

        </div>";

}

?>