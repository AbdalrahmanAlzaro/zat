<?php
require_once dirname(__DIR__) . '/config/session.php';
?>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="/zat/index.php">
            <i class="fas fa-brain"></i> ذات للاستشارات النفسية
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (isLoggedIn()): ?>
                    <?php if (getUserRole() === 'client'): ?>
                        <li class="nav-item"><a class="nav-link" href="/zat/client/dashboard.php">لوحة التحكم</a></li>
                        <li class="nav-item"><a class="nav-link" href="/zat/client/book-appointment.php">حجز موعد</a></li>
                        <li class="nav-item"><a class="nav-link" href="/zat/client/my-appointments.php">مواعيدي</a></li>
                        <li class="nav-item"><a class="nav-link" href="/zat/client/assessments.php">التقييمات</a></li>
                        <li class="nav-item"><a class="nav-link" href="/zat/client/focus-games.php">ألعاب التركيز</a></li>
                    <?php elseif (getUserRole() === 'therapist'): ?>
                        <li class="nav-item"><a class="nav-link" href="/zat/therapist/dashboard.php">لوحة التحكم</a></li>
                        <li class="nav-item"><a class="nav-link" href="/zat/therapist/my-cases.php">الحالات</a></li>
                        <li class="nav-item"><a class="nav-link" href="/zat/therapist/schedule.php">الجدول</a></li>
                        <li class="nav-item"><a class="nav-link" href="/zat/therapist/messages.php">الرسائل</a></li>
                    <?php elseif (getUserRole() === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="/zat/admin/dashboard.php">لوحة التحكم</a></li>
                        <li class="nav-item"><a class="nav-link" href="/zat/admin/users.php">المستخدمون</a></li>
                        <li class="nav-item"><a class="nav-link" href="/zat/admin/therapists.php">المعالجون</a></li>
                        <li class="nav-item"><a class="nav-link" href="/zat/admin/analytics.php">الإحصائيات</a></li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="/zat/notifications.php">
                            <i class="fas fa-bell"></i>
                            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle" id="notification-badge" style="display:none;">0</span>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo getUserName(); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/zat/profile.php">الملف الشخصي</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/zat/auth/logout.php">تسجيل الخروج</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/zat/auth/login.php">تسجيل الدخول</a></li>
                    <li class="nav-item"><a class="nav-link" href="/zat/auth/register.php">إنشاء حساب</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
