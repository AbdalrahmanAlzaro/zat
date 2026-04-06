<?php
$page_title = 'إرسال نشاط';
require_once '../config/database.php';
require_once '../config/session.php';
require_once '../config/helpers.php';
requireRole('client');

$conn = getConnection();
$activity_id = $_GET['id'] ?? 0;

$activity_query = $conn->prepare("
    SELECT a.*, c.case_id, u.full_name as therapist_name
    FROM activities a
    JOIN cases c ON a.case_id = c.case_id
    JOIN therapists t ON c.therapist_id = t.therapist_id
    JOIN users u ON t.user_id = u.user_id
    WHERE a.activity_id = ?
");
$activity_query->bind_param("i", $activity_id);
$activity_query->execute();
$activity = $activity_query->get_result()->fetch_assoc();

if (!$activity) {
    header('Location: activities.php');
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submission_text = sanitizeInput($_POST['submission_text']);
    $file_path = null;

    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $target_dir = '../uploads/activities/';
        $file_path = uploadFile($_FILES['file'], $target_dir, ['pdf', 'jpg', 'jpeg', 'png', 'mp3', 'mp4']);
    }

    if (!empty($submission_text) || $file_path) {
        $submit = $conn->prepare("INSERT INTO activity_submissions (activity_id, submission_text, file_path) VALUES (?, ?, ?)");
        $submit->bind_param("iss", $activity_id, $submission_text, $file_path);

        if ($submit->execute()) {
            $update = $conn->prepare("UPDATE activities SET status = 'submitted' WHERE activity_id = ?");
            $update->bind_param("i", $activity_id);
            $update->execute();

            $success = 'تم إرسال النشاط بنجاح!';
        } else {
            $error = 'فشل إرسال النشاط.';
        }
    } else {
        $error = 'يرجى كتابة نص أو رفع ملف.';
    }
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">إرسال النشاط</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5><?php echo htmlspecialchars($activity['activity_title']); ?></h5>
                </div>
                <div class="card-body">
                    <p><strong>الوصف:</strong></p>
                    <p><?php echo nl2br(htmlspecialchars($activity['description'])); ?></p>

                    <?php if ($activity['instructions']): ?>
                        <p><strong>التعليمات:</strong></p>
                        <p><?php echo nl2br(htmlspecialchars($activity['instructions'])); ?></p>
                    <?php endif; ?>

                    <p><strong>تاريخ التسليم:</strong> <?php echo formatDate($activity['due_date'], 'd/m/Y'); ?></p>
                    <p><strong>المعالج:</strong> <?php echo htmlspecialchars($activity['therapist_name']); ?></p>

                    <?php if ($activity['status'] === 'submitted'): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> تم إرسال هذا النشاط. في انتظار مراجعة المعالج.
                        </div>
                    <?php elseif ($activity['status'] === 'reviewed'): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-check-double"></i> تمت مراجعة هذا النشاط من قبل المعالج.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>إرسال الحل</h5>
                </div>
                <div class="card-body">
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                        <a href="activities.php" class="btn btn-primary">العودة للأنشطة</a>
                    <?php elseif ($activity['status'] === 'pending'): ?>
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">النص</label>
                                <textarea class="form-control" name="submission_text" rows="5" placeholder="اكتب إجابتك هنا..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">رفع ملف (اختياري)</label>
                                <input type="file" class="form-control" name="file" accept=".pdf,.jpg,.jpeg,.png,.mp3,.mp4">
                                <small class="text-muted">PDF, صور, صوت, فيديو</small>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane"></i> إرسال
                            </button>
                        </form>
                    <?php else: ?>
                        <p class="text-muted">تم إرسال هذا النشاط مسبقاً.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
closeConnection($conn);
require_once '../includes/footer.php';
?>