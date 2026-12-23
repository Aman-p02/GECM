<?php
/**
 * Lightweight asynchronous visitor & page analytics endpoint.
 * Called via navigator.sendBeacon() / keepalive fetch after initial page load
 * so public pages render without blocking on analytics DB writes.
 */

if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(204);
    exit;
}

// Verify same-host origin or referer when supplied by browser
$expectedHost = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
$originHeader = $_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
if ($expectedHost !== '' && $originHeader !== '') {
    $originHost = strtolower((string)(parse_url($originHeader, PHP_URL_HOST) ?? ''));
    $originPort = parse_url($originHeader, PHP_URL_PORT);
    $originHostPort = $originPort ? ($originHost . ':' . $originPort) : $originHost;
    if ($originHost !== '' && $originHostPort !== $expectedHost && $originHost !== $expectedHost) {
        http_response_code(403);
        exit;
    }
}

$rawBody = file_get_contents('php://input', false, null, 0, 2048);
$payload = json_decode((string)$rawBody, true);
if (!is_array($payload)) {
    http_response_code(204);
    exit;
}

$rawPath = trim((string)($payload['path'] ?? '/'));
$rawTitle = trim((string)($payload['title'] ?? 'GEC Modasa'));

if ($rawPath === '' || $rawPath[0] !== '/') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../includes/visitor_tracker.php';
trackAsyncPageVisit($rawPath, $rawTitle);

http_response_code(204);
