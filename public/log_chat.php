<?php
// Simple chat logger endpoint
// Accepts JSON POST with fields: who, text, ts, meta
// Appends to storage/chatbot.log as JSON lines

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
if (!$raw) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Empty body']);
    exit;
}

$data = json_decode($raw, true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid JSON']);
    exit;
}

$logDir = __DIR__ . '/../storage';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
$logFile = $logDir . '/chatbot.log';

$entry = [
    'ts' => isset($data['ts']) ? $data['ts'] : time(),
    'who' => isset($data['who']) ? $data['who'] : 'unknown',
    'text' => isset($data['text']) ? $data['text'] : '',
    'meta' => isset($data['meta']) ? $data['meta'] : null,
];

$line = json_encode($entry, JSON_UNESCAPED_UNICODE) . PHP_EOL;
file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);

echo json_encode(['success' => true]);
