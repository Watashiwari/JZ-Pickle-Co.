<?php

session_start();

$current_page = "faq";

?>

<!DOCTYPE html>
<html>
    <head>
        <title>FAQ | JZ Pickle Co.</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <!-- FAQ HERO -->
        <section class="faq-hero">
            <div class="container">
                <p class="faq-small">
                    SUPPORT CENTER
                </p>

                <h1>
                    Frequently Asked
                    <span>Questions</span>
                </h1>

                <p class="faq-description">
                    Find quick answers about court reservations, open play rotations,
                    tournament registrations, cancellations, and managing your player profile.
                </p>

                <!-- LIVE FAQ SEARCH -->
                <div style="max-width: 560px; margin: 26px auto 0;">
                    <input
                        type="text"
                        id="faqSearchInput"
                        placeholder="Search a question or keyword (e.g. cancel, tournament, profile)..."
                        onkeyup="filterFaqItems()"
                        style="width: 100%; padding: 14px 22px; border-radius: 999px; border: 2px solid rgba(198,255,77,0.55); background: rgba(255,255,255,0.96); color: #032d0b; font-size: 15px; outline: none; box-shadow: 0 8px 24px rgba(0,0,0,0.18);">
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section class="faq-section">
            <div class="container">
                <!-- CATEGORY FILTER PILLS -->
                <div class="d-flex justify-content-center flex-wrap gap-2 mb-4" id="faqCategoryPills">
                    <button type="button" class="btn btn-sm active-faq-pill" data-category="all" onclick="selectFaqCategory('all', this)" style="border-radius: 999px; padding: 8px 20px; font-weight: 700;">
                        All Questions
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm" data-category="bookings" onclick="selectFaqCategory('bookings', this)" style="border-radius: 999px; padding: 8px 20px; font-weight: 700;">
                        Courts &amp; Bookings
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm" data-category="play" onclick="selectFaqCategory('play', this)" style="border-radius: 999px; padding: 8px 20px; font-weight: 700;">
                        Open Play
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm" data-category="tournaments" onclick="selectFaqCategory('tournaments', this)" style="border-radius: 999px; padding: 8px 20px; font-weight: 700;">
                        Tournaments
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm" data-category="account" onclick="selectFaqCategory('account', this)" style="border-radius: 999px; padding: 8px 20px; font-weight: 700;">
                        Account &amp; Profile
                    </button>
                </div>

                <div class="accordion" id="faqAccordion">
                    <!-- 1. BOOKINGS -->
                    <div class="accordion-item" data-category="bookings">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How do I book a pickleball court?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Go to the <a href="courts.php" style="color: #14532d; font-weight: 700;">Courts</a> page, browse or search available venues across Cavite, select your preferred court, choose your playing date, start time, and duration, and confirm your reservation. Your booking will immediately appear under <strong>My Bookings</strong> on your Profile page.
                            </div>
                        </div>
                    </div>

                    <!-- 2. ACCOUNT -->
                    <div class="accordion-item" data-category="account">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Do I need an account before booking or joining events?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. Creating a free JZ Pickle Co. account lets you reserve courts, join Open Play rotations, register for tournaments, and track all of your upcoming and completed schedules in one personal dashboard.
                            </div>
                        </div>
                    </div>

                    <!-- 3. CANCEL BOOKINGS / REGISTRATIONS / OPEN PLAY -->
                    <div class="accordion-item" data-category="bookings">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Can I cancel a court booking, tournament registration, or open play session?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. Open your <a href="profile.php" style="color: #14532d; font-weight: 700;">Profile</a> page and scroll to the matching section:
                                <ul class="mt-2 mb-0">
                                    <li><strong>My Bookings:</strong> Click <strong>CANCEL BOOKING</strong> on any <em>Pending</em> reservation.</li>
                                    <li><strong>My Registrations:</strong> Click <strong>CANCEL REGISTRATION</strong> on any upcoming tournament entry.</li>
                                    <li><strong>My Open Play Sessions:</strong> Click <strong>LEAVE SESSION</strong> to free up your slot before the session date.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- 4. OPEN PLAY -->
                    <div class="accordion-item" data-category="play">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                How does Open Play work, and do I need a partner?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You do not need a partner or a full foursome to join Open Play. Visit <a href="join_play.php" style="color: #14532d; font-weight: 700;">Join Open Play</a>, filter by court or session title, check the skill level and open player slots, and click <strong>JOIN SESSION</strong> to reserve your spot in the rotation.
                            </div>
                        </div>
                    </div>

                    <!-- 5. TOURNAMENTS -->
                    <div class="accordion-item" data-category="tournaments">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                How do I register for a tournament and enter a doubles partner?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Visit the <a href="tournaments.php" style="color: #14532d; font-weight: 700;">Tournaments</a> page and click <strong>REGISTER</strong> on any upcoming event. A registration popup will pre-fill your account details and let you select your <strong>Division / Skill Level</strong> (Beginner / Novice, Intermediate, or Advanced / Open) and optionally enter your <strong>Doubles Partner Name</strong>.
                            </div>
                        </div>
                    </div>

                    <!-- 6. COMPLETED STATUS -->
                    <div class="accordion-item" data-category="tournaments">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                What happens to my registrations and sessions after the event date passes?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Once the scheduled tournament or Open Play date has passed, your entry on <a href="profile.php" style="color: #14532d; font-weight: 700;">My Profile</a> automatically updates its status to <strong>Completed</strong> so you can keep a clean history of the events you have played.
                            </div>
                        </div>
                    </div>

                    <!-- 7. EDIT PROFILE & PHOTO -->
                    <div class="accordion-item" data-category="account">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                                How do I upload or update my profile picture and account details?
                            </button>
                        </h2>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can upload a profile photo when creating your account or add/change it anytime by going to <a href="profile.php" style="color: #14532d; font-weight: 700;">My Profile</a> and clicking <strong>Edit Profile</strong>. There you can update your name, username, email, contact number, city, province, password, and profile picture (JPG, PNG, or WEBP up to 5MB).
                            </div>
                        </div>
                    </div>

                    <!-- 8. CONTACT -->
                    <div class="accordion-item" data-category="account">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                                How can I contact JZ Pickle Co. for court partnerships or event inquiries?
                            </button>
                        </h2>
                        <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can reach our team using the contact details listed in the footer at the bottom of every page for court listing inquiries, tournament partnerships, or account support.
                            </div>
                        </div>
                    </div>
                </div>

                <p id="faqNoResults" class="text-center text-muted mt-4" style="display: none;">
                    No matching questions found. Try another keyword or click <strong>All Questions</strong>.
                </p>

                <!-- STILL HAVE QUESTIONS BOX -->
                <div style="background: #ffffff; border-radius: 22px; padding: 34px 28px; margin-top: 44px; text-align: center; box-shadow: 0 10px 28px rgba(3, 45, 11, 0.08); border-top: 4px solid #14532d;">
                    <h3 style="color: #032d0b; font-weight: 800; font-size: 24px; margin-bottom: 8px;">
                        Ready to Hit the Court?
                    </h3>
                    <p style="color: #4b5563; font-size: 15px; max-width: 540px; margin: 0 auto 22px;">
                        Explore available courts across Cavite, join an upcoming Open Play session, or check your active schedules on your profile.
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="courts.php" class="btn">
                            BROWSE COURTS
                        </a>
                        <a href="join_play.php" class="btn" style="background: #032d0b; color: #c6ff4d;">
                            JOIN OPEN PLAY
                        </a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="profile.php" class="btn" style="background: #dcfce7; color: #14532d;">
                                MY PROFILE
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <?php include "includes/footer.php"; ?>
        <?php include "php/login_modal.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/login_modal.js"></script>
        <script src="js/navbar.js"></script>
        <script src="js/scroll.js"></script>
    </body>
</html>