<?php
$page_title = 'مواعيدي';
require_once '../config/database.php';
require_once '../config/session.php';
require_once '../config/helpers.php';
requireRole('client');

$conn = getConnection();
$user_id = getUserId();

$client_query = $conn->prepare("SELECT client_id FROM clients WHERE user_id = ?");
$client_query->bind_param("i", $user_id);
$client_query->execute();
$client = $client_query->get_result()->fetch_assoc();
$client_id = $client['client_id'];

// Get all appointments
$appointments = $conn->prepare("
    SELECT a.*, u.full_name as therapist_name, t.specialization
    FROM appointments a
    JOIN cases c ON a.case_id = c.case_id
    JOIN therapists th ON c.therapist_id = th.therapist_id
    JOIN users u ON th.user_id = u.user_id
    LEFT JOIN therapists t ON th.therapist_id = t.therapist_id
    WHERE c.client_id = ?
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$appointments->bind_param("i", $client_id);
$appointments->execute();
$result = $appointments->get_result();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">مواعيدي</h2>
    
    <div class="card">
        <div class="card-header">
            <h5>جميع المواعيد</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>الوقت</th>
                            <th>المعالج</th>
                            <th>التخصص</th>
                            <th>النوع</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows === 0): ?>
                            <tr>
                                <td colspan="7" class="text-center">لا توجد مواعيد</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($appointment = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo formatDate($appointment['appointment_date'], 'd/m/Y'); ?></td>
                                    <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($appointment['therapist_name']); ?></td>
                                    <td><?php echo htmlspecialchars($appointment['specialization']); ?></td>
                                    <td>
                                        <?php if ($appointment['session_type'] === 'online'): ?>
                                            <span class="badge bg-info">عبر الإنترنت</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">في المركز</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo getStatusBadge($appointment['status']); ?>">
                                            <?php 
                                            $statuses = [
                                                'requested' => 'قيد المراجعة',
                                                'confirmed' => 'مؤكد',
                                                'completed' => 'مكتمل',
                                                'cancelled' => 'ملغي'
                                            ];
                                            echo $statuses[$appointment['status']];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($appointment['status'] === 'confirmed' && $appointment['session_type'] === 'online'): ?>
                                            <a href="<?php echo $appointment['meeting_link']; ?>" class="btn btn-sm btn-success" target="_blank">
                                                <i class="fas fa-video"></i> دخول الجلسة
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="mt-3">
        <a href="book-appointment.php" class="btn btn-primary">حجز موعد جديد</a>
    </div>
</div>

<?php 
closeConnection($conn);
require_once '../includes/footer.php'; 
?>
