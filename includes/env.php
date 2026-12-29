<?php
/**
 * Environment loader for local .env and cloud runtime variables (Render/Docker).
 * Never overwrites variables already provided by the process environment.
 */

if (!function_exists('load_env_file')) {
    function load_env_file(string $path): void
    {
        if (!is_file($path) || !is_readable($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }

            if (str_starts_with($trimmed, 'export ')) {
                $trimmed = trim(substr($trimmed, 7));
            }

            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }

            $key = trim(substr($trimmed, 0, $eqPos));
            $value = trim(substr($trimmed, $eqPos + 1));

            if ($key === '') {
                continue;
            }

            $len = strlen($value);
            if ($len >= 2) {
                $first = $value[0];
                $last = $value[$len - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $value = substr($value, 1, -1);
                }
            }

            $existing = getenv($key);
            if ($existing !== false && $existing !== '') {
                continue;
            }
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                continue;
            }
            if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
                continue;
            }

            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

if (!function_exists('env_get')) {
    function env_get(string $key, ?string $default = null): ?string
    {
        $val = getenv($key);
        if ($val !== false && $val !== '') {
            return $val;
        }
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return (string) $_ENV[$key];
        }
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            return (string) $_SERVER[$key];
        }
        return $default;
    }
}

if (!function_exists('env_any')) {
    function env_any(array $keys, ?string $default = null): ?string
    {
        foreach ($keys as $key) {
            $val = env_get((string) $key);
            if ($val !== null && $val !== '') {
                return $val;
            }
        }
        return $default;
    }
}

load_env_file(dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env');
