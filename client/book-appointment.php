<?php
$page_title = 'حجز موعد';
require_once '../config/database.php';
require_once '../config/session.php';
require_once '../config/helpers.php';
requireRole('client');

$conn = getConnection();
$user_id = getUserId();

// Get client ID
$client_query = $conn->prepare("SELECT client_id FROM clients WHERE user_id = ?");
$client_query->bind_param("i", $user_id);
$client_query->execute();
$client = $client_query->get_result()->fetch_assoc();
$client_id = $client['client_id'];

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $therapist_id = $_POST['therapist_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $session_type = $_POST['session_type'];
    
    // Check if case exists, if not create one
    $case_check = $conn->prepare("SELECT case_id FROM cases WHERE client_id = ? AND therapist_id = ? AND status = 'active'");
    $case_check->bind_param("ii", $client_id, $therapist_id);
    $case_check->execute();
    $case_result = $case_check->get_result();
    
    if ($case_result->num_rows > 0) {
        $case = $case_result->fetch_assoc();
        $case_id = $case['case_id'];
    } else {
        // Create new case
        $create_case = $conn->prepare("INSERT INTO cases (client_id, therapist_id, case_title, started_date, status) VALUES (?, ?, 'حالة جديدة', CURDATE(), 'active')");
        $create_case->bind_param("ii", $client_id, $therapist_id);
        $create_case->execute();
        $case_id = $create_case->insert_id;
    }
    
    // Create appointment
    $meeting_link = ($session_type === 'online') ? 'https://meet.zat.ps/' . uniqid() : null;
    $insert_appointment = $conn->prepare("INSERT INTO appointments (case_id, appointment_date, appointment_time, session_type, meeting_link, status) VALUES (?, ?, ?, ?, ?, 'requested')");
    $insert_appointment->bind_param("issss", $case_id, $appointment_date, $appointment_time, $session_type, $meeting_link);
    
    if ($insert_appointment->execute()) {
        // Send notification to therapist
        $therapist_user = $conn->prepare("SELECT user_id FROM therapists WHERE therapist_id = ?");
        $therapist_user->bind_param("i", $therapist_id);
        $therapist_user->execute();
        $therapist_data = $therapist_user->get_result()->fetch_assoc();
        
        sendNotification($conn, $therapist_data['user_id'], 'appointment', 'طلب موعد جديد', 'لديك طلب موعد جديد من ' . getUserName(), '/zat/therapist/my-cases.php');
        
        $success = 'تم إرسال طلب الموعد بنجاح! سيتم إشعارك عند التأكيد.';
    } else {
        $error = 'حدث خطأ أثناء حجز الموعد.';
    }
}

// Get available therapists
$therapists = $conn->query("
    SELECT t.therapist_id, u.full_name, t.specialization, t.consultation_fee, t.rating 
    FROM therapists t 
    JOIN users u ON t.user_id = u.user_id 
    WHERE u.is_active = 1
");

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">حجز موعد</h2>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>اختر المعالج والموعد</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">المعالج</label>
                            <select class="form-select" name="therapist_id" required>
                                <option value="">اختر المعالج...</option>
                                <?php while ($therapist = $therapists->fetch_assoc()): ?>
                                    <option value="<?php echo $therapist['therapist_id']; ?>">
                                        <?php echo htmlspecialchars($therapist['full_name']); ?> 
                                        - <?php echo htmlspecialchars($therapist['specialization']); ?>
                                        (<?php echo $therapist['consultation_fee']; ?> شيكل)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">تاريخ الموعد</label>
                            <input type="date" class="form-control" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">وقت الموعد</label>
                            <input type="time" class="form-control" name="appointment_time" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">نوع الجلسة</label>
                            <select class="form-select" name="session_type" required>
                                <option value="online">جلسة عبر الإنترنت</option>
                                <option value="in_person">جلسة في المركز</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">حجز الموعد</button>
                        <a href="my-appointments.php" class="btn btn-secondary">عرض مواعيدي</a>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>معلومات مهمة</h5>
                </div>
                <div class="card-body">
                    <p><i class="fas fa-info-circle text-info"></i> مدة الجلسة: 60 دقيقة</p>
                    <p><i class="fas fa-clock text-warning"></i> يرجى الحضور قبل 10 دقائق</p>
                    <p><i class="fas fa-bell text-success"></i> سيتم إشعارك عند تأكيد الموعد</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
closeConnection($conn);
require_once '../includes/footer.php'; 
?>
