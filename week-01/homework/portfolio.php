<?php
/**
 * INS3064 - Week 01 - Homework 01: Personal Portfolio
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Description: Single-file personal portfolio page built with embedded PHP, variables,
 *              string concatenation/interpolation, date(), and custom CSS styling.
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Personal information variables
$fullName = 'Hoang Hoa Binh';
$studentId = '23071307';
$program = 'Information Systems & Engineering';
$university = 'International School — Vietnam National University, Hanoi (VNU-IS)';
$email = 'binhton2k5@gmail.com';
$githubUrl = 'https://github.com/binhton2k5-a11y/INS3064-23071307';

// String concatenation and interpolation examples
$studentTagline = $program . ' Student · ID: ' . $studentId;
$bio = "Hello! I am {$fullName} ({$studentId}), an undergraduate student at {$university}. "
    . "I enjoy building full-stack web applications with PHP and MySQL, exploring embedded systems, "
    . "and learning how clean database design powers reliable software.";

// Education history (at least 2 entries)
$education = [
    [
        'period' => '2023 – Present',
        'school' => 'International School, VNU Hanoi (VNU-IS)',
        'degree' => 'Bachelor of Science — Information & Engineering Program',
        'details' => 'Focusing on web development (INS3064), databases, networking, computer vision, and embedded systems.',
    ],
    [
        'period' => '2020 – 2023',
        'school' => 'High School Diploma',
        'degree' => 'Natural Sciences Track (Mathematics, Physics & Informatics)',
        'details' => 'Built a strong foundation in algorithms, problem solving, and digital electronics.',
    ],
];

// Technical skills (at least 4 with self-assessed proficiency levels)
$skills = [
    ['name' => 'PHP & Server-Side Web Development', 'level' => 'Intermediate', 'percent' => 75],
    ['name' => 'MySQL & Relational Database Design', 'level' => 'Intermediate', 'percent' => 80],
    ['name' => 'HTML5 & Responsive CSS3', 'level' => 'Intermediate', 'percent' => 82],
    ['name' => 'Python & Data Analysis', 'level' => 'Intermediate', 'percent' => 70],
    ['name' => 'Embedded Systems & Microcontrollers', 'level' => 'Beginner', 'percent' => 60],
    ['name' => 'Git & GitHub Version Control', 'level' => 'Intermediate', 'percent' => 75],
];

// Hobbies and interests (at least 3)
$hobbies = [
    '💻 Building practical web tools and experimenting with PHP MVC architectures',
    '🔌 Tinkering with microcontrollers and digital circuit simulations',
    '📚 Reading software engineering guides and technology articles',
    '🎧 Listening to music while coding and reviewing class projects',
];

// Dynamic timestamp using date() in required format: d M Y, H:i
$lastUpdated = date('d M Y, H:i');

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($fullName) ?> — Personal Portfolio</title>
    <style>
        :root {
            --bg: #f1f5f4;
            --surface: #ffffff;
            --primary: #145a50;
            --primary-soft: #e6f4f0;
            --ink: #1d2b29;
            --muted: #536662;
            --border: #d4e0dc;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: var(--ink);
            line-height: 1.65;
            padding: 32px 16px 48px;
        }
        .container {
            max-width: 920px;
            margin: 0 auto;
        }
        header.hero {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 24px;
            background: linear-gradient(135deg, #145a50, #1f7a6c);
            color: #ffffff;
            padding: 32px;
            border-radius: 14px;
            margin-bottom: 24px;
            box-shadow: 0 12px 28px rgba(20, 90, 80, 0.18);
        }
        .avatar {
            width: 108px;
            height: 108px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.18);
            border: 3px solid rgba(255, 255, 255, 0.65);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            flex-shrink: 0;
        }
        .hero-text h1 {
            margin: 0 0 6px;
            font-size: 2rem;
        }
        .hero-tagline {
            margin: 0 0 12px;
            opacity: 0.92;
            font-weight: 600;
        }
        .hero-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 0.9rem;
        }
        .hero-links a, .hero-links span {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.16);
            padding: 5px 12px;
            border-radius: 999px;
            text-decoration: none;
        }
        .hero-links a:hover {
            background: rgba(255, 255, 255, 0.28);
        }
        section.card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px 26px;
            margin-bottom: 20px;
            box-shadow: 0 4px 16px rgba(20, 90, 80, 0.05);
        }
        section.card h2 {
            margin: 0 0 16px;
            color: var(--primary);
            font-size: 1.25rem;
            border-bottom: 2px solid var(--primary-soft);
            padding-bottom: 8px;
        }
        .timeline-item {
            padding: 12px 0;
            border-bottom: 1px solid #e8efec;
        }
        .timeline-item:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }
        .timeline-period {
            display: inline-block;
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--primary);
            background: var(--primary-soft);
            padding: 2px 10px;
            border-radius: 999px;
            margin-bottom: 6px;
        }
        .timeline-item h3 {
            margin: 0 0 4px;
            font-size: 1.05rem;
        }
        .timeline-item p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 0.95rem;
        }
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 14px;
        }
        .skill-box {
            border: 1px solid #e1ebe7;
            border-radius: 8px;
            padding: 12px 14px;
            background: #fafdfc;
        }
        .skill-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 8px;
        }
        .badge {
            font-size: 0.78rem;
            padding: 2px 8px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
        }
        .bar-track {
            height: 8px;
            background: #dce8e4;
            border-radius: 999px;
            overflow: hidden;
        }
        .bar-fill {
            height: 100%;
            background: var(--primary);
            border-radius: 999px;
        }
        .hobby-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 10px;
        }
        .hobby-list li {
            background: #f6fbf9;
            border: 1px solid #dce9e4;
            border-radius: 8px;
            padding: 10px 14px;
        }
        footer {
            text-align: center;
            color: var(--muted);
            font-size: 0.88rem;
            margin-top: 24px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="hero">
            <div class="avatar" aria-label="Profile Photo Placeholder">HB</div>
            <div class="hero-text">
                <h1><?= e($fullName) ?></h1>
                <p class="hero-tagline"><?= e($studentTagline) ?></p>
                <div class="hero-links">
                    <span>🎓 <?= e($university) ?></span>
                    <a href="mailto:<?= e($email) ?>">✉️ <?= e($email) ?></a>
                    <a href="<?= e($githubUrl) ?>" target="_blank" rel="noopener">🔗 GitHub Repository</a>
                </div>
            </div>
        </header>

        <main>
            <section class="card">
                <h2>About Me</h2>
                <p><?= e($bio) ?></p>
            </section>

            <section class="card">
                <h2>Education History</h2>
                <?php foreach ($education as $item): ?>
                    <div class="timeline-item">
                        <span class="timeline-period"><?= e($item['period']) ?></span>
                        <h3><?= e($item['school']) ?></h3>
                        <div><strong><?= e($item['degree']) ?></strong></div>
                        <p><?= e($item['details']) ?></p>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="card">
                <h2>Technical Skills</h2>
                <div class="skills-grid">
                    <?php foreach ($skills as $skill): ?>
                        <div class="skill-box">
                            <div class="skill-header">
                                <span><?= e($skill['name']) ?></span>
                                <span class="badge"><?= e($skill['level']) ?></span>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width: <?= (int) $skill['percent'] ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="card">
                <h2>Hobbies &amp; Interests</h2>
                <ul class="hobby-list">
                    <?php foreach ($hobbies as $hobby): ?>
                        <li><?= e($hobby) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </main>

        <footer>
            <div>INS3064 &middot; Week 01 Homework 01 &middot; <?= e($fullName . ' (' . $studentId . ')') ?></div>
            <div>Last updated: <?= e($lastUpdated) ?></div>
        </footer>
    </div>
</body>
</html>
