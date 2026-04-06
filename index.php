<?php
$page_title = 'الرئيسية - ذات للاستشارات النفسية';
require_once 'config/session.php';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div class="container mt-5">
    <?php if (isLoggedIn()): ?>
        <div class="row">
            <div class="col-md-12 text-center">
                <h1 class="mb-4">مرحباً بك، <?php echo getUserName(); ?>!</h1>
                <p class="lead">اختر من القائمة أعلاه للوصول إلى الميزات</p>

                <?php if (getUserRole() === 'client'): ?>
                    <div class="mt-4">
                        <a href="client/dashboard.php" class="btn btn-primary btn-lg">لوحة التحكم</a>
                    </div>
                <?php elseif (getUserRole() === 'therapist'): ?>
                    <div class="mt-4">
                        <a href="therapist/dashboard.php" class="btn btn-primary btn-lg">لوحة التحكم</a>
                    </div>
                <?php elseif (getUserRole() === 'admin'): ?>
                    <div class="mt-4">
                        <a href="admin/dashboard.php" class="btn btn-primary btn-lg">لوحة التحكم</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="jumbotron text-center py-5">
            <h1 class="display-4">ذات للاستشارات النفسية</h1>
            <p class="lead">منصة شاملة تربط الأفراد والعائلات بالمتخصصين النفسيين</p>
            <hr class="my-4">
            <p>ابدأ رحلتك نحو صحة نفسية أفضل اليوم</p>
            <a class="btn btn-primary btn-lg me-2" href="auth/register.php" role="button">إنشاء حساب</a>
            <a class="btn btn-outline-primary btn-lg" href="auth/login.php" role="button">تسجيل الدخول</a>
        </div>

        <div class="row mt-5">
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">حجز المواعيد</h5>
                        <p class="card-text">احجز جلساتك مع المعالجين المتخصصين بسهولة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-comments fa-3x text-success mb-3"></i>
                        <h5 class="card-title">التواصل الآمن</h5>
                        <p class="card-text">تواصل مع معالجك عبر رسائل آمنة ومشفرة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-clipboard-list fa-3x text-info mb-3"></i>
                        <h5 class="card-title">التقييمات النفسية</h5>
                        <p class="card-text">قم بإجراء تقييمات نفسية معتمدة علمياً</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-gamepad fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">ألعاب التركيز</h5>
                        <p class="card-text">تحسين التركيز والانتباه من خلال ألعاب تفاعلية</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-tasks fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">الأنشطة العلاجية</h5>
                        <p class="card-text">أنشطة علاجية منزلية لدعم رحلة العلاج</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">تتبع التقدم</h5>
                        <p class="card-text">راقب تطورك وتحسنك عبر الوقت</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>