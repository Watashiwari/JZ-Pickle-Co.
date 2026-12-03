<header>
    <nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm fixed-top">
        <div class="container">
            <!-- LOGO -->
            <a class="navbar-brand" href="index.php">
                <img src="images/logo.png" alt="JZ Pickle Co." height="60">
            </a>

            <!-- MOBILE TOGGLER -->
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <!-- NAVIGATION -->
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == "home") ? "active" : ""; ?>" href="index.php">
                            HOME
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == "courts") ? "active" : ""; ?>" href="courts.php">
                            COURTS
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == "play") ? "active" : ""; ?>" href="play.php">
                            PLAY
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == "tournaments") ? "active" : ""; ?>" href="tournaments.php">
                            TOURNAMENTS
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == "about") ? "active" : ""; ?>" href="about.php">
                            ABOUT
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == "faq") ? "active" : ""; ?>" href="faq.php">
                            FAQ
                        </a>
                    </li>
                </ul>

                <!-- RIGHT SIDE -->
                <?php
                    if (isset($_SESSION['user_id'])) {
                        $first_name_raw = (string)($_SESSION['first_name'] ?? 'Player');
                        $first_name = htmlspecialchars($first_name_raw, ENT_QUOTES, "UTF-8");
                        $nav_avatar = trim((string)($_SESSION['profile_picture'] ?? ''));
                        $nav_initial = htmlspecialchars(strtoupper(substr($first_name_raw !== '' ? $first_name_raw : 'P', 0, 1)), ENT_QUOTES, "UTF-8");

                        if ($nav_avatar !== '' && file_exists(__DIR__ . '/../' . $nav_avatar)) {
                            $avatar_html = "<img src='" . htmlspecialchars($nav_avatar, ENT_QUOTES, "UTF-8") . "' alt='" . $first_name . "' style='width:26px; height:26px; border-radius:50%; object-fit:cover; border:1.5px solid #032d0b; margin-right:8px; flex-shrink:0;'>";
                        } else {
                            $avatar_html = "<span style='width:26px; height:26px; border-radius:50%; background-color:#032d0b; color:#c6ff4d; font-size:12px; font-weight:800; display:inline-flex; align-items:center; justify-content:center; margin-right:8px; flex-shrink:0;'>" . $nav_initial . "</span>";
                        }

                        echo "<div class='d-flex align-items-center gap-2'>
                                <a href='profile.php'
                                   onmouseover=\"this.style.backgroundColor='#d8ff52'; this.style.borderColor='#d8ff52'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 14px rgba(198,255,77,0.35)';\"
                                   onmouseout=\"this.style.backgroundColor='#c6ff4d'; this.style.borderColor='#c6ff4d'; this.style.transform='translateY(0)'; this.style.boxShadow='none';\"
                                   style='display:inline-flex; align-items:center; padding:6px 18px 6px 8px; border-radius:999px; background-color:#c6ff4d; color:#032d0b; border:1.5px solid #c6ff4d; font-size:13.5px; font-weight:800; text-decoration:none; white-space:nowrap; transition:background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;'>
                                    ".$avatar_html."Welcome, ".$first_name."
                                </a>
                                <button
                                    type='button'
                                    onclick='openLogoutModal()'
                                    onmouseover=\"this.style.backgroundColor='#d8ff52'; this.style.borderColor='#d8ff52'; this.style.color='#032d0b'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 14px rgba(216,255,82,0.25)';\"
                                    onmouseout=\"this.style.backgroundColor='rgba(216,255,82,0.12)'; this.style.borderColor='rgba(216,255,82,0.65)'; this.style.color='#ecfccb'; this.style.transform='translateY(0)'; this.style.boxShadow='none';\"
                                    style='display:inline-flex; align-items:center; padding:8px 18px; border-radius:999px; background-color:rgba(216,255,82,0.12); color:#ecfccb; border:1.5px solid rgba(216,255,82,0.65); font-size:13px; font-weight:800; letter-spacing:0.6px; text-transform:uppercase; white-space:nowrap; cursor:pointer; transition:background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;'>
                                    LOGOUT
                                </button>
                            </div>";
                    } else {
                        echo "<button
                                type='button'
                                onclick='openLoginModal()'
                                onmouseover=\"this.style.backgroundColor='#d8ff52'; this.style.borderColor='#d8ff52'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 14px rgba(198,255,77,0.35)';\"
                                onmouseout=\"this.style.backgroundColor='#c6ff4d'; this.style.borderColor='#c6ff4d'; this.style.transform='translateY(0)'; this.style.boxShadow='none';\"
                                style='display:inline-flex; align-items:center; padding:8px 18px; border-radius:999px; background-color:#c6ff4d; color:#032d0b; border:1.5px solid #c6ff4d; font-size:13.5px; font-weight:800; text-decoration:none; white-space:nowrap; cursor:pointer; transition:background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;'>
                                LOGIN / REGISTER
                            </button>";
                    }
                ?>
            </div>
        </div>
    </nav>
</header>

<!-- LOGOUT MODAL -->
<div id="logoutModal" class="login-modal">
    <div class="login-box" style="text-align:center;">
        <span class="close-btn" onclick="closeLogoutModal()">&times;</span>

        <h2>Logout</h2>
        <p class="modal-subtitle">
            Are you sure you want to log out of your account?
        </p>

        <form action="php/logout.php" method="POST">
            <div style="display:flex; justify-content:center; gap:12px;">
                <button type="submit" class="login-btn" style="background:#dc3545;">
                    LOGOUT
                </button>

                <button
                    type="button"
                    class="login-btn"
                    style="background:#6c757d;"
                    onclick="closeLogoutModal()">
                    CANCEL
                </button>
            </div>
        </form>
    </div>
</div>

<?php
    if (isset($_SESSION['login_success']) && $_SESSION['login_success'] == true) {
        $welcome_name = htmlspecialchars(strtoupper((string)($_SESSION['first_name'] ?? 'PLAYER')), ENT_QUOTES, "UTF-8");
        unset($_SESSION['login_success']);

        echo "<div id='welcomeModal' class='login-modal' style='display:flex;'>
                <div class='login-box' style='text-align:center;'>
                    <span class='close-btn' onclick='closeWelcomeModal()'>&times;</span>

                    <h2>WELCOME PLAYER, ".$welcome_name."!</h2>
                    <p class='modal-subtitle'>
                        You're officially on the court with JZ Pickle Co. Book a court, join an open play session, or enter an upcoming tournament!
                    </p>

                    <button
                        type='button'
                        class='login-btn'
                        onclick='closeWelcomeModal()'>
                        LET'S PLAY
                    </button>
                </div>
            </div>";
    }
?>