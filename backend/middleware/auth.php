<?php
// SmartCity_TrafficAI/backend/middleware/auth.php
// Basic session-based protection (can be expanded)

session_start();

function requireLogin() {
    if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized - please login']);
        exit;
    }
}

// Usage example in any API file:
// require_once __DIR__ . '/../middleware/auth.php';
// requireLogin();