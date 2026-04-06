<?php
$page_title = 'التنبيهات';
require_once '../config/database.php';
require_once '../config/session.php';
requireRole('admin');

$conn = getConnection();

$alerts = $conn->query("
    SELECT a.*, u.full_name as client_name
    FROM alerts a
    LEFT JOIN cases c ON a.case_id = c.case_id
    LEFT JOIN clients cl ON c.client_id = cl.client_id
    LEFT JOIN users u ON cl.user_id = u.user_id
    ORDER BY a.created_at DESC
");

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">التنبيهات</h2>
    
    <div class="card">
        <div class="card-header">
            <h5>جميع التنبيهات</h5>
        </div>
        <div class="card-body">
            <div class="list-group">
                <?php if ($alerts->num_rows === 0): ?>
                    <p class="text-center">لا توجد تنبيهات</p>
                <?php else: ?>
                    <?php while ($alert = $alerts->fetch_assoc()): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>
                                        <span class="badge bg-<?php 
                                            echo $alert['severity'] === 'critical' ? 'danger' : 
                                                 ($alert['severity'] === 'high' ? 'warning' : 
                                                  ($alert['severity'] === 'medium' ? 'info' : 'secondary')); 
                                        ?>">
                                            <?php echo strtoupper($alert['severity']); ?>
                                        </span>
                                        <?php echo htmlspecialchars($alert['alert_message']); ?>
                                    </h6>
                                    <?php if ($alert['client_name']): ?>
                                        <small>العميل: <?php echo htmlspecialchars($alert['client_name']); ?></small>
                                    <?php endif; ?>
                                    <br>
                                    <small class="text-muted"><?php echo timeAgo($alert['created_at']); ?></small>
                                </div>
                                <div>
                                    <?php if (!$alert['is_resolved']): ?>
                                        <button class="btn btn-sm btn-success">وضع علامة كمعالج</button>
                                    <?php else: ?>
                                        <span class="badge bg-success">تم المعالجة</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php 
closeConnection($conn);
require_once '../includes/footer.php'; 
?>
