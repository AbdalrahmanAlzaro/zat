<?php
$page_title = 'الأنشطة العلاجية';
require_once '../config/database.php';
require_once '../config/session.php';
requireRole('client');

$conn = getConnection();
$user_id = getUserId();

$client_query = $conn->prepare("SELECT client_id FROM clients WHERE user_id = ?");
$client_query->bind_param("i", $user_id);
$client_query->execute();
$client = $client_query->get_result()->fetch_assoc();
$client_id = $client['client_id'];

$activities = $conn->prepare("
    SELECT a.*, u.full_name as therapist_name
    FROM activities a
    JOIN cases c ON a.case_id = c.case_id
    JOIN therapists t ON c.therapist_id = t.therapist_id
    JOIN users u ON t.user_id = u.user_id
    WHERE c.client_id = ?
    ORDER BY a.assigned_date DESC
");
$activities->bind_param("i", $client_id);
$activities->execute();
$result = $activities->get_result();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">الأنشطة العلاجية</h2>
    
    <div class="card">
        <div class="card-header">
            <h5>أنشطتي</h5>
        </div>
        <div class="card-body">
            <?php if ($result->num_rows === 0): ?>
                <p class="text-center">لا توجد أنشطة معينة حالياً</p>
            <?php else: ?>
                <div class="list-group">
                    <?php while ($activity = $result->fetch_assoc()): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5><?php echo htmlspecialchars($activity['activity_title']); ?></h5>
                                    <p class="mb-1"><?php echo htmlspecialchars($activity['description']); ?></p>
                                    <small>من: <?php echo htmlspecialchars($activity['therapist_name']); ?></small><br>
                                    <small>تاريخ التسليم: <?php echo formatDate($activity['due_date'], 'd/m/Y'); ?></small>
                                </div>
                                <div>
                                    <span class="badge bg-<?php echo getStatusBadge($activity['status']); ?>">
                                        <?php 
                                        $statuses = ['pending' => 'قيد الانتظار', 'submitted' => 'مرسل', 'reviewed' => 'تمت المراجعة'];
                                        echo $statuses[$activity['status']];
                                        ?>
                                    </span>
                                    <?php if ($activity['status'] === 'pending'): ?>
                                        <a href="submit-activity.php?id=<?php echo $activity['activity_id']; ?>" class="btn btn-sm btn-primary ms-2">
                                            إرسال الحل
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php 
closeConnection($conn);
require_once '../includes/footer.php'; 
?>
