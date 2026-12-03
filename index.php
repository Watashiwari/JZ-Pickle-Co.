<?php

session_start();

include "php/connection.php";

$sql = "SELECT TOP 3 *
        FROM courts
        WHERE status = 'Available'
        AND (
            location LIKE '%Dasmarinas%'
            OR location LIKE '%Imus%'
            OR location LIKE '%Bacoor%'
        )
        ORDER BY
            CASE
                WHEN location LIKE '%Dasmarinas%' THEN 1
                WHEN location LIKE '%Imus%' THEN 2
                WHEN location LIKE '%Bacoor%' THEN 3
            END";

$stmt = sqlsrv_query($conn, $sql);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

$open_login = false;
$current_page = "home";

if (isset($_GET['login']) && $_GET['login'] == "required") {
    $open_login = true;
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>JZ Pickle Co.</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <!-- HOME PAGE -->
        <section class="hero">
            <div class="overlay"></div>
            <div class="hero-content">
                <div class="hero-top">
                    <span>PLAY</span>
                    <span>CONNECT</span>
                    <span>COMPETE</span>
                </div>

                <h1>LET'S PLAY.</h1>

                <h2>
                    BOOK YOUR COURT.<br>
                    OWN THE GAME.
                </h2>

                <p>
                    Find courts, join open play, train with coaches,
                    and compete with the community.
                </p>

                <a href="courts.php" class="hero-btn">
                    EXPLORE NOW →
                </a>
            </div>
        </section>

        <!-- SERVICES -->
        <section class="services">
            <div class="container">
                <div class="section-title">
                    <h2>OUR SERVICES</h2>
                    <p>
                        Everything you need to enjoy pickleball in one place.
                    </p>
                </div>

                <div class="services-grid">
                    <!-- COURTS -->
                    <div class="service-card">
                        <img src="images/explore_bg.png" alt="Courts">
                        <div class="service-info">
                            <h3>COURTS</h3>
                            <p>
                                Browse available courts and reserve your preferred schedule.
                            </p>
                            <a href="courts.php">VIEW COURTS →</a>
                        </div>
                    </div>

                    <!-- PLAY -->
                    <div class="service-card">
                        <img src="images/play_bg.png" alt="Play">
                        <div class="service-info">
                            <h3>PLAY</h3>
                            <p>
                                Join open play sessions and connect with fellow players.
                            </p>
                            <a href="play.php">EXPLORE PLAY →</a>
                        </div>
                    </div>

                    <!-- TOURNAMENT -->
                    <div class="service-card">
                        <img src="images/tournaments_bg.png" alt="Tournament">
                        <div class="service-info">
                            <h3>TOURNAMENTS</h3>
                            <p>
                                Register for exciting tournaments and compete with others.
                            </p>
                            <a href="tournaments.php">REGISTER →</a>
                        </div>
                    </div>

                    <!-- ABOUT -->
                    <div class="service-card">
                        <img src="images/about_bg.png" alt="About">
                        <div class="service-info">
                            <h3>ABOUT</h3>
                            <p>
                                Learn more about JZ Pickle Co., our story, and our pickleball community.
                            </p>
                            <a href="about.php">LEARN MORE →</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FEATURED COURTS -->
        <section class="featured-courts">
            <div class="container">
                <div class="section-title">
                    <h2>FEATURED COURTS</h2>
                    <p>
                        Discover some of our most popular pickleball courts.
                    </p>
                </div>

                <div class="courts-grid">
                    <?php
                        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                            $court_id = $row['court_id'];
                            $court_name = $row['court_name'];
                            $location = $row['location'];
                            $hourly_rate = number_format($row['hourly_rate'], 2);
                            $status = $row['status'];
                            $image = $row['image'];

                            echo "<div class='court-card'>
                                    <img src='images/".$image."' alt='".$court_name."'>
                                    <div class='court-info'>
                                        <h3>".$court_name."</h3>
                                        <p class='location'>📍 ".$location."</p>
                                        <h4>₱".$hourly_rate."/hour</h4>
                                        <p>Status: ".$status."</p>";

                            if (isset($_SESSION['user_id'])) {
                                echo "<a href='booking.php?court_id=".$court_id."' class='btn'>BOOK NOW</a>";
                            } else {
                                echo "<a href='#' onclick='openLoginModal()' class='btn'>BOOK NOW</a>";
                            }

                            echo "</div>
                                </div>";
                        }
                    ?>
                </div>

                <div class="view-all">
                    <a href="courts.php" class="btn">
                        VIEW ALL COURTS
                    </a>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <?php include "includes/footer.php"; ?>
        <?php include "php/login_modal.php"; ?>

        <script>
            window.addEventListener("load", function () {
                <?php
                    if (isset($_GET["register_error"])) {
                        echo "openRegisterModal();";
                    }

                    if (isset($_GET["login_error"])) {
                        echo "openLoginModal();";
                    }

                    if (isset($_GET["login"])) {
                        echo "openLoginModal();";
                    }
                ?>
            });
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/login_modal.js"></script>
        <script src="js/navbar.js"></script>
    </body>
</html>