<?php
/**
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Assignment: Week 01 - Exercise C: Time-based Greeting (Bonus)
 * Description: Displays a dynamic greeting and color theme based on the current 24-hour clock.
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Get current hour in 24-hour format (0-23)
$hour = (int) date('G');
$formattedTime = date('H:i:s');

// Determine greeting message and background color based on time of day
if ($hour >= 5 && $hour <= 11) {
    $greeting = 'Good Morning! ☀️';
    $period = 'Morning (05:00 – 11:59)';
    $bgColor = '#fff4b8';
    $textColor = '#3a2e00';
    $cardBg = '#ffffff';
} elseif ($hour >= 12 && $hour <= 17) {
    $greeting = 'Good Afternoon! 🌤️';
    $period = 'Afternoon (12:00 – 17:59)';
    $bgColor = '#ffd8a8';
    $textColor = '#3d2200';
    $cardBg = '#ffffff';
} elseif ($hour >= 18 && $hour <= 21) {
    $greeting = 'Good Evening! 🌅';
    $period = 'Evening (18:00 – 21:59)';
    $bgColor = '#e5d4f7';
    $textColor = '#2b1447';
    $cardBg = '#ffffff';
} else {
    $greeting = 'Good Night! 🌙';
    $period = 'Night (22:00 – 04:59)';
    $bgColor = '#14213d';
    $textColor = '#f1f5f9';
    $cardBg = '#1e2f52';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time-based Greeting | Week 01 Exercise C</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            background-color: <?php echo $bgColor; ?>;
            color: <?php echo $textColor; ?>;
            padding: 20px;
            box-sizing: border-box;
        }
        .card {
            max-width: 520px;
            width: 100%;
            background: <?php echo $cardBg; ?>;
            padding: 32px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.14);
        }
        h1 {
            margin: 0 0 14px;
            font-size: 2rem;
        }
        .info {
            font-size: 1rem;
            line-height: 1.8;
            opacity: 0.9;
        }
        .footer {
            margin-top: 22px;
            font-size: 0.85rem;
            opacity: 0.75;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1><?php echo htmlspecialchars($greeting, ENT_QUOTES, 'UTF-8'); ?></h1>
        <div class="info">
            <div><strong>Current Hour (24h):</strong> <?php echo $hour; ?>:00 (Exact time: <?php echo htmlspecialchars($formattedTime, ENT_QUOTES, 'UTF-8'); ?>)</div>
            <div><strong>Time Period:</strong> <?php echo htmlspecialchars($period, ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
        <div class="footer">INS3064 &middot; Week 01 Exercise C &middot; Hoang Hoa Binh (23071307)</div>
    </main>
</body>
</html>
