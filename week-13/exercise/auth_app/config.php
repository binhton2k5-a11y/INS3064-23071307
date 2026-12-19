<?php
/**
 * INS3064 - Week 13 - Exercises A, B & C: Auth App Config, Remember Me & RBAC Helpers
 * Student Name: Hoang Hoa Binh (23071307)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function isHttps(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) == 443);
}

function getAuthDb(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec('CREATE DATABASE IF NOT EXISTS ins3064_w13_auth CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE ins3064_w13_auth');

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(30) NOT NULL UNIQUE,
            email VARCHAR(150) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB"
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS remember_tokens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            token_hash VARCHAR(64) NOT NULL UNIQUE,
            expires_at DATETIME NOT NULL,
            CONSTRAINT fk_w13_remember_user FOREIGN KEY (user_id)
                REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB'
    );

    // Seed default admin (admin / admin123) and student (student / student123)
    $check = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :u');
    $insert = $pdo->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :h, :r)');

    $check->execute([':u' => 'admin']);
    if ((int) $check->fetchColumn() === 0) {
        $insert->execute([
            ':u' => 'admin',
            ':e' => 'admin@example.com',
            ':h' => password_hash('admin123', PASSWORD_DEFAULT),
            ':r' => 'admin',
        ]);
    }

    $check->execute([':u' => 'student']);
    if ((int) $check->fetchColumn() === 0) {
        $insert->execute([
            ':u' => 'student',
            ':e' => 'student@example.com',
            ':h' => password_hash('student123', PASSWORD_DEFAULT),
            ':r' => 'user',
        ]);
    }

    return $pdo;
}

function setRememberCookie(string $rawToken, int $expiresTimestamp): void
{
    setcookie('remember_me', $rawToken, [
        'expires' => $expiresTimestamp,
        'path' => '/',
        'httponly' => true,
        'secure' => isHttps(),
        'samesite' => 'Lax',
    ]);
}

function issueRememberToken(PDO $pdo, int $userId): void
{
    $rawToken = bin2hex(random_bytes(32));
    $hash = hash('sha256', $rawToken);
    $expiresTs = time() + (30 * 24 * 60 * 60);
    $expiresAt = date('Y-m-d H:i:s', $expiresTs);

    $stmt = $pdo->prepare('INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (:uid, :hash, :exp)');
    $stmt->execute([':uid' => $userId, ':hash' => $hash, ':exp' => $expiresAt]);
    setRememberCookie($rawToken, $expiresTs);
}

function clearRememberToken(PDO $pdo): void
{
    if (!empty($_COOKIE['remember_me']) && is_string($_COOKIE['remember_me'])) {
        $hash = hash('sha256', $_COOKIE['remember_me']);
        $stmt = $pdo->prepare('DELETE FROM remember_tokens WHERE token_hash = :hash');
        $stmt->execute([':hash' => $hash]);
    }
    setRememberCookie('', time() - 3600);
    unset($_COOKIE['remember_me']);
}

// Auto-login via remember_me cookie with token rotation
if (!isset($_SESSION['user_id']) && !empty($_COOKIE['remember_me']) && is_string($_COOKIE['remember_me'])) {
    try {
        $pdo = getAuthDb();
        $hash = hash('sha256', $_COOKIE['remember_me']);
        $stmt = $pdo->prepare(
            'SELECT rt.id AS token_id, u.id, u.username, u.role
             FROM remember_tokens rt
             INNER JOIN users u ON rt.user_id = u.id
             WHERE rt.token_hash = :hash AND rt.expires_at > NOW()
             LIMIT 1'
        );
        $stmt->execute([':hash' => $hash]);
        $row = $stmt->fetch();

        if ($row) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            // Rotate token: delete used token and issue a fresh one
            $del = $pdo->prepare('DELETE FROM remember_tokens WHERE id = :tid');
            $del->execute([':tid' => (int) $row['token_id']]);
            issueRememberToken($pdo, (int) $row['id']);
        } else {
            clearRememberToken($pdo);
        }
    } catch (Throwable $ignored) {
        // Do not expose DB errors during background cookie check
    }
}

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function requireRole(string $role): void
{
    requireLogin();
    if (($_SESSION['role'] ?? '') !== $role) {
        header('Location: unauthorized.php');
        exit;
    }
}
