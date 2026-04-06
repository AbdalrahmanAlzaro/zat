<?php
$page_title = 'التقييمات النفسية';
require_once '../config/database.php';
require_once '../config/session.php';
requireRole('client');

$conn = getConnection();

// Get available assessments
$assessments = $conn->query("SELECT * FROM assessments ORDER BY assessment_name");

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">التقييمات النفسية</h2>
    
    <div class="row">
        <?php while ($assessment = $assessments->fetch_assoc()): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5><?php echo htmlspecialchars($assessment['assessment_name']); ?></h5>
                    </div>
                    <div class="card-body">
                        <p><?php echo htmlspecialchars($assessment['description']); ?></p>
                        <p><strong>عدد الأسئلة:</strong> <?php echo $assessment['total_questions']; ?></p>
                        <p><strong>النوع:</strong> <?php echo $assessment['assessment_type']; ?></p>
                    </div>
                    <div class="card-footer">
                        <a href="take-assessment.php?id=<?php echo $assessment['assessment_id']; ?>" class="btn btn-primary">
                            <i class="fas fa-clipboard-list"></i> إجراء التقييم
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php 
closeConnection($conn);
require_once '../includes/footer.php'; 
?>
