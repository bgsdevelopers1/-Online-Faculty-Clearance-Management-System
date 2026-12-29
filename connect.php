<?php
/**
 * Central database & security bootstrap using Cloudflare D1 (SQLite).
 */

require_once __DIR__ . '/includes/env.php';
require_once __DIR__ . '/includes/D1Client.php';
require_once __DIR__ . '/includes/security.php';

try {
    $d1 = new D1Client();
    $conn = new D1PDO($d1);
} catch (Throwable $e) {
    error_log('D1 initialization error: ' . $e->getMessage());
    http_response_code(500);
    exit('Database configuration error. Please check environment settings.');
}
