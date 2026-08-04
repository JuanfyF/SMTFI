<?php
declare(strict_types=1);

namespace Security;

class SecurityLogger
{
    private string $logPath;
    private string $auditPath;

    public function __construct(
        string $logPath = null,
        string $auditPath = null
    ) {
        $this->logPath = $logPath ?? dirname(__DIR__, 2) . '/logs/security.log';
        $this->auditPath = $auditPath ?? dirname(__DIR__, 2) . '/logs/audit.log';

        $this->ensureLogDirectory();
    }

    public function logLoginAttempt(
        string $username,
        bool $success,
        string $ip,
        string $userAgent = ''
    ): void {
        $level = $success ? 'INFO' : 'WARNING';
        $message = sprintf(
            '[LOGIN] %s: usuario=%s, ip=%s, user_agent=%s',
            $success ? 'EXITOSO' : 'FALLIDO',
            $this->sanitize($username),
            $ip,
            $this->sanitize($userAgent)
        );

        $this->writeLog($level, $message);
    }

    public function logRateLimit(string $identifier, string $ip): void
    {
        $message = sprintf(
            '[RATE_LIMIT] Bloqueado: identifier=%s, ip=%s',
            $this->sanitize($identifier),
            $ip
        );

        $this->writeLog('CRITICAL', $message);
    }

    public function logCsrfFailure(string $ip, string $userAgent = ''): void
    {
        $message = sprintf(
            '[CSRF] Token inválido: ip=%s, user_agent=%s',
            $ip,
            $this->sanitize($userAgent)
        );

        $this->writeLog('CRITICAL', $message);
    }

    public function logSqlInjectionAttempt(string $file, string $ip): void
    {
        $message = sprintf(
            '[SQLI] Posible intento detectado: file=%s, ip=%s',
            basename($file),
            $ip
        );

        $this->writeLog('CRITICAL', $message);
    }

    public function logAudit(
        string $user,
        string $action,
        string $table,
        ?string $recordId,
        ?string $oldData,
        ?string $newData
    ): void {
        $entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'user' => $this->sanitize($user),
            'action' => $action,
            'table' => $table,
            'record_id' => $recordId,
            'old_data' => $oldData,
            'new_data' => $newData,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        ];

        $line = json_encode($entry, JSON_UNESCAPED_UNICODE) . "\n";
        file_put_contents($this->auditPath, $line, FILE_APPEND | LOCK_EX);
    }

    public function logSuspiciousActivity(string $type, string $details, string $ip): void
    {
        $message = sprintf(
            '[SUSPICIOUS] %s: %s, ip=%s',
            $type,
            $this->sanitize($details),
            $ip
        );

        $this->writeLog('CRITICAL', $message);
    }

    private function writeLog(string $level, string $message): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $pid = getmypid();
        $line = sprintf("[%s] [%s] [PID:%d] %s\n", $timestamp, $level, $pid, $message);

        file_put_contents($this->logPath, $line, FILE_APPEND | LOCK_EX);
    }

    private function sanitize(string $input): string
    {
        return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }

    private function ensureLogDirectory(): void
    {
        $dir = dirname($this->logPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }
    }
}
