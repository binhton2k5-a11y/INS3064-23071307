<?php
/**
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Assignment: Week 01 - Exercise B: Personal Info Page
 * Description: Demonstrates embedding PHP variables, foreach loops, and date() inside HTML5.
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Store personal details in PHP variables
$name = 'Hoang Hoa Binh';
$studentId = '23071307';
$age = 21;
$hobbies = [
    'Web Development with PHP & MySQL',
    'Reading Technology & Engineering Books',
    'Embedded Systems & Electronics',
    'Listening to Music',
];
$currentDate = date('l, d F Y');
$currentTime = date('H:i:s');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Info</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f6f4;
            color: #1f2d2a;
            margin: 0;
            padding: 36px 16px;
        }
        main {
            max-width: 680px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #d5e2dd;
            border-radius: 10px;
            padding: 28px;
            box-shadow: 0 8px 24px rgba(20, 90, 80, 0.08);
        }
        h1 {
            margin-top: 0;
            color: #145a50;
        }
        h2 {
            color: #1f6f62;
            margin-top: 24px;
            font-size: 1.15rem;
        }
        .meta {
            background: #eef7f3;
            border-left: 4px solid #145a50;
            padding: 14px 16px;
            border-radius: 4px;
            line-height: 1.7;
        }
        ul {
            padding-left: 20px;
            line-height: 1.8;
        }
        footer {
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid #e4ece9;
            font-size: 0.9rem;
            color: #536460;
        }
    </style>
</head>
<body>
    <main>
        <h1>My Personal Info</h1>

        <section class="meta">
            <div><strong>Full Name:</strong> <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></div>
            <div><strong>Student ID:</strong> <?php echo htmlspecialchars($studentId, ENT_QUOTES, 'UTF-8'); ?></div>
            <div><strong>Age:</strong> <?php echo (int) $age; ?> years old</div>
        </section>

        <section>
            <h2>My Hobbies</h2>
            <ul>
                <?php foreach ($hobbies as $hobby): ?>
                    <li><?php echo htmlspecialchars($hobby, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <footer>
            <div><strong>Current Date:</strong> <?php echo htmlspecialchars($currentDate, ENT_QUOTES, 'UTF-8'); ?></div>
            <div><strong>Current Time:</strong> <?php echo htmlspecialchars($currentTime, ENT_QUOTES, 'UTF-8'); ?></div>
        </footer>
    </main>
</body>
</html>
