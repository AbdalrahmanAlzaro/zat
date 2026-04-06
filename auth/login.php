<?php
session_start();

$page_title = 'تسجيل الدخول';
require_once '../config/database.php';

$error = '';
$debug = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $debug .= "Email: $email\n";
    $debug .= "Password length: " . strlen($password) . "\n";

    if (empty($email) || empty($password)) {
        $error = 'يرجى إدخال البريد الإلكتروني وكلمة المرور';
    } else {
        $conn = getConnection();

        $stmt = $conn->prepare("SELECT user_id, full_name, email, password_hash, role, is_active FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            $debug .= "User found: {$user['full_name']}\n";
            $debug .= "Role: {$user['role']}\n";
            $debug .= "Active: " . ($user['is_active'] ? 'Yes' : 'No') . "\n";

            if (!$user['is_active']) {
                $error = 'هذا الحساب غير نشط';
            } elseif (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['logged_in'] = true;

                $debug .= "Session created:\n";
                $debug .= print_r($_SESSION, true);

                switch ($user['role']) {
                    case 'admin':
                        $redirect = '/zat/admin/dashboard.php';
                        break;
                    case 'therapist':
                        $redirect = '/zat/therapist/dashboard.php';
                        break;
                    case 'client':
                        $redirect = '/zat/client/dashboard.php';
                        break;
                    default:
                        $redirect = '/zat/index.php';
                }

                $debug .= "Redirecting to: $redirect\n";

                header("Location: $redirect");
                exit();
            } else {
                $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة';
                $debug .= "Password verification failed\n";
            }
        } else {
            $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة';
            $debug .= "User not found\n";
        }

        $stmt->close();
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

    .login-container {
        max-width: 450px;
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

    .test-accounts {
        background: rgba(255, 255, 255, 0.95);
        padding: 20px;
        border-radius: 15px;
        margin-top: 20px;
    }
</style>

<div class="login-container">
    <div class="card">
        <div class="card-header text-center">
            <h3 class="mb-0">تسجيل الدخول</h3>
        </div>
        <div class="card-body p-4">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($debug && isset($_GET['debug'])): ?>
                <div class="alert alert-info">
                    <pre><?php echo htmlspecialchars($debug); ?></pre>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">كلمة المرور</label>
                    <input type="password" class="form-control" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">دخول</button>
            </form>

            <div class="mt-3 text-center">
                <p>ليس لديك حساب؟ <a href="register.php">إنشاء حساب</a></p>
            </div>
        </div>
    </div>

    <div class="test-accounts">
        <h6 class="text-center mb-3">حسابات تجريبية:</h6>
        <small>
            <strong>عميل:</strong> ahmad@example.com / client123<br>
            <strong>معالج:</strong> sara@zat.ps / therapist123<br>
            <strong>مسؤول:</strong> admin@zat.ps / admin123
        </small>
    </div>
</div>