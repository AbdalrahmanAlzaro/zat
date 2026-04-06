<?php
$page_title = 'الإحصائيات والتحليلات';
require_once '../config/database.php';
require_once '../config/session.php';
requireRole('admin');

$conn = getConnection();

$stats = $conn->query("
    SELECT 
        (SELECT COUNT(*) FROM users WHERE role = 'client') as total_clients,
        (SELECT COUNT(*) FROM users WHERE role = 'therapist') as total_therapists,
        (SELECT COUNT(*) FROM appointments WHERE status = 'completed') as completed_sessions,
        (SELECT COUNT(*) FROM cases WHERE status = 'active') as active_cases,
        (SELECT COUNT(*) FROM assessment_results) as total_assessments,
        (SELECT COUNT(*) FROM messages) as total_messages
")->fetch_assoc();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">الإحصائيات والتحليلات</h2>
    
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card stat-card">
                <div class="stat-number"><?php echo $stats['total_clients']; ?></div>
                <div class="stat-label">إجمالي العملاء</div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card stat-card">
                <div class="stat-number"><?php echo $stats['total_therapists']; ?></div>
                <div class="stat-label">عدد المعالجين</div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card stat-card">
                <div class="stat-number"><?php echo $stats['completed_sessions']; ?></div>
                <div class="stat-label">الجلسات المكتملة</div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card stat-card">
                <div class="stat-number"><?php echo $stats['active_cases']; ?></div>
                <div class="stat-label">الحالات النشطة</div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card stat-card">
                <div class="stat-number"><?php echo $stats['total_assessments']; ?></div>
                <div class="stat-label">التقييمات المكتملة</div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card stat-card">
                <div class="stat-number"><?php echo $stats['total_messages']; ?></div>
                <div class="stat-label">إجمالي الرسائل</div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h5>نظرة عامة</h5>
        </div>
        <div class="card-body">
            <p>منصة ذات تخدم <?php echo $stats['total_clients']; ?> عميل من خلال <?php echo $stats['total_therapists']; ?> معالج متخصص.</p>
            <p>تم إكمال <?php echo $stats['completed_sessions']; ?> جلسة علاجية حتى الآن.</p>
        </div>
    </div>
</div>

<?php 
closeConnection($conn);
require_once '../includes/footer.php'; 
?>
