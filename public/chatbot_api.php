<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_REQUEST['action'] ?? '';

if (!isset($_SESSION['chat_history'])) {
    $_SESSION['chat_history'] = [];
}

if ($method === 'GET' && $action === 'get_history') {
    echo json_encode(['success' => true, 'history' => $_SESSION['chat_history']]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

if ($method === 'POST' && ($action === 'save' || ($input['action'] ?? '') === 'save')) {
    $msg = trim($input['message'] ?? '');
    $sender = $input['sender'] ?? 'user';
    if ($msg === '') {
        echo json_encode(['success' => false, 'error' => 'Empty message']);
        exit;
    }
    $entry = [
        'sender' => $sender,
        'message' => $msg,
        'time' => date('H:i')
    ];
    $_SESSION['chat_history'][] = $entry;
    echo json_encode(['success' => true, 'saved' => $entry]);
    exit;
}

if ($method === 'POST' && ($action === 'clear' || ($input['action'] ?? '') === 'clear')) {
    $_SESSION['chat_history'] = [];
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request']);
