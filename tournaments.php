<?php

session_start();

include "php/connection.php";

$current_page = "tournaments";

$sql = "SELECT
            tournaments.*,
            courts.court_name
        FROM tournaments
        INNER JOIN courts
        ON tournaments.court_id = courts.court_id
        WHERE tournaments.status = 'Upcoming'
        ORDER BY tournaments.tournament_date ASC";

$stmt = sqlsrv_query($conn, $sql);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Tournaments | JZ Pickle Co.</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Your CSS -->
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <!-- TOURNAMENT HERO -->
        <section class="tournament-hero">
            <div class="tournament-overlay"></div>

            <div class="tournament-content">
                <span class="tournament-tag">
                    TOURNAMENT EVENTS
                </span>

                <h1>
                    COMPETE.<br>
                    <span>PLAY TO WIN.</span>
                </h1>

                <p>
                    Join exciting pickleball tournaments, challenge
                    skilled opponents, and compete for amazing prizes
                    across the country.
                </p>

                <div class="tournament-buttons">
                    <a href="#upcoming-tournaments" class="btn">
                        REGISTER NOW
                    </a>

                    <a href="courts.php" class="outline-btn">
                        FIND COURTS
                    </a>
                </div>
            </div>
        </section>

        <!-- UPCOMING TOURNAMENTS -->
        <section class="tournament-section" id="upcoming-tournaments">
            <div class="container">
                <h2>UPCOMING TOURNAMENTS</h2>

                <div class="tournament-grid">
                    <?php
                        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                            $tournament_id = (int)$row['tournament_id'];
                            $tournament_name_raw = (string)$row['tournament_name'];
                            $court_name_raw = (string)$row['court_name'];
                            $fee_formatted = number_format((float)$row['registration_fee'], 0);

                            $tournament_name = htmlspecialchars($tournament_name_raw, ENT_QUOTES, 'UTF-8');
                            $court_name = htmlspecialchars($court_name_raw, ENT_QUOTES, 'UTF-8');
                            $description = htmlspecialchars((string)$row['description'], ENT_QUOTES, 'UTF-8');
                            $max_players = (int)$row['max_players'];

                            $t_date = ($row['tournament_date'] instanceof DateTimeInterface)
                                ? $row['tournament_date']->format("Y-m-d")
                                : date("Y-m-d", strtotime((string)$row['tournament_date']));
                            $day = date("d", strtotime($t_date));
                            $month = strtoupper(date("M", strtotime($t_date)));
                            $date_label = $day . " " . $month;

                            $js_name = htmlspecialchars(json_encode($tournament_name_raw), ENT_QUOTES, 'UTF-8');
                            $js_date = htmlspecialchars(json_encode($date_label), ENT_QUOTES, 'UTF-8');
                            $js_court = htmlspecialchars(json_encode($court_name_raw), ENT_QUOTES, 'UTF-8');
                            $js_fee = htmlspecialchars(json_encode($fee_formatted), ENT_QUOTES, 'UTF-8');

                            echo "<div class='tournament-card'>
                                    <div class='tournament-date'>
                                        <span>".$day."</span>
                                        <p>".$month."</p>
                                    </div>

                                    <h3>".$tournament_name."</h3>
                                    <p>📍 ".$court_name."</p>
                                    <p>📝 ".$description."</p>
                                    <p>👥 Max Players: ".$max_players."</p>
                                    <h4>₱".$fee_formatted." Registration Fee</h4>";

                            if (isset($_SESSION['user_id'])) {
                                echo "<a href='#' onclick='openJoinTournamentModal(".$js_name.", ".$js_date.", ".$js_court.", ".$js_fee.", ".$tournament_id."); return false;' class='btn'>REGISTER</a>";
                            } else {
                                echo "<a href='#' onclick='openLoginModal(); return false;' class='btn'>REGISTER</a>";
                            }

                            echo "</div>";
                        }

                        // Three default tournament cards
                        $default_tournaments = [
                            [
                                'day' => '18',
                                'month' => 'JUN',
                                'name' => 'Cavite Classic Doubles',
                                'court' => 'The Pickle Yard, Dasmarinas',
                                'description' => 'Open Doubles Division for All Skill Levels',
                                'max_players' => 40,
                                'fee' => '550'
                            ],
                            [
                                'day' => '22',
                                'month' => 'AUG',
                                'name' => 'Dasma Smash Invitational',
                                'court' => 'Positive Ground Pickleball',
                                'description' => 'Intermediate to Advanced Mixed Doubles',
                                'max_players' => 48,
                                'fee' => '700'
                            ],
                            [
                                'day' => '14',
                                'month' => 'NOV',
                                'name' => 'JZ Year-End Grand Slam',
                                'court' => 'Pickle 211, Dasmarinas',
                                'description' => 'Championship Bracket & Open Social Division',
                                'max_players' => 64,
                                'fee' => '850'
                            ]
                        ];

                        foreach ($default_tournaments as $item) {
                            $date_label = $item['day'] . " " . $item['month'];
                            $js_name = htmlspecialchars(json_encode($item['name']), ENT_QUOTES, 'UTF-8');
                            $js_date = htmlspecialchars(json_encode($date_label), ENT_QUOTES, 'UTF-8');
                            $js_court = htmlspecialchars(json_encode($item['court']), ENT_QUOTES, 'UTF-8');
                            $js_fee = htmlspecialchars(json_encode((string)$item['fee']), ENT_QUOTES, 'UTF-8');

                            echo "<div class='tournament-card'>
                                    <div class='tournament-date'>
                                        <span>".$item['day']."</span>
                                        <p>".$item['month']."</p>
                                    </div>

                                    <h3>".htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8')."</h3>
                                    <p>📍 ".htmlspecialchars($item['court'], ENT_QUOTES, 'UTF-8')."</p>
                                    <p>📝 ".htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8')."</p>
                                    <p>👥 Max Players: ".(int)$item['max_players']."</p>
                                    <h4>₱".$item['fee']." Registration Fee</h4>";

                            if (isset($_SESSION['user_id'])) {
                                echo "<a href='#' onclick='openJoinTournamentModal(".$js_name.", ".$js_date.", ".$js_court.", ".$js_fee.", 0); return false;' class='btn'>REGISTER</a>";
                            } else {
                                echo "<a href='#' onclick='openLoginModal(); return false;' class='btn'>REGISTER</a>";
                            }

                            echo "</div>";
                        }
                    ?>
                </div>
            </div>
        </section>

        <!-- JOIN TOURNAMENT POPUP MODAL (SAME UI AS LOGIN MODAL) -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <div id="joinTournamentModal" class="login-modal">
                <div class="login-box register-box">
                    <span class="close-btn" onclick="closeJoinTournamentModal()">&times;</span>

                    <h2 id="joinTournamentTitle" style="margin-bottom: 6px;">Join Tournament</h2>
                    <p class="modal-subtitle" id="joinTournamentMeta" style="margin-bottom: 20px;">
                        Complete your registration for this tournament.
                    </p>

                    <form action="php/register_tournament.php" method="POST">
                        <input type="hidden" name="tournament_id" id="joinTournamentIdInput" value="">
                        <input type="hidden" name="tournament_name" id="joinTournamentNameInput" value="">

                        <div class="form-group">
                            <label>Full Name</label>
                            <input
                                type="text"
                                value="<?php echo htmlspecialchars(trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? '')), ENT_QUOTES, 'UTF-8'); ?>"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input
                                type="email"
                                value="<?php echo htmlspecialchars((string)($_SESSION['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label>Contact Number</label>
                            <input
                                type="text"
                                value="<?php echo htmlspecialchars((string)($_SESSION['contact_number'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label>Division / Skill Level <span class="required">*</span></label>
                            <select name="division" required>
                                <option value="">Choose Division</option>
                                <option value="Beginner / Novice">Beginner / Novice</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Advanced / Open">Advanced / Open</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Partner Name (Optional)</label>
                            <input type="text" name="partner_name" placeholder="Doubles partner name (if applicable)">
                        </div>

                        <button type="submit" class="login-btn">CONFIRM REGISTRATION</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- TOURNAMENT REGISTRATION POPUP (CONFIRMED / ALREADY REGISTERED) -->
        <?php if (isset($_GET['register'])): ?>
            <?php
                $r_status = $_GET['register'];
                $r_event = isset($_GET['event']) ? htmlspecialchars($_GET['event'], ENT_QUOTES, 'UTF-8') : 'the tournament';

                if ($r_status === 'success') {
                    $r_icon = '✓';
                    $r_heading = 'Registration Confirmed!';
                    $r_text = "You are now registered for <strong>{$r_event}</strong>! See you on the court.";
                    $r_bg = '#28a745';
                    $r_border = '#14532d';
                } elseif ($r_status === 'already') {
                    $r_icon = '!';
                    $r_heading = 'Already Registered';
                    $r_text = "You are already registered for <strong>{$r_event}</strong>.";
                    $r_bg = '#d97706';
                    $r_border = '#d97706';
                } else {
                    $r_icon = '✕';
                    $r_heading = 'Registration Failed';
                    $r_text = "Unable to register for <strong>{$r_event}</strong>. Please try again.";
                    $r_bg = '#dc2626';
                    $r_border = '#dc2626';
                }
            ?>

            <div class="popup-overlay" id="tournamentRegisterPopup" style="display: flex; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.65); align-items: center; justify-content: center; z-index: 20000;">
                <div class="popup-box" style="display: block; background: #ffffff; border-radius: 20px; padding: 36px 30px; max-width: 450px; width: 92%; text-align: center; border-top: 5px solid <?php echo $r_border; ?>; box-shadow: 0 18px 45px rgba(0, 0, 0, 0.35);">
                    <div class="success-icon" style="background: <?php echo $r_bg; ?>; color: #ffffff; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; width: 72px; height: 72px; font-size: 36px; font-weight: 800; margin: 0 auto 18px;">
                        <?php echo $r_icon; ?>
                    </div>

                    <h2 style="color: #032d0b; font-size: 26px; font-weight: 800; margin-bottom: 12px;">
                        <?php echo $r_heading; ?>
                    </h2>

                    <p style="color: #374151; font-size: 15.5px; line-height: 1.6; margin-bottom: 24px;">
                        <?php echo $r_text; ?>
                    </p>

                    <button type="button" class="btn w-100" onclick="closeRegisterPopup()">
                        AWESOME, GOT IT!
                    </button>
                </div>
            </div>
        <?php endif; ?>

        <!-- FOOTER -->
        <?php include "includes/footer.php"; ?>
        <?php include "php/login_modal.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/login_modal.js"></script>
        <script src="js/navbar.js"></script>
    </body>
</html>