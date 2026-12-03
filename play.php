<?php

session_start();

$current_page = "play";

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Play | JZ Pickle Co.</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Your CSS -->
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <!-- PLAY HERO -->
        <section class="play-hero">
            <div class="play-overlay"></div>

            <div class="play-content">
                <p class="play-small">
                    PLAY &amp; COMMUNITY
                </p>

                <h1>
                    JOIN A GAME.<br>
                    <span>EVERY DAY.</span>
                </h1>

                <p class="play-description">
                    From beginner socials to competitive matches,
                    find your level and play with the pickleball community.
                </p>

                <!-- HERO BUTTONS -->
                <div class="play-buttons">
                    <a href="#open-play" class="btn">
                        EXPLORE SESSIONS →
                    </a>

                    <a href="tournaments.php" class="outline-btn">
                        VIEW TOURNAMENTS
                    </a>
                </div>

                <!-- COMMUNITY FEATURES -->
                <div class="play-features">
                    <!-- Open Play -->
                    <div class="feature-box card-rise delay-1">
                        <h3>🏓</h3>
                        <h4>Open Play</h4>
                        <p>
                            Join friendly pickleball sessions for players of every skill level.
                        </p>
                        <a href="#open-play">
                            Explore →
                        </a>
                    </div>

                    <!-- Tournament -->
                    <div class="feature-box card-rise delay-2">
                        <h3>🏆</h3>
                        <h4>Tournaments</h4>
                        <p>
                            Register for upcoming pickleball tournaments.
                        </p>
                        <a href="tournaments.php">
                            View →
                        </a>
                    </div>

                    <!-- Reserve Court -->
                    <div class="feature-box card-rise delay-3">
                        <h3>📍</h3>
                        <h4>Reserve Court</h4>
                        <p>
                            Book your preferred court in just a few clicks.
                        </p>
                        <a href="courts.php">
                            Reserve →
                        </a>
                    </div>

                    <!-- Community -->
                    <div class="feature-box card-rise delay-4">
                        <h3>🤝</h3>
                        <h4>Community</h4>
                        <p>
                            Meet players and enjoy social pickleball sessions.
                        </p>
                        <a href="#community-tips">
                            Learn More →
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- OPEN PLAY -->
        <section class="play-section" id="open-play">
            <div class="container">
                <h2>OPEN PLAY SESSIONS</h2>

                <div class="play-grid">
                    <!-- Card 1 -->
                    <div class="play-card">
                        <h3>Beginner Open Play</h3>
                        <p>📍 Manila Pickleball Club</p>
                        <p>🕒 Saturday | 8:00 AM - 10:00 AM</p>
                        <p>👥 Beginner Friendly</p>

                        <?php
                            if (isset($_SESSION['user_id'])) {
                                echo "<a href='#' onclick=\"openOpenPlayModal('Beginner Open Play', 'Manila Pickleball Club', 'Saturday | 8:00 AM - 10:00 AM', 'Beginner Friendly'); return false;\" class='btn'>VIEW SESSIONS</a>";
                            } else {
                                echo "<a href='#' onclick='openLoginModal(); return false;' class='btn'>LOGIN TO JOIN</a>";
                            }
                        ?>
                    </div>

                    <!-- Card 2 -->
                    <div class="play-card">
                        <h3>Weekend Pickleball Meetup</h3>
                        <p>📍 Cebu Pickleball Arena</p>
                        <p>🕒 Sunday | 3:00 PM - 5:00 PM</p>
                        <p>👥 All Skill Levels</p>

                        <?php
                            if (isset($_SESSION['user_id'])) {
                                echo "<a href='#' onclick=\"openOpenPlayModal('Weekend Pickleball Meetup', 'Cebu Pickleball Arena', 'Sunday | 3:00 PM - 5:00 PM', 'All Skill Levels'); return false;\" class='btn'>VIEW SESSIONS</a>";
                            } else {
                                echo "<a href='#' onclick='openLoginModal(); return false;' class='btn'>LOGIN TO JOIN</a>";
                            }
                        ?>
                    </div>

                    <!-- Card 3 -->
                    <div class="play-card">
                        <h3>Competitive Play</h3>
                        <p>📍 Philippine Pickleball Academy</p>
                        <p>🕒 Friday | 6:00 PM - 8:00 PM</p>
                        <p>👥 Advanced Players</p>

                        <?php
                            if (isset($_SESSION['user_id'])) {
                                echo "<a href='#' onclick=\"openOpenPlayModal('Competitive Play', 'Philippine Pickleball Academy', 'Friday | 6:00 PM - 8:00 PM', 'Advanced Players'); return false;\" class='btn'>VIEW SESSIONS</a>";
                            } else {
                                echo "<a href='#' onclick='openLoginModal(); return false;' class='btn'>LOGIN TO JOIN</a>";
                            }
                        ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- OPEN PLAY MODAL (SAME UI AS LOGIN MODAL) -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <div id="openPlayModal" class="login-modal">
                <div class="login-box" style="max-width: 480px; text-align: center;">
                    <span class="close-btn" onclick="closeOpenPlayModal()">&times;</span>

                    <h2 id="openPlayModalTitle" style="margin-bottom: 8px;">Open Play Sessions</h2>
                    <p class="modal-subtitle" id="openPlayModalSubtitle" style="margin-bottom: 22px;">
                        View available open play sessions and reserve your spot.
                    </p>

                    <div style="background: #f2f9f4; border: 1px solid #d4e8da; border-radius: 14px; padding: 16px 18px; margin-bottom: 22px; text-align: left;">
                        <p style="margin-bottom: 6px; color: #032d0b; font-weight: 700;">
                            📍 Venue: <span id="openPlayModalVenue" style="font-weight: 500; color: #374151;"></span>
                        </p>
                        <p style="margin-bottom: 6px; color: #032d0b; font-weight: 700;">
                            🕒 Schedule: <span id="openPlayModalSchedule" style="font-weight: 500; color: #374151;"></span>
                        </p>
                        <p style="margin-bottom: 0; color: #032d0b; font-weight: 700;">
                            👥 Skill Level: <span id="openPlayModalSkill" style="font-weight: 500; color: #374151;"></span>
                        </p>
                    </div>

                    <a href="join_play.php" id="openPlayProceedBtn" class="login-btn" style="display: block; text-decoration: none;">
                        PROCEED TO JOIN PLAY →
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- FOOTER -->
        <?php include "includes/footer.php"; ?>

        <!-- LOGIN MODAL -->
        <?php include "php/login_modal.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/login_modal.js"></script>
        <script src="js/navbar.js"></script>
    </body>
</html>