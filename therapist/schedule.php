<?php
$page_title = 'جدول المواعيد';
require_once '../config/database.php';
require_once '../config/session.php';
requireRole('therapist');

$conn = getConnection();
$user_id = getUserId();

$therapist_query = $conn->prepare("SELECT therapist_id FROM therapists WHERE user_id = ?");
$therapist_query->bind_param("i", $user_id);
$therapist_query->execute();
$therapist = $therapist_query->get_result()->fetch_assoc();
$therapist_id = $therapist['therapist_id'];

$appointments = $conn->prepare("
    SELECT a.*, u.full_name as client_name, ca.case_title
    FROM appointments a
    JOIN cases ca ON a.case_id = ca.case_id
    JOIN clients c ON ca.client_id = c.client_id
    JOIN users u ON c.user_id = u.user_id
    WHERE ca.therapist_id = ? AND a.appointment_date >= CURDATE()
    ORDER BY a.appointment_date, a.appointment_time
");
$appointments->bind_param("i", $therapist_id);
$appointments->execute();
$result = $appointments->get_result();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">جدول المواعيد</h2>

    <div class="card">
        <div class="card-header">
            <h5>المواعيد القادمة</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>الوقت</th>
                            <th>العميل</th>
                            <th>النوع</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows === 0): ?>
                            <tr>
                                <td colspan="6" class="text-center">لا توجد مواعيد قادمة</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($appointment = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($appointment['appointment_date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($appointment['client_name']); ?></td>
                                    <td>
                                        <?php if ($appointment['session_type'] === 'online'): ?>
                                            <span class="badge bg-info">عبر الإنترنت</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">في المركز</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $status_badges = [
                                            'requested' => 'warning',
                                            'confirmed' => 'success',
                                            'completed' => 'primary',
                                            'cancelled' => 'danger'
                                        ];
                                        $status_text = [
                                            'requested' => 'قيد المراجعة',
                                            'confirmed' => 'مؤكد',
                                            'completed' => 'مكتمل',
                                            'cancelled' => 'ملغي'
                                        ];
                                        $badge = $status_badges[$appointment['status']] ?? 'secondary';
                                        $text = $status_text[$appointment['status']] ?? $appointment['status'];
                                        ?>
                                        <span class="badge bg-<?php echo $badge; ?>"><?php echo $text; ?></span>
                                    </td>
                                    <td>
                                        <?php if ($appointment['status'] === 'requested'): ?>
                                            <a href="confirm-appointment.php?id=<?php echo $appointment['appointment_id']; ?>" class="btn btn-sm btn-success">
                                                تأكيد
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
</div>

<?php
closeConnection($conn);
require_once '../includes/footer.php';
?>