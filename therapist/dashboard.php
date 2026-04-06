<?php
$page_title = 'لوحة التحكم - معالج';
require_once '../config/database.php';
require_once '../config/session.php';
requireRole('therapist');

$conn = getConnection();
$user_id = getUserId();

$therapist_query = $conn->prepare("SELECT therapist_id FROM therapists WHERE user_id = ?");
$therapist_query->bind_param("i", $user_id);
$therapist_query->execute();
$therapist_result = $therapist_query->get_result();
$therapist = $therapist_result->fetch_assoc();
$therapist_id = $therapist['therapist_id'];

$stats_query = $conn->prepare("
    SELECT 
        (SELECT COUNT(*) FROM cases WHERE therapist_id = ? AND status = 'active') as active_cases,
        (SELECT COUNT(*) FROM appointments a 
         JOIN cases c ON a.case_id = c.case_id 
         WHERE c.therapist_id = ? AND a.status = 'confirmed' 
         AND a.appointment_date >= CURDATE()) as upcoming_sessions,
        (SELECT COUNT(*) FROM messages m 
         JOIN cases c ON m.case_id = c.case_id 
         WHERE c.therapist_id = ? AND m.is_read = 0 AND m.receiver_id = ?) as unread_messages
");
$stats_query->bind_param("iiii", $therapist_id, $therapist_id, $therapist_id, $user_id);
$stats_query->execute();
$stats = $stats_query->get_result()->fetch_assoc();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">لوحة التحكم - معالج</h2>
    
    <div class="row">
        <div class="col-md-4">
            <div class="card dashboard-card">
                <h3><?php echo $stats['active_cases']; ?></h3>
                <p>الحالات النشطة</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="background: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%); color: white; padding: 30px;">
                <h3><?php echo $stats['upcoming_sessions']; ?></h3>
                <p>الجلسات القادمة</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); color: white; padding: 30px;">
                <h3><?php echo $stats['unread_messages']; ?></h3>
                <p>رسائل غير مقروءة</p>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>الإجراءات السريعة</h5>
                </div>
                <div class="card-body">
                    <a href="my-cases.php" class="btn btn-primary me-2">عرض الحالات</a>
                    <a href="schedule.php" class="btn btn-info me-2">الجدول الزمني</a>
                    <a href="messages.php" class="btn btn-success me-2">الرسائل</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
closeConnection($conn);
require_once '../includes/footer.php'; 
?>
