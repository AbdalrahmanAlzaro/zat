<?php
$page_title = 'الرسائل';
require_once '../config/database.php';
require_once '../config/session.php';
requireRole('therapist');

$conn = getConnection();
$user_id = getUserId();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">الرسائل</h2>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>محادثاتي مع العملاء</h5>
                </div>
                <div class="card-body">
                    <p class="text-center">اختر حالة من قائمة الحالات لبدء المحادثة</p>
                    <a href="my-cases.php" class="btn btn-primary">عرض الحالات</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
closeConnection($conn);
require_once '../includes/footer.php'; 
?>
