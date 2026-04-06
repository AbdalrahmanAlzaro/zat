<?php
require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$game_id = $data['game_id'] ?? 0;
$score = $data['score'] ?? 0;
$time_taken = $data['time_taken'] ?? 0;

$conn = getConnection();
$user_id = getUserId();

$client_query = $conn->prepare("SELECT client_id FROM clients WHERE user_id = ?");
$client_query->bind_param("i", $user_id);
$client_query->execute();
$client = $client_query->get_result()->fetch_assoc();

if ($client) {
    $client_id = $client['client_id'];
    $completion_rate = 100.00;

    $stmt = $conn->prepare("INSERT INTO focus_results (client_id, game_id, score, time_taken_seconds, completion_rate) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiid", $client_id, $game_id, $score, $time_taken, $completion_rate);

    $success = $stmt->execute();
    echo json_encode(['success' => $success]);
} else {
    echo json_encode(['success' => false, 'error' => 'Client not found']);
}

closeConnection($conn);
