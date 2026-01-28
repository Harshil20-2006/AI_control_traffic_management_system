<?php
// SmartCity_TrafficAI/backend/api/logActivity.php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

if (empty($data['message'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Message is required']);
    exit;
}

$logEntry = [
    'timestamp' => date('Y-m-d H:i:s'),
    'message'   => $data['message'],
    'level'     => $data['level'] ?? 'INFO',
    'camera'    => $data['camera'] ?? null,
    'ip'        => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
];

$logFile = __DIR__ . '/../../logs/activity.log';

file_put_contents($logFile, json_encode($logEntry) . PHP_EOL, FILE_APPEND | LOCK_EX);

echo json_encode([
    'status' => 'logged',
    'entry'  => $logEntry
]);