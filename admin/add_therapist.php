<?php
session_start();

$page_title = 'إضافة معالج جديد';
require_once '../config/database.php';
require_once '../config/helpers.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: /zat/auth/login.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitizeInput($_POST['full_name']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $phone = sanitizeInput($_POST['phone']);
    $gender = $_POST['gender'];
    $date_of_birth = $_POST['date_of_birth'];

    $specialization = sanitizeInput($_POST['specialization']);
    $experience_years = intval($_POST['experience_years']);
    $education = sanitizeInput($_POST['education']);
    $license_number = sanitizeInput($_POST['license_number']);
    $consultation_fee = floatval($_POST['consultation_fee']);
    $bio = sanitizeInput($_POST['bio']);

    if (empty($full_name) || empty($email) || empty($password)) {
        $error = 'الرجاء ملء جميع الحقول المطلوبة';
    } elseif (strlen($password) < 6) {
        $error = 'يجب أن تكون كلمة المرور 6 أحرف على الأقل';
    } else {
        $conn = getConnection();

        $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = 'البريد الإلكتروني مسجل مسبقاً';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash, phone, date_of_birth, gender, role) VALUES (?, ?, ?, ?, ?, ?, 'therapist')");
            $stmt->bind_param("ssssss", $full_name, $email, $password_hash, $phone, $date_of_birth, $gender);

            if ($stmt->execute()) {
                $user_id = $conn->insert_id;

                $therapist_stmt = $conn->prepare("INSERT INTO therapists (user_id, specialization, experience_years, education, license_number, consultation_fee, bio) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $therapist_stmt->bind_param("isissds", $user_id, $specialization, $experience_years, $education, $license_number, $consultation_fee, $bio);

                if ($therapist_stmt->execute()) {
                    $success = 'تم إضافة المعالج بنجاح!';
                } else {
                    $error = 'فشل إضافة معلومات المعالج';
                }
                $therapist_stmt->close();
            } else {
                $error = 'فشل إضافة المستخدم';
            }
            $stmt->close();
        }

        $check->close();
        closeConnection($conn);
    }
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4>إضافة معالج جديد</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($success); ?>
                            <br>
                            <a href="therapists.php" class="btn btn-sm btn-success mt-2">عرض جميع المعالجين</a>
                            <a href="add_therapist.php" class="btn btn-sm btn-primary mt-2">إضافة معالج آخر</a>
                        </div>
                    <?php else: ?>
                        <form method="POST">
                            <h5 class="mb-3">المعلومات الشخصية</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">الاسم الكامل *</label>
                                    <input type="text" class="form-control" name="full_name" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">البريد الإلكتروني *</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">كلمة المرور *</label>
                                    <input type="password" class="form-control" name="password" required>
                                    <small class="text-muted">6 أحرف على الأقل</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">رقم الهاتف</label>
                                    <input type="tel" class="form-control" name="phone" placeholder="05xxxxxxxx">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">تاريخ الميلاد</label>
                                    <input type="date" class="form-control" name="date_of_birth">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">الجنس</label>
                                    <select class="form-select" name="gender" required>
                                        <option value="">اختر...</option>
                                        <option value="male">ذكر</option>
                                        <option value="female">أنثى</option>
                                    </select>
                                </div>
                            </div>

                            <hr class="my-4">

                            <h5 class="mb-3">المعلومات المهنية</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">التخصص *</label>
                                    <input type="text" class="form-control" name="specialization" placeholder="مثال: علم النفس السريري" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">سنوات الخبرة *</label>
                                    <input type="number" class="form-control" name="experience_years" min="0" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">المؤهل العلمي</label>
                                    <input type="text" class="form-control" name="education" placeholder="مثال: دكتوراه في علم النفس">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">رقم الترخيص</label>
                                    <input type="text" class="form-control" name="license_number" placeholder="مثال: PSY-2024-001">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">رسوم الاستشارة (بالدولار)</label>
                                <input type="number" class="form-control" name="consultation_fee" step="0.01" min="0" value="0">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">نبذة تعريفية</label>
                                <textarea class="form-control" name="bio" rows="4" placeholder="نبذة مختصرة عن المعالج وخبراته..."></textarea>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-user-plus"></i> إضافة المعالج
                                </button>
                                <a href="dashboard.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-right"></i> العودة للوحة التحكم
                                </a>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>