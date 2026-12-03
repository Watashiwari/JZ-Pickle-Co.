<?php

session_start();

include "php/connection.php";

$current_page = "about";

// FETCH LIVE PLATFORM STATS FROM SQL SERVER
$total_courts = 0;
$total_players = 0;
$total_tournaments = 0;
$total_open_play = 0;

$c_stmt = sqlsrv_query($conn, "SELECT COUNT(*) AS cnt FROM courts");
if ($c_stmt !== false && ($r = sqlsrv_fetch_array($c_stmt, SQLSRV_FETCH_ASSOC))) {
    $total_courts = (int)$r['cnt'];
}

$u_stmt = sqlsrv_query($conn, "SELECT COUNT(*) AS cnt FROM users");
if ($u_stmt !== false && ($r = sqlsrv_fetch_array($u_stmt, SQLSRV_FETCH_ASSOC))) {
    $total_players = (int)$r['cnt'];
}

$t_stmt = sqlsrv_query($conn, "SELECT COUNT(*) AS cnt FROM tournaments");
if ($t_stmt !== false && ($r = sqlsrv_fetch_array($t_stmt, SQLSRV_FETCH_ASSOC))) {
    $total_tournaments = (int)$r['cnt'];
}

$p_stmt = sqlsrv_query($conn, "SELECT COUNT(*) AS cnt FROM open_play_sessions");
if ($p_stmt !== false && ($r = sqlsrv_fetch_array($p_stmt, SQLSRV_FETCH_ASSOC))) {
    $total_open_play = (int)$r['cnt'];
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>About | JZ Pickle Co.</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Your CSS -->
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <!-- ABOUT HERO -->
        <section class="about-hero">
            <div class="about-overlay"></div>
            <div class="about-content">
                <span class="about-tag">
                    ABOUT JZ PICKLE CO.
                </span>

                <h1>
                    BUILDING THE<br>
                    <span>PICKLEBALL COMMUNITY</span>
                </h1>

                <p>
                    JZ Pickle Co. connects players across Cavite and beyond with
                    quality courts, open play sessions, and competitive tournaments—all
                    in one seamless platform.
                </p>

                <div class="about-buttons d-flex justify-content-center gap-3 flex-wrap">
                    <a href="courts.php" class="btn">
                        FIND A COURT
                    </a>
                    <a href="play.php" class="outline-btn">
                        JOIN OPEN PLAY
                    </a>
                </div>
            </div>
        </section>

        <!-- COMMUNITY IMPACT / LIVE STATS -->
        <section style="background: #032d0b; padding: 48px 0; color: #ffffff;">
            <div class="container">
                <div class="row g-4 text-center">
                    <div class="col-6 col-md-3">
                        <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(198,255,77,0.28); border-radius: 18px; padding: 24px 16px;">
                            <div style="font-size: 36px; font-weight: 800; color: #c6ff4d; line-height: 1.1;">
                                <?php echo max($total_courts, 1); ?>+
                            </div>
                            <div style="font-size: 13.5px; letter-spacing: 0.6px; text-transform: uppercase; color: #e5e7eb; margin-top: 6px; font-weight: 700;">
                                Partner Courts
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(198,255,77,0.28); border-radius: 18px; padding: 24px 16px;">
                            <div style="font-size: 36px; font-weight: 800; color: #c6ff4d; line-height: 1.1;">
                                <?php echo max($total_players, 1); ?>+
                            </div>
                            <div style="font-size: 13.5px; letter-spacing: 0.6px; text-transform: uppercase; color: #e5e7eb; margin-top: 6px; font-weight: 700;">
                                Registered Players
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(198,255,77,0.28); border-radius: 18px; padding: 24px 16px;">
                            <div style="font-size: 36px; font-weight: 800; color: #c6ff4d; line-height: 1.1;">
                                <?php echo max($total_open_play, 1); ?>+
                            </div>
                            <div style="font-size: 13.5px; letter-spacing: 0.6px; text-transform: uppercase; color: #e5e7eb; margin-top: 6px; font-weight: 700;">
                                Open Play Sessions
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(198,255,77,0.28); border-radius: 18px; padding: 24px 16px;">
                            <div style="font-size: 36px; font-weight: 800; color: #c6ff4d; line-height: 1.1;">
                                <?php echo max($total_tournaments + 3, 3); ?>+
                            </div>
                            <div style="font-size: 13.5px; letter-spacing: 0.6px; text-transform: uppercase; color: #e5e7eb; margin-top: 6px; font-weight: 700;">
                                Tournaments Hosted
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- WHO WE ARE & OUR STORY -->
        <section class="about-section">
            <div class="container">
                <div class="about-wrapper">
                    <div class="about-text">
                        <span style="display: inline-block; font-size: 12.5px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; color: #15803d; margin-bottom: 8px;">
                            OUR STORY
                        </span>
                        <h2>Who We Are</h2>

                        <p>
                            JZ Pickle Co. started with a simple goal in Cavite: make
                            getting onto a pickleball court as effortless as stepping
                            up to the kitchen line. Instead of juggling scattered
                            messages and uncertain schedules, players can check real-time
                            court availability, reserve hours, and lock in their spots
                            in seconds.
                        </p>

                        <p>
                            Whether you are picking up a paddle for the very first time
                            in Dasmariñas or Imus, looking for a lively weekday Open Play
                            rotation, or entering a weekend doubles bracket, JZ Pickle Co.
                            brings every part of your game under one roof.
                        </p>

                        <div style="margin-top: 22px; padding: 18px 20px; background: #f0fdf4; border-left: 4px solid #14532d; border-radius: 12px;">
                            <strong style="color: #032d0b; display: block; margin-bottom: 4px;">
                                Built for Every Skill Level
                            </strong>
                            <span style="color: #374151; font-size: 14.5px;">
                                From Beginner / Novice rallies to Intermediate and Advanced
                                Open brackets, every player has a place on our courts.
                            </span>
                        </div>
                    </div>

                    <div class="about-highlights">
                        <div class="highlight-box">
                            <h3>🏟️ Instant Court Booking</h3>
                            <p>
                                Browse courts across Cavite, pick your date and duration,
                                and manage your reservations directly from your profile.
                            </p>
                        </div>

                        <div class="highlight-box">
                            <h3>🤝 Open Play Sessions</h3>
                            <p>
                                Join scheduled social and competitive rotations matched to
                                your skill level—no full foursome required.
                            </p>
                        </div>

                        <div class="highlight-box">
                            <h3>🏆 Local Tournaments</h3>
                            <p>
                                Register solo or with a doubles partner for upcoming
                                invitational events, classics, and grand slams.
                            </p>
                        </div>

                        <div class="highlight-box">
                            <h3>📊 Player Dashboard</h3>
                            <p>
                                Track your upcoming court bookings, tournament entries,
                                and open play history in one personalized hub.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- MISSION & VISION -->
        <section class="mission-section">
            <div class="container">
                <h2>MISSION & VISION</h2>

                <div class="mission-grid">
                    <div class="mission-card">
                        <h3>OUR MISSION</h3>
                        <p>
                            To provide a reliable, player-first platform that connects
                            pickleball enthusiasts with quality courts, organized open
                            play sessions, and competitive tournaments across the country.
                        </p>
                    </div>

                    <div class="mission-card">
                        <h3>OUR VISION</h3>
                        <p>
                            To become the leading grassroots pickleball hub in the
                            Philippines—inspiring players of every age and background to
                            stay active, build friendships, and grow the sport together.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CORE VALUES / WHY PLAY WITH US -->
        <section style="padding: 70px 0; background: #f8faf8;">
            <div class="container">
                <div class="text-center mb-5">
                    <span style="display: inline-block; font-size: 12.5px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; color: #15803d; margin-bottom: 6px;">
                        WHAT DRIVES US
                    </span>
                    <h2 style="color: #032d0b; font-weight: 800; font-size: 34px;">
                        OUR CORE VALUES
                    </h2>
                </div>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div style="background: #ffffff; border-radius: 18px; padding: 30px 26px; height: 100%; box-shadow: 0 8px 24px rgba(3,45,11,0.06); border-top: 4px solid #14532d;">
                            <div style="font-size: 30px; margin-bottom: 12px;">⚡</div>
                            <h3 style="color: #032d0b; font-weight: 800; font-size: 20px; margin-bottom: 10px;">
                                Accessibility First
                            </h3>
                            <p style="color: #4b5563; font-size: 15px; line-height: 1.65; margin: 0;">
                                Transparent hourly rates, clear skill brackets, and simple
                                online booking remove the friction between wanting to play
                                and stepping onto the court.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div style="background: #ffffff; border-radius: 18px; padding: 30px 26px; height: 100%; box-shadow: 0 8px 24px rgba(3,45,11,0.06); border-top: 4px solid #84cc16;">
                            <div style="font-size: 30px; margin-bottom: 12px;">💚</div>
                            <h3 style="color: #032d0b; font-weight: 800; font-size: 20px; margin-bottom: 10px;">
                                Welcoming Sportsmanship
                            </h3>
                            <p style="color: #4b5563; font-size: 15px; line-height: 1.65; margin: 0;">
                                Pickleball thrives on camaraderie. Whether it is your first
                                dink or your fiftieth tournament match, every player is
                                treated with respect and enthusiasm.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div style="background: #ffffff; border-radius: 18px; padding: 30px 26px; height: 100%; box-shadow: 0 8px 24px rgba(3,45,11,0.06); border-top: 4px solid #14532d;">
                            <div style="font-size: 30px; margin-bottom: 12px;">🎯</div>
                            <h3 style="color: #032d0b; font-weight: 800; font-size: 20px; margin-bottom: 10px;">
                                Growth & Competition
                            </h3>
                            <p style="color: #4b5563; font-size: 15px; line-height: 1.65; margin: 0;">
                                From casual Open Play drills to structured bracket
                                tournaments, we give local players clear pathways to test
                                their skills and level up.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CALL TO ACTION -->
        <section class="about-cta">
            <div class="container">
                <h2>READY TO START PLAYING?</h2>
                <p>
                    Join the growing JZ Pickle Co. community and experience
                    pickleball like never before.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="courts.php" class="btn">
                        FIND A COURT
                    </a>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="#" onclick="openRegisterModal(); return false;" class="outline-btn">
                            CREATE FREE ACCOUNT
                        </a>
                    <?php else: ?>
                        <a href="tournaments.php" class="outline-btn">
                            EXPLORE TOURNAMENTS
                        </a>
                    <?php endif; ?>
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