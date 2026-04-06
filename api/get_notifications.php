<?php
require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$conn = getConnection();
$user_id = getUserId();

$query = $conn->prepare("SELECT COUNT(*) as unread_count FROM notifications WHERE user_id = ? AND is_read = 0");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result()->fetch_assoc();

echo json_encode(['unread_count' => $result['unread_count']]);

closeConnection($conn);
?>
