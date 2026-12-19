<?php
declare(strict_types=1);

/**
 * INS3064 Homework 14 - File-Based Login Rate Limiter (5 attempts / 15 minutes per IP)
 * Author: Hoang Hoa Binh (Student ID: 23071307)
 */
final class RateLimiter
{
    private const MAX_ATTEMPTS = 5;
    private const WINDOW_SECONDS = 900; // 15 minutes

    private string $storageDir;

    public function __construct(?string $storageDir = null)
    {
        $this->storageDir = $storageDir ?? (dirname(__DIR__, 2) . '/storage/ratelimit');
        if (!is_dir($this->storageDir)) {
            mkdir($this->storageDir, 0700, true);
        }
    }

    public static function clientIp(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '127.0.0.1';
    }

    public function isLocked(?string $ip = null): bool
    {
        $state = $this->load($ip ?? self::clientIp());
        return $state['locked_until'] > time();
    }

    public function remainingMinutes(?string $ip = null): int
    {
        $state = $this->load($ip ?? self::clientIp());
        $seconds = max(0, $state['locked_until'] - time());
        return max(1, (int) ceil($seconds / 60));
    }

    public function recordFailure(?string $ip = null): void
    {
        $targetIp = $ip ?? self::clientIp();
        $now = time();
        $state = $this->load($targetIp);

        // Keep only attempts inside the 15-minute sliding window
        $state['attempts'] = array_values(array_filter(
            $state['attempts'],
            static fn(int $ts): bool => ($now - $ts) < self::WINDOW_SECONDS
        ));
        $state['attempts'][] = $now;

        if (count($state['attempts']) >= self::MAX_ATTEMPTS) {
            $state['locked_until'] = $now + self::WINDOW_SECONDS;
        }

        $this->save($targetIp, $state);
    }

    public function reset(?string $ip = null): void
    {
        $file = $this->filePath($ip ?? self::clientIp());
        if (is_file($file)) {
            @unlink($file);
        }
    }

    private function filePath(string $ip): string
    {
        return $this->storageDir . '/' . hash('sha256', $ip) . '.json';
    }

    private function load(string $ip): array
    {
        $file = $this->filePath($ip);
        if (!is_file($file)) {
            return ['attempts' => [], 'locked_until' => 0];
        }
        $raw = @file_get_contents($file);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($decoded)) {
            return ['attempts' => [], 'locked_until' => 0];
        }

        $now = time();
        $attempts = array_values(array_filter(
            array_map('intval', is_array($decoded['attempts'] ?? null) ? $decoded['attempts'] : []),
            static fn(int $ts): bool => ($now - $ts) < self::WINDOW_SECONDS
        ));
        $lockedUntil = (int) ($decoded['locked_until'] ?? 0);
        if ($lockedUntil <= $now && $attempts === []) {
            @unlink($file);
            return ['attempts' => [], 'locked_until' => 0];
        }

        return ['attempts' => $attempts, 'locked_until' => $lockedUntil];
    }

    private function save(string $ip, array $state): void
    {
        file_put_contents(
            $this->filePath($ip),
            json_encode($state, JSON_PRETTY_PRINT),
            LOCK_EX
        );
    }
}
