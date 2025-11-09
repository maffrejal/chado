<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$file = 'campaigns.json';

// Create the file if missing
if (!file_exists($file)) file_put_contents($file, '[]');

// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

// GET: list campaigns
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo file_get_contents($file);
    exit;
}

// POST: create new campaign
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['name']) || !isset($input['goal'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    $campaigns = json_decode(file_get_contents($file), true);
    $new = [
        'id' => uniqid('cmp_'),
        'name' => htmlspecialchars($input['name']),
        'description' => htmlspecialchars($input['description'] ?? ''),
        'goal' => floatval($input['goal']),
        'raised' => 0,
        'endDate' => $input['endDate'] ?? null
    ];
    $campaigns[] = $new;
    file_put_contents($file, json_encode($campaigns, JSON_PRETTY_PRINT));

    echo json_encode($new);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
