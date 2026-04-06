<?php
session_start();

$page_title = 'لوحة التحكم - عميل';
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: /zat/auth/login.php');
    exit();
}

if ($_SESSION['role'] !== 'client') {
    header('Location: /zat/auth/login.php');
    exit();
}

$conn = getConnection();
$user_id = $_SESSION['user_id'];

$client_query = $conn->prepare("SELECT client_id FROM clients WHERE user_id = ?");
$client_query->bind_param("i", $user_id);
$client_query->execute();
$client_result = $client_query->get_result();

if ($client_result->num_rows > 0) {
    $client = $client_result->fetch_assoc();
    $client_id = $client['client_id'];
} else {
    $create_client = $conn->prepare("INSERT INTO clients (user_id) VALUES (?)");
    $create_client->bind_param("i", $user_id);
    $create_client->execute();
    $client_id = $conn->insert_id;
}

$stats_query = $conn->prepare("
    SELECT 
        (SELECT COUNT(*) FROM cases WHERE client_id = ?) as total_cases,
        (SELECT COUNT(*) FROM appointments a 
         JOIN cases c ON a.case_id = c.case_id 
         WHERE c.client_id = ? AND a.status IN ('requested', 'confirmed')) as upcoming_appointments,
        (SELECT COUNT(*) FROM assessment_results ar 
         JOIN cases c ON ar.case_id = c.case_id 
         WHERE c.client_id = ?) as assessments_taken
");
$stats_query->bind_param("iii", $client_id, $client_id, $client_id);
$stats_query->execute();
$stats = $stats_query->get_result()->fetch_assoc();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>مرحباً، <?php echo htmlspecialchars($_SESSION['full_name']); ?>! 👋</h2>
            <p class="text-muted">لوحة التحكم - عميل</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); padding: 30px; border-radius: 15px;">
                <h3><?php echo $stats['total_cases']; ?></h3>
                <p>الحالات النشطة</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); padding: 30px; border-radius: 15px;">
                <h3><?php echo $stats['upcoming_appointments']; ?></h3>
                <p>المواعيد القادمة</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; border-radius: 15px;">
                <h3><?php echo $stats['assessments_taken']; ?></h3>
                <p>التقييمات المكتملة</p>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>الإجراءات السريعة</h5>
                </div>
                <div class="card-body">
                    <a href="book-appointment.php" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-calendar-plus"></i> حجز موعد جديد
                    </a>
                    <a href="assessments.php" class="btn btn-info w-100 mb-2">
                        <i class="fas fa-clipboard-list"></i> إجراء تقييم نفسي
                    </a>
                    <a href="focus-games.php" class="btn btn-success w-100 mb-2">
                        <i class="fas fa-gamepad"></i> ألعاب التركيز
                    </a>
                    <a href="activities.php" class="btn btn-warning w-100">
                        <i class="fas fa-tasks"></i> الأنشطة العلاجية
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>نصائح اليوم</h5>
                </div>
                <div class="card-body">
                    <p><i class="fas fa-lightbulb text-warning"></i> خصص 10 دقائق يومياً للتأمل والاسترخاء</p>
                    <p><i class="fas fa-lightbulb text-warning"></i> مارس الرياضة بانتظام لتحسين صحتك النفسية</p>
                    <p><i class="fas fa-lightbulb text-warning"></i> تواصل مع معالجك عند الحاجة</p>
                    <p><i class="fas fa-lightbulb text-warning"></i> احرص على النوم الكافي (7-8 ساعات يومياً)</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="alert alert-info">
                <h5><i class="fas fa-info-circle"></i> مرحباً بك في منصة ذات!</h5>
                <p>يمكنك الآن حجز المواعيد مع المعالجين، إجراء التقييمات النفسية، والوصول إلى الأنشطة العلاجية.</p>
            </div>
        </div>
    </div>
</div>

<?php
closeConnection($conn);
require_once '../includes/footer.php';
?>