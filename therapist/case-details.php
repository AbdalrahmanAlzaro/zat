<?php
$page_title = 'تفاصيل الحالة';
require_once '../config/database.php';
require_once '../config/session.php';
requireRole('therapist');

$conn = getConnection();
$case_id = $_GET['id'] ?? 0;

$case_query = $conn->prepare("
    SELECT c.*, u.full_name as client_name, u.email, u.phone
    FROM cases c
    JOIN clients cl ON c.client_id = cl.client_id
    JOIN users u ON cl.user_id = u.user_id
    WHERE c.case_id = ?
");
$case_query->bind_param("i", $case_id);
$case_query->execute();
$case = $case_query->get_result()->fetch_assoc();

if (!$case) {
    header('Location: my-cases.php');
    exit();
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">تفاصيل الحالة</h2>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>معلومات الحالة</h5>
                </div>
                <div class="card-body">
                    <h4><?php echo htmlspecialchars($case['case_title'] ?? 'حالة جديدة'); ?></h4>
                    <p><strong>العميل:</strong> <?php echo htmlspecialchars($case['client_name']); ?></p>
                    <p><strong>البريد الإلكتروني:</strong> <?php echo htmlspecialchars($case['email']); ?></p>
                    <p><strong>الهاتف:</strong> <?php echo htmlspecialchars($case['phone']); ?></p>
                    <p><strong>تاريخ البداية:</strong> <?php echo formatDate($case['started_date'], 'd/m/Y'); ?></p>
                    <p><strong>الحالة:</strong> 
                        <span class="badge bg-<?php echo getStatusBadge($case['status']); ?>">
                            <?php 
                            $statuses = ['active' => 'نشطة', 'closed' => 'مغلقة', 'on_hold' => 'معلقة'];
                            echo $statuses[$case['status']];
                            ?>
                        </span>
                    </p>
                    
                    <?php if ($case['initial_complaint']): ?>
                        <hr>
                        <h6>الشكوى الأولية:</h6>
                        <p><?php echo nl2br(htmlspecialchars($case['initial_complaint'])); ?></p>
                    <?php endif; ?>
                    
                    <?php if ($case['diagnosis']): ?>
                        <hr>
                        <h6>التشخيص:</h6>
                        <p><?php echo nl2br(htmlspecialchars($case['diagnosis'])); ?></p>
                    <?php endif; ?>
                    
                    <?php if ($case['treatment_plan']): ?>
                        <hr>
                        <h6>خطة العلاج:</h6>
                        <p><?php echo nl2br(htmlspecialchars($case['treatment_plan'])); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>إجراءات سريعة</h5>
                </div>
                <div class="card-body">
                    <a href="add-session-note.php?case_id=<?php echo $case_id; ?>" class="btn btn-primary btn-block mb-2">
                        <i class="fas fa-notes-medical"></i> إضافة ملاحظة جلسة
                    </a>
                    <a href="assign-activity.php?case_id=<?php echo $case_id; ?>" class="btn btn-info btn-block mb-2">
                        <i class="fas fa-tasks"></i> تعيين نشاط
                    </a>
                    <a href="view-assessments.php?case_id=<?php echo $case_id; ?>" class="btn btn-success btn-block mb-2">
                        <i class="fas fa-chart-line"></i> عرض التقييمات
                    </a>
                    <a href="../client/chat.php?case_id=<?php echo $case_id; ?>" class="btn btn-warning btn-block">
                        <i class="fas fa-comments"></i> المراسلة
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
closeConnection($conn);
require_once '../includes/footer.php'; 
?>
