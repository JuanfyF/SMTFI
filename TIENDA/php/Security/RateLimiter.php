<?php
declare(strict_types=1);

namespace Security;

class RateLimiter
{
    private string $storagePath;
    private int $maxAttempts;
    private int $lockoutTime;

    public function __construct(
        string $storagePath = null,
        int $maxAttempts = 5,
        int $lockoutTime = 900
    ) {
        $this->storagePath = $storagePath ?? dirname(__DIR__, 2) . '/logs/rate_limit.json';
        $this->maxAttempts = $maxAttempts;
        $this->lockoutTime = $lockoutTime;
    }

    public function isLocked(string $identifier): bool
    {
        $data = $this->load();
        $key = $this->hashKey($identifier);

        if (!isset($data[$key])) {
            return false;
        }

        $record = $data[$key];

        if (time() - $record['last_attempt'] > $this->lockoutTime) {
            unset($data[$key]);
            $this->save($data);
            return false;
        }

        return $record['attempts'] >= $this->maxAttempts;
    }

    public function recordAttempt(string $identifier): int
    {
        $data = $this->load();
        $key = $this->hashKey($identifier);

        if (!isset($data[$key])) {
            $data[$key] = [
                'attempts' => 0,
                'last_attempt' => time(),
                'locked_at' => null,
            ];
        }

        $record = $data[$key];

        if (time() - $record['last_attempt'] > $this->lockoutTime) {
            $record['attempts'] = 0;
        }

        $record['attempts']++;
        $record['last_attempt'] = time();

        if ($record['attempts'] >= $this->maxAttempts && !$record['locked_at']) {
            $record['locked_at'] = time();
        }

        $data[$key] = $record;
        $this->save($data);

        return $this->maxAttempts - $record['attempts'];
    }

    public function reset(string $identifier): void
    {
        $data = $this->load();
        $key = $this->hashKey($identifier);
        unset($data[$key]);
        $this->save($data);
    }

    public function getRemainingTime(string $identifier): int
    {
        $data = $this->load();
        $key = $this->hashKey($identifier);

        if (!isset($data[$key]) || !$data[$key]['locked_at']) {
            return 0;
        }

        $elapsed = time() - $data[$key]['locked_at'];
        return max(0, $this->lockoutTime - $elapsed);
    }

    private function hashKey(string $identifier): string
    {
        return hash('sha256', $identifier);
    }

    private function load(): array
    {
        if (!file_exists($this->storagePath)) {
            return [];
        }

        $content = file_get_contents($this->storagePath);
        if ($content === false) {
            return [];
        }

        $data = json_decode($content, true);
        if (!is_array($data)) {
            return [];
        }

        return $data;
    }

    private function save(array $data): void
    {
        $dir = dirname($this->storagePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }

        file_put_contents(
            $this->storagePath,
            json_encode($data, JSON_PRETTY_PRINT),
            LOCK_EX
        );
    }
}
