<?php
/**
 * Cloudflare D1 (SQLite) REST API Client + PDO-compatible lightweight wrapper.
 * Supports parameterized `?` bindings, atomic batch() transactions,
 * cURL primary transport, and TLS file_get_contents stream fallback.
 */

require_once __DIR__ . '/env.php';

class D1Client
{
    private string $accountId;
    private string $apiToken;
    private string $databaseId;
    private string $endpoint;
    private int $timeoutSeconds;

    public function __construct(
        ?string $accountId = null,
        ?string $apiToken = null,
        ?string $databaseId = null,
        int $timeoutSeconds = 25
    ) {
        $this->accountId = trim((string) ($accountId ?? env_any(['CF_ACCOUNT_ID', 'CLOUDFLARE_ACCOUNT_ID'], '')));
        $this->apiToken = trim((string) ($apiToken ?? env_any(['CF_API_TOKEN', 'CLOUDFLARE_API_TOKEN'], '')));
        $this->databaseId = trim((string) ($databaseId ?? env_any(['CF_D1_DATABASE_ID', 'CLOUDFLARE_D1_DATABASE_ID'], '')));
        $this->timeoutSeconds = $timeoutSeconds;

        if ($this->accountId === '' || $this->apiToken === '' || $this->databaseId === '') {
            throw new RuntimeException('Cloudflare D1 credentials are missing. Check CF_ACCOUNT_ID, CF_API_TOKEN, and CF_D1_DATABASE_ID.');
        }

        $this->endpoint = sprintf(
            'https://api.cloudflare.com/client/v4/accounts/%s/d1/database/%s/query',
            rawurlencode($this->accountId),
            rawurlencode($this->databaseId)
        );
    }

    /**
     * Normalize bound parameters for Cloudflare D1 JSON payload.
     */
    private function normalizeParams(array $params): array
    {
        $normalized = [];
        foreach (array_values($params) as $val) {
            if (is_bool($val)) {
                $normalized[] = $val ? 1 : 0;
            } elseif (is_int($val) || is_float($val) || $val === null) {
                $normalized[] = $val;
            } else {
                $normalized[] = (string) $val;
            }
        }
        return $normalized;
    }

    /**
     * Send JSON POST request to Cloudflare D1 API using cURL or TLS stream fallback.
     */
    private function request(array $payload): array
    {
        $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($body === false) {
            throw new RuntimeException('Failed to encode D1 request payload.');
        }

        if (function_exists('curl_init')) {
            [$status, $raw, $error] = $this->requestCurl($body);
        } else {
            [$status, $raw, $error] = $this->requestStream($body);
        }

        if ($raw === false || $raw === '') {
            throw new RuntimeException('Cloudflare D1 HTTP request failed: ' . ($error ?: 'empty response'));
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            throw new RuntimeException('Invalid JSON returned from Cloudflare D1 (HTTP ' . $status . ').');
        }

        if ($status >= 400 || empty($decoded['success'])) {
            $msg = 'Cloudflare D1 query error';
            if (!empty($decoded['errors']) && is_array($decoded['errors'])) {
                $parts = [];
                foreach ($decoded['errors'] as $err) {
                    $parts[] = ($err['message'] ?? json_encode($err));
                }
                $msg .= ': ' . implode('; ', $parts);
            }
            throw new RuntimeException($msg);
        }

        return $decoded['result'] ?? [];
    }

    private function requestCurl(string $body): array
    {
        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->apiToken,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_TIMEOUT => $this->timeoutSeconds,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        $raw = curl_exec($ch);
        $error = curl_error($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [$status, $raw, $error];
    }

    private function requestStream(string $body): array
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Authorization: Bearer {$this->apiToken}\r\nContent-Type: application/json\r\nAccept: application/json\r\n",
                'content' => $body,
                'timeout' => $this->timeoutSeconds,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $errorMsg = '';
        set_error_handler(static function (int $severity, string $message) use (&$errorMsg): bool {
            $errorMsg = $message;
            return true;
        });
        $raw = file_get_contents($this->endpoint, false, $context);
        restore_error_handler();

        $status = 0;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $hdr) {
                if (preg_match('#^HTTP/\S+\s+(\d{3})#', $hdr, $m)) {
                    $status = (int) $m[1];
                }
            }
        }

        return [$status, $raw, $errorMsg];
    }

    /**
     * Execute a single parameterized SQL query and return its D1 result object.
     */
    public function query(string $sql, array $params = []): array
    {
        $payload = ['sql' => $sql];
        if (!empty($params)) {
            $payload['params'] = $this->normalizeParams($params);
        }

        $results = $this->request($payload);
        return $results[0] ?? ['results' => [], 'meta' => [], 'success' => true];
    }

    /**
     * Execute multiple SQL statements atomically in a single D1 batch transaction.
     * Each item in $statements must be ['sql' => string, 'params' => array (optional)].
     */
    public function batch(array $statements): array
    {
        if (empty($statements)) {
            return [];
        }

        $batchPayload = [];
        foreach ($statements as $stmt) {
            $item = ['sql' => (string) $stmt['sql']];
            if (!empty($stmt['params'])) {
                $item['params'] = $this->normalizeParams((array) $stmt['params']);
            }
            $batchPayload[] = $item;
        }

        return $this->request(['batch' => $batchPayload]);
    }

    public function fetchAll(string $sql, array $params = []): array
    {
        $res = $this->query($sql, $params);
        return $res['results'] ?? [];
    }

    public function fetchOne(string $sql, array $params = []): ?array
    {
        $rows = $this->fetchAll($sql, $params);
        return $rows[0] ?? null;
    }

    public function execute(string $sql, array $params = []): array
    {
        $res = $this->query($sql, $params);
        $meta = $res['meta'] ?? [];
        return [
            'changes' => (int) ($meta['changes'] ?? $meta['rows_written'] ?? 0),
            'last_row_id' => (int) ($meta['last_row_id'] ?? 0),
        ];
    }

    public function ping(): bool
    {
        $row = $this->fetchOne('SELECT 1 AS ok');
        return isset($row['ok']) && (int) $row['ok'] === 1;
    }
}

class D1PDOStatement
{
    private D1PDO $pdo;
    private string $sql;
    private array $rows = [];
    private int $cursor = 0;
    private int $rowCount = 0;

    public function __construct(D1PDO $pdo, string $sql)
    {
        $this->pdo = $pdo;
        $this->sql = $sql;
    }

    public function execute(?array $params = null): bool
    {
        $res = $this->pdo->getClient()->query($this->sql, $params ?? []);
        $this->rows = $res['results'] ?? [];
        $this->cursor = 0;

        $meta = $res['meta'] ?? [];
        $isRead = (bool) preg_match('/^\s*(SELECT|PRAGMA|WITH|EXPLAIN)\b/i', $this->sql);
        if ($isRead) {
            $this->rowCount = count($this->rows);
        } else {
            $this->rowCount = (int) ($meta['changes'] ?? $meta['rows_written'] ?? 0);
            if (!empty($meta['last_row_id'])) {
                $this->pdo->setLastInsertId((string) $meta['last_row_id']);
            }
        }

        return true;
    }

    public function fetch(int $mode = PDO::FETCH_ASSOC): array|false
    {
        if (!isset($this->rows[$this->cursor])) {
            return false;
        }
        $row = $this->rows[$this->cursor++];
        if ($mode === PDO::FETCH_NUM) {
            return array_values($row);
        }
        if ($mode === PDO::FETCH_BOTH) {
            return array_merge($row, array_values($row));
        }
        return $row;
    }

    public function fetchAll(int $mode = PDO::FETCH_ASSOC): array
    {
        if ($mode === PDO::FETCH_NUM) {
            return array_map('array_values', $this->rows);
        }
        return $this->rows;
    }

    public function fetchColumn(int $column = 0): mixed
    {
        $row = $this->fetch(PDO::FETCH_NUM);
        return $row !== false && array_key_exists($column, $row) ? $row[$column] : false;
    }

    public function rowCount(): int
    {
        return $this->rowCount;
    }
}

class D1PDO
{
    private D1Client $client;
    private string $lastInsertId = '0';

    public function __construct(?D1Client $client = null)
    {
        $this->client = $client ?? new D1Client();
    }

    public function getClient(): D1Client
    {
        return $this->client;
    }

    public function setLastInsertId(string $id): void
    {
        $this->lastInsertId = $id;
    }

    public function prepare(string $sql): D1PDOStatement
    {
        return new D1PDOStatement($this, $sql);
    }

    public function query(string $sql): D1PDOStatement
    {
        $stmt = new D1PDOStatement($this, $sql);
        $stmt->execute([]);
        return $stmt;
    }

    public function exec(string $sql): int
    {
        $stmt = new D1PDOStatement($this, $sql);
        $stmt->execute([]);
        return $stmt->rowCount();
    }

    public function batch(array $statements): array
    {
        return $this->client->batch($statements);
    }

    public function lastInsertId(?string $name = null): string
    {
        return $this->lastInsertId;
    }

    public function setAttribute(int $attribute, mixed $value): bool
    {
        return true;
    }
}
