<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$donationsFile = 'donations.json';
$campaignsFile = 'campaigns.json';

if (!file_exists($donationsFile)) file_put_contents($donationsFile, '[]');
if (!file_exists($campaignsFile)) file_put_contents($campaignsFile, '[]');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

// GET: list donations
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo file_get_contents($donationsFile);
    exit;
}

// POST: new donation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['campaignId']) || !isset($input['amount']) || !isset($input['name']) || !isset($input['email'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    $donations = json_decode(file_get_contents($donationsFile), true);
    $campaigns = json_decode(file_get_contents($campaignsFile), true);

    $newDonation = [
        'id' => uniqid('don_'),
        'campaignId' => $input['campaignId'],
        'name' => htmlspecialchars($input['name']),
        'email' => htmlspecialchars($input['email']),
        'amount' => floatval($input['amount']),
        'date' => date('c')
    ];
    $donations[] = $newDonation;
    file_put_contents($donationsFile, json_encode($donations, JSON_PRETTY_PRINT));

    foreach ($campaigns as &$c) {
        if ($c['id'] === $input['campaignId']) {
            $c['raised'] += $newDonation['amount'];
            break;
        }
    }
    file_put_contents($campaignsFile, json_encode($campaigns, JSON_PRETTY_PRINT));

    echo json_encode($newDonation);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
