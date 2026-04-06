<?php
$page_title = 'ألعاب التركيز';
require_once '../config/database.php';
require_once '../config/session.php';
requireRole('client');

$conn = getConnection();

$games = $conn->query("SELECT * FROM focus_games ORDER BY difficulty_level, game_name");

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">ألعاب التركيز والانتباه</h2>
    
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> هذه الألعاب مصممة لتحسين التركيز والانتباه. اختر لعبة وابدأ التدريب!
    </div>
    
    <div class="row">
        <?php while ($game = $games->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-gamepad fa-3x text-primary mb-3"></i>
                        <h5><?php echo htmlspecialchars($game['game_name']); ?></h5>
                        <p><?php echo htmlspecialchars($game['description']); ?></p>
                        <span class="badge bg-<?php 
                            echo $game['difficulty_level'] === 'easy' ? 'success' : 
                                 ($game['difficulty_level'] === 'medium' ? 'warning' : 'danger'); 
                        ?>">
                            <?php 
                            $levels = ['easy' => 'سهل', 'medium' => 'متوسط', 'hard' => 'صعب'];
                            echo $levels[$game['difficulty_level']];
                            ?>
                        </span>
                    </div>
                    <div class="card-footer text-center">
                        <a href="play-game.php?id=<?php echo $game['game_id']; ?>" class="btn btn-primary">
                            <i class="fas fa-play"></i> العب الآن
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
