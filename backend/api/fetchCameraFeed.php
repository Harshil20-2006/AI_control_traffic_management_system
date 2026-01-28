<?php
// SmartCity_TrafficAI/backend/api/fetchCameraFeed.php
// Full CRUD for cameras

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? '';

try {
    $pdo = getDbConnection();

    switch ($action) {
        case 'list':
            $stmt = $pdo->query("SELECT id, name, url, created_at FROM cameras ORDER BY id DESC");
            $cameras = $stmt->fetchAll();
            echo json_encode(['success' => true, 'cameras' => $cameras]);
            break;

        case 'add':
            $data = json_decode(file_get_contents('php://input'), true);
            if (empty($data['name']) || empty($data['url'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Name and URL required']);
                exit;
            }

            $stmt = $pdo->prepare("INSERT INTO cameras (name, url) VALUES (?, ?)");
            $stmt->execute([$data['name'], $data['url']]);
            $id = $pdo->lastInsertId();

            echo json_encode(['success' => true, 'id' => $id, 'message' => 'Camera added']);
            break;

        case 'update':
            $data = json_decode(file_get_contents('php://input'), true);
            if (empty($data['id']) || empty($data['name']) || empty($data['url'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID, name and URL required']);
                exit;
            }

            $stmt = $pdo->prepare("UPDATE cameras SET name = ?, url = ? WHERE id = ?");
            $stmt->execute([$data['name'], $data['url'], $data['id']]);

            echo json_encode(['success' => true, 'message' => 'Camera updated']);
            break;

        case 'delete':
            $data = json_decode(file_get_contents('php://input'), true);
            if (empty($data['id'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID required']);
                exit;
            }

            $stmt = $pdo->prepare("DELETE FROM cameras WHERE id = ?");
            $stmt->execute([$data['id']]);

            echo json_encode(['success' => true, 'message' => 'Camera deleted']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action. Use: list, add, update, delete']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error',
        'error'   => $e->getMessage()
    ]);
}