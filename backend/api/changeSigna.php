<?php
// SmartCity_TrafficAI/backend/api/changeSignal.php
// Simulated signal change (later connect to traffic controller)

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$cameraId  = $_GET['camera'] ?? $_POST['camera'] ?? '';
$direction = $_GET['dir'] ?? $_POST['dir'] ?? 'green';
$duration  = (int)($_GET['duration'] ?? $_POST['duration'] ?? 45);

if (empty($cameraId)) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing camera identifier']);
    exit;
}

$validDirections = ['green', 'red', 'yellow'];
if (!in_array(strtolower($direction), $validDirections)) {
    $direction = 'green';
}

echo json_encode([
    'status'    => 'success',
    'camera'    => $cameraId,
    'direction' => $direction,
    'duration'  => $duration . ' seconds',
    'timestamp' => date('Y-m-d H:i:s'),
    'message'   => "Signal changed to $direction for camera $cameraId"
]);