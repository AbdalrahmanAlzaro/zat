<?php
require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$case_id = $_GET['case_id'] ?? 0;
$conn = getConnection();
$user_id = getUserId();

$messages = $conn->prepare("
    SELECT m.*, u.full_name as sender_name,
           (m.sender_id = ?) as is_sender
    FROM messages m
    JOIN users u ON m.sender_id = u.user_id
    WHERE m.case_id = ?
    ORDER BY m.sent_at ASC
");
$messages->bind_param("ii", $user_id, $case_id);
$messages->execute();
$result = $messages->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode(['messages' => $data]);

closeConnection($conn);
?>
