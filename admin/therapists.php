<?php
session_start();

$page_title = 'إدارة المعالجين';
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: /zat/auth/login.php');
    exit();
}

$conn = getConnection();

$therapists = $conn->query("
    SELECT t.*, u.full_name, u.email, u.phone, u.is_active,
           (SELECT COUNT(*) FROM cases WHERE therapist_id = t.therapist_id) as total_cases
    FROM therapists t
    JOIN users u ON t.user_id = u.user_id
    ORDER BY u.created_at DESC
");

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>إدارة المعالجين</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="add_therapist.php" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> إضافة معالج جديد
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>الهاتف</th>
                            <th>التخصص</th>
                            <th>الخبرة</th>
                            <th>الحالات</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($therapists->num_rows === 0): ?>
                            <tr>
                                <td colspan="8" class="text-center">لا يوجد معالجين مسجلين</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($therapist = $therapists->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($therapist['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($therapist['email']); ?></td>
                                    <td><?php echo htmlspecialchars($therapist['phone'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($therapist['specialization']); ?></td>
                                    <td><?php echo $therapist['experience_years']; ?> سنوات</td>
                                    <td><?php echo $therapist['total_cases']; ?></td>
                                    <td>
                                        <?php if ($therapist['is_active']): ?>
                                            <span class="badge bg-success">نشط</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">غير نشط</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit_therapist.php?id=<?php echo $therapist['therapist_id']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="view_therapist.php?id=<?php echo $therapist['therapist_id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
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