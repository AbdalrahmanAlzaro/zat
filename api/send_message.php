<?php
require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$case_id = $data['case_id'] ?? 0;
$message = $data['message'] ?? '';

if (empty($message)) {
    echo json_encode(['success' => false, 'error' => 'Message cannot be empty']);
    exit();
}

$conn = getConnection();
$sender_id = getUserId();

// Get receiver based on case
$case_query = $conn->prepare("
    SELECT c.client_id, c.therapist_id, cl.user_id as client_user_id, t.user_id as therapist_user_id
    FROM cases c
    JOIN clients cl ON c.client_id = cl.client_id
    JOIN therapists t ON c.therapist_id = t.therapist_id
    WHERE c.case_id = ?
");
$case_query->bind_param("i", $case_id);
$case_query->execute();
$case = $case_query->get_result()->fetch_assoc();

// Determine receiver
$receiver_id = ($sender_id == $case['client_user_id']) ? $case['therapist_user_id'] : $case['client_user_id'];

$stmt = $conn->prepare("INSERT INTO messages (case_id, sender_id, receiver_id, message_text) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiis", $case_id, $sender_id, $receiver_id, $message);
$success = $stmt->execute();

echo json_encode(['success' => $success]);

closeConnection($conn);
?>
