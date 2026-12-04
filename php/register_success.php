<?php
session_start();

$created = $_SESSION['newly_registered_user'] ?? null;

// Fallback if fields were stored directly in $_SESSION during registration
if (!$created && !empty($_SESSION['username'])) {
    $created = [
        'first_name'     => $_SESSION['first_name'] ?? '',
        'last_name'      => $_SESSION['last_name'] ?? '',
        'username'       => $_SESSION['username'] ?? '',
        'email'          => $_SESSION['email'] ?? '',
        'contact_number' => $_SESSION['contact_number'] ?? '',
        'city'           => $_SESSION['city'] ?? '',
        'province'       => $_SESSION['province'] ?? '',
        'role'           => $_SESSION['role'] ?? 'Player'
    ];
}

// Clear temporary registration summary after reading so stale data doesn't linger
unset($_SESSION['newly_registered_user']);

$full_name = trim(($created['first_name'] ?? '') . ' ' . ($created['last_name'] ?? ''));
$username  = trim((string)($created['username'] ?? ''));
$email     = trim((string)($created['email'] ?? ''));
$contact   = trim((string)($created['contact_number'] ?? ''));
$city      = trim((string)($created['city'] ?? ''));
$province  = trim((string)($created['province'] ?? ''));
$role      = trim((string)($created['role'] ?? 'Player'));

$location_parts = array_filter([$city, $province], fn($v) => $v !== '');
$location_text  = !empty($location_parts) ? implode(', ', $location_parts) : 'N/A';

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful | JZ Pickle Co.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #032d0b 0%, #14532d 55%, #d9f7e8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .success-card {
            background: #ffffff;
            border-radius: 20px;
            max-width: 480px;
            width: 100%;
            padding: 36px 32px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.18);
            text-align: center;
        }
        .check-circle {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: #16a34a;
            color: #ffffff;
            font-size: 34px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
        }
        .success-title {
            color: #15803d;
            font-weight: 800;
            font-size: 30px;
            line-height: 1.15;
            margin-bottom: 10px;
        }
        .success-subtitle {
            color: #4b5563;
            font-size: 14.5px;
            margin-bottom: 20px;
        }
        .account-box {
            background: #f4fbf6;
            border: 1px solid #bbf7d0;
            border-radius: 14px;
            padding: 16px 18px;
            text-align: left;
            margin-bottom: 22px;
        }
        .account-box-title {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #14532d;
            margin-bottom: 10px;
        }
        .account-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 6px 0;
            border-bottom: 1px solid #dcfce7;
            font-size: 14px;
        }
        .account-row:last-child {
            border-bottom: none;
        }
        .account-label {
            color: #4b5563;
            font-weight: 600;
        }
        .account-val {
            color: #032d0b;
            font-weight: 700;
            text-align: right;
            word-break: break-word;
        }
        .continue-btn {
            display: block;
            width: 100%;
            background: #c6ff4d;
            color: #032d0b;
            font-weight: 800;
            font-size: 15px;
            border: none;
            border-radius: 12px;
            padding: 13px 20px;
            text-decoration: none;
            transition: filter 0.15s ease;
        }
        .continue-btn:hover {
            filter: brightness(0.96);
            color: #032d0b;
        }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="check-circle">&#10003;</div>
        <h1 class="success-title">Registration<br>Successful</h1>
        <p class="success-subtitle">Your account has been created successfully. Review your account details below before continuing.</p>

        <?php if ($created && ($full_name !== '' || $username !== '' || $email !== '')): ?>
            <div class="account-box">
                <div class="account-box-title">Created Account Details</div>
                <?php if ($full_name !== ''): ?>
                    <div class="account-row">
                        <span class="account-label">Full Name</span>
                        <span class="account-val"><?= e($full_name) ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($username !== ''): ?>
                    <div class="account-row">
                        <span class="account-label">Username</span>
                        <span class="account-val">@<?= e($username) ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($email !== ''): ?>
                    <div class="account-row">
                        <span class="account-label">Email</span>
                        <span class="account-val"><?= e($email) ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($contact !== ''): ?>
                    <div class="account-row">
                        <span class="account-label">Contact Number</span>
                        <span class="account-val"><?= e($contact) ?></span>
                    </div>
                <?php endif; ?>
                <div class="account-row">
                    <span class="account-label">Location</span>
                    <span class="account-val"><?= e($location_text) ?></span>
                </div>
                <div class="account-row">
                    <span class="account-label">Account Role</span>
                    <span class="account-val"><?= e($role) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <a href="../index.php?login=1" class="continue-btn">Continue</a>
    </div>
</body>
</html>