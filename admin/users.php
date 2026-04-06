<?php
session_start();

$page_title = 'إدارة المستخدمين';
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: /zat/auth/login.php');
    exit();
}

$conn = getConnection();

$users = $conn->query("
    SELECT user_id, full_name, email, phone, role, is_active, created_at
    FROM users
    ORDER BY created_at DESC
");

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">إدارة المستخدمين</h2>

    <div class="card">
        <div class="card-header">
            <h5>جميع المستخدمين</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>الدور</th>
                            <th>تاريخ التسجيل</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($users->num_rows === 0): ?>
                            <tr>
                                <td colspan="6" class="text-center">لا يوجد مستخدمين</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($user = $users->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <?php
                                        $role_badges = [
                                            'admin' => ['text' => 'مسؤول', 'color' => 'danger'],
                                            'therapist' => ['text' => 'معالج', 'color' => 'primary'],
                                            'client' => ['text' => 'عميل', 'color' => 'success']
                                        ];
                                        $role_info = $role_badges[$user['role']] ?? ['text' => $user['role'], 'color' => 'secondary'];
                                        ?>
                                        <span class="badge bg-<?php echo $role_info['color']; ?>">
                                            <?php echo $role_info['text']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        if ($user['created_at']) {
                                            echo date('Y-m-d', strtotime($user['created_at']));
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($user['is_active']): ?>
                                            <span class="badge bg-success">نشط</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">غير نشط</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit_user.php?id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i> تعديل
                                        </a>
                                        <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                            <a href="toggle_user.php?id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-warning">
                                                <?php echo $user['is_active'] ? 'تعطيل' : 'تفعيل'; ?>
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

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>إحصائيات المستخدمين</h5>
                </div>
                <div class="card-body">
                    <?php
                    $stats = [
                        'total' => 0,
                        'admin' => 0,
                        'therapist' => 0,
                        'client' => 0,
                        'active' => 0
                    ];

                    $users->data_seek(0);
                    while ($user = $users->fetch_assoc()) {
                        $stats['total']++;
                        $stats[$user['role']]++;
                        if ($user['is_active']) {
                            $stats['active']++;
                        }
                    }
                    ?>

                    <div class="row text-center">
                        <div class="col-md-3">
                            <h3><?php echo $stats['total']; ?></h3>
                            <p>إجمالي المستخدمين</p>
                        </div>
                        <div class="col-md-3">
                            <h3><?php echo $stats['admin']; ?></h3>
                            <p>المسؤولين</p>
                        </div>
                        <div class="col-md-3">
                            <h3><?php echo $stats['therapist']; ?></h3>
                            <p>المعالجين</p>
                        </div>
                        <div class="col-md-3">
                            <h3><?php echo $stats['client']; ?></h3>
                            <p>العملاء</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
closeConnection($conn);
require_once '../includes/footer.php';
?>