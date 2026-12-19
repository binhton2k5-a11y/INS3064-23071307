<?php
/**
 * INS3064 - Week 09 - Exercise C: Reusable File-Based ErrorLogger (Bonus)
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

class ErrorLogger
{
    private string $logFile;

    public function __construct(string $logFile = __DIR__ . '/logs/app.log')
    {
        $this->logFile = $logFile;
        $dir = dirname($this->logFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    public function info(string $message): void
    {
        $this->write('INFO', $message);
    }

    public function warning(string $message): void
    {
        $this->write('WARNING', $message);
    }

    public function error(string $message): void
    {
        $this->write('ERROR', $message);
    }

    private function write(string $level, string $message): void
    {
        $clean = str_replace(["\r", "\n"], ' ', $message);
        $entry = sprintf("[%s] [%s] %s\n", date('Y-m-d H:i:s'), $level, $clean);
        file_put_contents($this->logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    public function getRecentLogs(int $limit = 5): array
    {
        if (!file_exists($this->logFile)) {
            return [];
        }
        $lines = file($this->logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines)) {
            return [];
        }
        return array_slice($lines, -$limit);
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$logger = new ErrorLogger(__DIR__ . '/logs/app.log');
$username = trim((string) ($_POST['username'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$status = '';
$statusType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string) ($_POST['password'] ?? '');
    $logger->info("Registration processing started for username='{$username}'");

    try {
        if ($username === '' || $email === '' || strlen($password) < 8 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $logger->warning("Validation failed for username='{$username}', email='{$email}'");
            throw new InvalidArgumentException('Please provide a valid username, email, and 8+ character password.');
        }
        if (str_starts_with($username, 'error_')) {
            $logger->error("Simulated database write failure for username='{$username}'");
            throw new RuntimeException('Database write failed. Error has been recorded.');
        }

        $logger->info("User registered successfully: {$username}");
        $status = "Registered '{$username}' successfully!";
        $statusType = 'success';
    } catch (Exception $ex) {
        $status = $ex->getMessage();
        $statusType = 'error';
    }
}

$recentLogs = $logger->getRecentLogs(5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error Logger | Week 09 Exercise C</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f6f4; color: #20312e; margin: 0; padding: 32px 16px; }
        main { max-width: 640px; margin: 0 auto; background: #fff; border: 1px solid #d7e3df; border-radius: 10px; padding: 26px; }
        h1, h2 { color: #145a50; margin-top: 0; }
        h2 { margin-top: 24px; font-size: 1.1rem; }
        .field { margin-bottom: 14px; }
        label { display: block; font-weight: 700; margin-bottom: 6px; }
        input { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #bdcbc6; border-radius: 6px; font: inherit; }
        button { padding: 10px 20px; border: 0; border-radius: 6px; background: #145a50; color: #fff; font-weight: 700; cursor: pointer; }
        .msg { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; }
        .msg.success { background: #e8f7ee; border: 1px solid #86c7a0; color: #125335; }
        .msg.error { background: #fdecec; border: 1px solid #e6a8a8; color: #9c1c1c; }
        .log-entry { font-family: monospace; font-size: 0.85rem; padding: 8px 10px; border-radius: 6px; margin-bottom: 6px; }
        .lvl-info { background: #eaf4fb; color: #164f78; }
        .lvl-warn { background: #fff8e6; color: #7a5400; }
        .lvl-err { background: #fdecec; color: #9c1c1c; }
        footer { margin-top: 20px; text-align: center; color: #5d6d68; font-size: 0.85rem; }
    </style>
</head>
<body>
    <main>
        <h1>File-Based Error Logger</h1>

        <?php if ($status !== ''): ?>
            <div class="msg <?= $statusType ?>"><?= e($status) ?></div>
        <?php endif; ?>

        <form method="post" action="error_logger.php" novalidate>
            <div class="field">
                <label for="username">Username (prefix <code>error_</code> to trigger ERROR log)</label>
                <input id="username" name="username" type="text" value="<?= e($username) ?>">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="<?= e($email) ?>">
            </div>
            <div class="field">
                <label for="password">Password (min 8 chars)</label>
                <input id="password" name="password" type="password">
            </div>
            <button type="submit">Register &amp; Log</button>
        </form>

        <h2>Last 5 Log Entries (<code>logs/app.log</code>)</h2>
        <?php if ($recentLogs === []): ?>
            <p style="color:#5d6d68;">No log entries yet. Submit the form above to write logs.</p>
        <?php else: ?>
            <?php foreach ($recentLogs as $line):
                $cls = 'lvl-info';
                if (str_contains($line, '[WARNING]')) {
                    $cls = 'lvl-warn';
                } elseif (str_contains($line, '[ERROR]')) {
                    $cls = 'lvl-err';
                }
            ?>
                <div class="log-entry <?= $cls ?>"><?= e($line) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <footer>INS3064 &middot; Week 09 Exercise C &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
