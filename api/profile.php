<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}
try {
    $stmt = $pdo->query('SELECT full_name, job_title, date_of_birth, email, phone, address, github_link, linkedin_link, career_goal, education FROM user_profiles ORDER BY id DESC LIMIT 1');
    $row = $stmt->fetch();
    echo json_encode($row ?: new stdClass(), JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Query failed']);
}
