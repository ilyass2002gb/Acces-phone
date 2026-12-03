<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/functions.php';

$response = [
    'success' => true,
    'message' => 'Cart sync endpoint active'
];

echo json_encode($response);
exit;
