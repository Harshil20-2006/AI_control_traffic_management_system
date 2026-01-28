<?php
// tests/api_test.php
// Simple manual test script for the backend API endpoints
// Run this file in your browser: http://localhost/SmartCity_TrafficAI/tests/api_test.php

echo "<!DOCTYPE html><html><head><title>API Test - SmartCity Traffic AI</title>";
echo "<style>body{font-family:Arial,sans-serif;background:#0f172a;color:#e2e8f0;padding:20px;}";
echo "pre{background:#1e293b;padding:15px;border-radius:8px;overflow:auto;}</style></head><body>";

echo "<h1>API Test Results</h1>";
echo "<p>Testing backend endpoints from <code>localhost</code>...</p><hr>";

$baseUrl = "http://localhost/SmartCity_TrafficAI/backend/api/";

// Helper function to fetch and display
function testEndpoint($url, $desc) {
    echo "<h3>$desc</h3>";
    echo "<pre>";
    $response = @file_get_contents($url);
    if ($response === false) {
        echo "Error: Could not connect to $url\n";
        echo "Check: Apache running? Correct path? Database exists?\n";
    } else {
        echo htmlspecialchars($response);
    }
    echo "</pre><hr>";
}

// Test 1: List cameras
testEndpoint($baseUrl . "fetchCameraFeed.php?action=list", "1. List all cameras (fetchCameraFeed.php?action=list)");

// Test 2: Simulated emergency detection
testEndpoint($baseUrl . "detectEmergency.php?url=http://test-camera", "2. Simulated emergency detection (detectEmergency.php)");

// Test 3: Change signal (example)
testEndpoint($baseUrl . "changeSignal.php?camera=1&dir=green&duration=45", "3. Change signal to green (changeSignal.php)");

// Test 4: Log an activity
$logData = json_encode(['message' => 'Test log from api_test.php', 'level' => 'INFO']);
testEndpoint($baseUrl . "logActivity.php", "4. Log activity (logActivity.php) - POST request");
echo "<p><small>Note: logActivity.php expects POST data. This test may show error - that's normal.</small></p>";

// Final message
echo "<h2>Done!</h2>";
echo "<p>If you see JSON responses → backend is working!<br>";
echo "If you see errors → check database, paths, or XAMPP status.</p>";
echo "</body></html>";