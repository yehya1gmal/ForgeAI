<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

function respond(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function request_json(): array
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        respond(['error' => 'Method not allowed. Use POST.'], 405);
    }

    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (!str_starts_with($contentType, 'application/json')) {
        respond(['error' => 'Content-Type must be application/json.'], 415);
    }

    $rawBody = file_get_contents('php://input');
    $payload = json_decode($rawBody ?: '', true);
    if (!is_array($payload)) {
        respond(['error' => 'Invalid JSON request body.'], 400);
    }

    return $payload;
}

function clean_brief(mixed $brief): string
{
    if (!is_string($brief)) {
        respond(['error' => 'The brief must be a text string.'], 400);
    }

    $brief = trim(preg_replace('/\s+/', ' ', $brief) ?? '');
    $length = function_exists('mb_strlen') ? mb_strlen($brief) : strlen($brief);
    if ($length < 12 || $length > 1600) {
        respond(['error' => 'The brief must contain between 12 and 1600 characters.'], 422);
    }

    return $brief;
}

function project_title(string $brief): string
{
    $words = preg_split('/\s+/', $brief) ?: [];
    $title = implode(' ', array_slice($words, 0, 5));
    return function_exists('mb_convert_case')
        ? mb_convert_case($title, MB_CASE_TITLE, 'UTF-8')
        : ucwords(strtolower($title));
}
