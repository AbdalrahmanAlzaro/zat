<?php
$page_title = 'إنشاء حساب جديد';
require_once '../config/database.php';
require_once '../config/session.php';
require_once '../config/helpers.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitizeInput($_POST['full_name']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = sanitizeInput($_POST['phone']);
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];

    if (empty($full_name)) $errors[] = "الاسم الكامل مطلوب";
    if (empty($email)) $errors[] = "البريد الإلكتروني مطلوب";
    if (empty($password)) $errors[] = "كلمة المرور مطلوبة";
    if ($password !== $confirm_password) $errors[] = "كلمات المرور غير متطابقة";
    if (strlen($password) < 6) $errors[] = "يجب أن تكون كلمة المرور 6 أحرف على الأقل";

    if (empty($errors)) {
        $conn = getConnection();

        $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $errors[] = "البريد الإلكتروني مسجل مسبقاً";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash, phone, date_of_birth, gender, role) VALUES (?, ?, ?, ?, ?, ?, 'client')");
            $stmt->bind_param("ssssss", $full_name, $email, $password_hash, $phone, $date_of_birth, $gender);

            if ($stmt->execute()) {
                $user_id = $conn->insert_id;

                $client_stmt = $conn->prepare("INSERT INTO clients (user_id) VALUES (?)");
                $client_stmt->bind_param("i", $user_id);
                $client_stmt->execute();
                $client_stmt->close();

                $success = "تم التسجيل بنجاح! يمكنك الآن تسجيل الدخول.";
            } else {
                $errors[] = "فشل التسجيل. يرجى المحاولة مرة أخرى.";
            }
            $stmt->close();
        }

        $check->close();
        closeConnection($conn);
    }
}

require_once '../includes/header.php';
?>

<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .register-container {
        max-width: 500px;
        width: 100%;
    }

    .card {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 20px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px;
        font-size: 1.1rem;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
</style>

<div class="register-container">
    <div class="card">
        <div class="card-header text-center">
            <h3 class="mb-0">إنشاء حساب جديد</h3>
        </div>
        <div class="card-body p-4">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                    <br>
                    <a href="login.php" class="btn btn-sm btn-success mt-2">تسجيل الدخول الآن</a>
                </div>
            <?php else: ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">الاسم الكامل</label>
                        <input type="text" class="form-control" name="full_name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">رقم الهاتف</label>
                        <input type="tel" class="form-control" name="phone" placeholder="05xxxxxxxx">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">تاريخ الميلاد</label>
                        <input type="date" class="form-control" name="date_of_birth" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">الجنس</label>
                        <select class="form-select" name="gender" required>
                            <option value="">اختر...</option>
                            <option value="male">ذكر</option>
                            <option value="female">أنثى</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" class="form-control" name="password" required>
                        <small class="text-muted">6 أحرف على الأقل</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">تأكيد كلمة المرور</label>
                        <input type="password" class="form-control" name="confirm_password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">تسجيل</button>
                </form>
            <?php endif; ?>

            <div class="mt-3 text-center">
                <p>لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a></p>
            </div>
        </div>
    </div>
</div>