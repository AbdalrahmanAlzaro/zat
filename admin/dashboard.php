<?php
$page_title = 'لوحة التحكم - مسؤول';
require_once '../config/database.php';
require_once '../config/session.php';
requireRole('admin');

$conn = getConnection();

$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM users) as total_users,
        (SELECT COUNT(*) FROM users WHERE role = 'client') as total_clients,
        (SELECT COUNT(*) FROM users WHERE role = 'therapist') as total_therapists,
        (SELECT COUNT(*) FROM appointments WHERE status = 'completed') as completed_sessions,
        (SELECT COUNT(*) FROM alerts WHERE is_resolved = 0) as pending_alerts
";
$stats = $conn->query($stats_query)->fetch_assoc();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">لوحة التحكم - مسؤول النظام</h2>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card dashboard-card">
                <h3><?php echo $stats['total_users']; ?></h3>
                <p>إجمالي المستخدمين</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; padding: 30px;">
                <h3><?php echo $stats['total_clients']; ?></h3>
                <p>العملاء</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 30px;">
                <h3><?php echo $stats['total_therapists']; ?></h3>
                <p>المعالجون</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card" style="background: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%); color: white; padding: 30px;">
                <h3><?php echo $stats['completed_sessions']; ?></h3>
                <p>الجلسات المكتملة</p>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>إدارة النظام</h5>
                </div>
                <div class="card-body">
                    <a href="users.php" class="btn btn-primary me-2">إدارة المستخدمين</a>
                    <a href="therapists.php" class="btn btn-info me-2">إدارة المعالجين</a>
                    <a href="analytics.php" class="btn btn-success me-2">الإحصائيات</a>
                    <a href="alerts.php" class="btn btn-warning">التنبيهات (<?php echo $stats['pending_alerts']; ?>)</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
closeConnection($conn);
require_once '../includes/footer.php'; 
?>
