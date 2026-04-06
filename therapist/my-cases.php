<?php
$page_title = 'حالاتي';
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

$cases = $conn->prepare("
    SELECT c.*, u.full_name as client_name, cl.client_id,
           (SELECT COUNT(*) FROM appointments a WHERE a.case_id = c.case_id) as total_sessions
    FROM cases c
    JOIN clients cl ON c.client_id = cl.client_id
    JOIN users u ON cl.user_id = u.user_id
    WHERE c.therapist_id = ?
    ORDER BY c.status, c.created_at DESC
");
$cases->bind_param("i", $therapist_id);
$cases->execute();
$result = $cases->get_result();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">حالاتي</h2>
    
    <div class="card">
        <div class="card-header">
            <h5>جميع الحالات</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>العميل</th>
                            <th>عنوان الحالة</th>
                            <th>تاريخ البداية</th>
                            <th>عدد الجلسات</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows === 0): ?>
                            <tr>
                                <td colspan="6" class="text-center">لا توجد حالات</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($case = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($case['client_name']); ?></td>
                                    <td><?php echo htmlspecialchars($case['case_title'] ?? 'حالة جديدة'); ?></td>
                                    <td><?php echo formatDate($case['started_date'], 'd/m/Y'); ?></td>
                                    <td><?php echo $case['total_sessions']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo getStatusBadge($case['status']); ?>">
                                            <?php 
                                            $statuses = ['active' => 'نشطة', 'closed' => 'مغلقة', 'on_hold' => 'معلقة'];
                                            echo $statuses[$case['status']];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="case-details.php?id=<?php echo $case['case_id']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> عرض التفاصيل
                                        </a>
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
