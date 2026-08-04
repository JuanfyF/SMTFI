<?php
declare(strict_types=1);

namespace Security;

class AuditTrail
{
    private SecurityLogger $logger;
    private ?\mysqli $conexion;

    public function __construct(\mysqli $conexion, SecurityLogger $logger = null)
    {
        $this->conexion = $conexion;
        $this->logger = $logger ?? new SecurityLogger();
    }

    public function recordInsert(string $table, array $data, string $user): void
    {
        $this->logger->logAudit(
            $user,
            'INSERT',
            $table,
            $data['id'] ?? null,
            null,
            json_encode($data, JSON_UNESCAPED_UNICODE)
        );
    }

    public function recordUpdate(string $table, string $recordId, array $oldData, array $newData, string $user): void
    {
        $changes = $this->diff($oldData, $newData);

        if (empty($changes)) {
            return;
        }

        $this->logger->logAudit(
            $user,
            'UPDATE',
            $table,
            $recordId,
            json_encode($oldData, JSON_UNESCAPED_UNICODE),
            json_encode($changes, JSON_UNESCAPED_UNICODE)
        );
    }

    public function recordDelete(string $table, string $recordId, array $data, string $user): void
    {
        $this->logger->logAudit(
            $user,
            'DELETE',
            $table,
            $recordId,
            json_encode($data, JSON_UNESCAPED_UNICODE),
            null
        );
    }

    public function getAuditTrail(
        string $table,
        ?string $recordId = null,
        ?string $startDate = null,
        ?string $endDate = null,
        int $limit = 100
    ): array {
        $logFile = dirname(__DIR__, 2) . '/logs/audit.log';

        if (!file_exists($logFile)) {
            return [];
        }

        $entries = [];
        $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $entry = json_decode($line, true);
            if (!$entry) {
                continue;
            }

            if ($entry['table'] !== $table) {
                continue;
            }

            if ($recordId !== null && $entry['record_id'] !== $recordId) {
                continue;
            }

            if ($startDate !== null && $entry['timestamp'] < $startDate) {
                continue;
            }

            if ($endDate !== null && $entry['timestamp'] > $endDate) {
                continue;
            }

            $entries[] = $entry;

            if (count($entries) >= $limit) {
                break;
            }
        }

        return array_reverse($entries);
    }

    private function diff(array $old, array $new): array
    {
        $changes = [];
        $allKeys = array_unique(array_merge(array_keys($old), array_keys($new)));

        foreach ($allKeys as $key) {
            $oldVal = $old[$key] ?? null;
            $newVal = $new[$key] ?? null;

            if ($oldVal !== $newVal) {
                $changes[$key] = [
                    'old' => $oldVal,
                    'new' => $newVal,
                ];
            }
        }

        return $changes;
    }
}
