<?php
// SmartCity_TrafficAI/backend/api/detectEmergency.php
// Simulated emergency detection (later replace with Python call)

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$cameraUrl = $_GET['url'] ?? '';
$frameId   = $_GET['frame'] ?? 'current';

$rand = rand(0, 100);
$isEmergency = $rand >= 88;

$response = [
    'status'     => 'ok',
    'emergency'  => $isEmergency,
    'confidence' => $isEmergency ? rand(88, 99) . '%' : rand(5, 45) . '%',
    'class'      => $isEmergency ? ['ambulance', 'fire_truck', 'police'][rand(0,2)] : 'normal_traffic',
    'camera_url' => $cameraUrl,
    'timestamp'  => date('Y-m-d H:i:s')
];

echo json_encode($response);