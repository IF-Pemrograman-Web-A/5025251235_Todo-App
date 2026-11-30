<?php

function loadEnv(string $path = __DIR__ . '/.env'): void {
    if (!is_readable($path)) {
        http_response_code(500);
        exit('Konfigurasi .env tidak ditemukan');
    }

    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);

        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

function env(string $key, ?string $default = null): ?string {
    return $_ENV[$key] ?? $default;
}