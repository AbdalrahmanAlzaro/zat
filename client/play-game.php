<?php
$page_title = 'لعبة التركيز';
require_once '../config/database.php';
require_once '../config/session.php';
requireRole('client');

$conn = getConnection();
$game_id = $_GET['id'] ?? 0;

$game_query = $conn->prepare("SELECT * FROM focus_games WHERE game_id = ?");
$game_query->bind_param("i", $game_id);
$game_query->execute();
$game = $game_query->get_result()->fetch_assoc();

if (!$game) {
    header('Location: focus-games.php');
    exit();
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<style>
    .game-container {
        background: white;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        min-height: 500px;
    }

    .game-canvas {
        border: 3px solid #667eea;
        border-radius: 10px;
        margin: 20px auto;
        background: #f8f9fa;
        display: block;
    }

    .color-palette {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin: 20px 0;
        flex-wrap: wrap;
    }

    .color-btn {
        width: 50px;
        height: 50px;
        border: 2px solid #333;
        border-radius: 50%;
        cursor: pointer;
        transition: transform 0.2s;
    }

    .color-btn:hover {
        transform: scale(1.1);
    }

    .color-btn.active {
        border: 4px solid #667eea;
        transform: scale(1.2);
    }

    .score-board {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        margin: 20px 0;
    }

    .controls {
        display: grid;
        grid-template-columns: repeat(3, 60px);
        gap: 10px;
        justify-content: center;
        margin-top: 20px;
    }

    .control-btn {
        width: 60px;
        height: 60px;
        font-size: 24px;
        border: 2px solid #667eea;
        background: white;
        border-radius: 10px;
        cursor: pointer;
    }

    .control-btn:active {
        background: #667eea;
        color: white;
    }
</style>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="game-container">
                <h2><?php echo htmlspecialchars($game['game_name']); ?></h2>
                <p class="lead"><?php echo htmlspecialchars($game['description']); ?></p>

                <div class="score-board">
                    <div class="row">
                        <div class="col-md-4">
                            <h4>النقاط</h4>
                            <h2 id="score">0</h2>
                        </div>
                        <div class="col-md-4">
                            <h4>الوقت</h4>
                            <h2 id="timer">0:00</h2>
                        </div>
                        <div class="col-md-4">
                            <h4>المستوى</h4>
                            <h2><?php
                                $levels = ['easy' => 'سهل', 'medium' => 'متوسط', 'hard' => 'صعب'];
                                echo $levels[$game['difficulty_level']];
                                ?></h2>
                        </div>
                    </div>
                </div>

                <?php if ($game['game_type'] === 'coloring'): ?>
                    <div class="color-palette">
                        <button class="color-btn active" style="background: #FF0000;" onclick="selectColor('#FF0000', this)"></button>
                        <button class="color-btn" style="background: #00FF00;" onclick="selectColor('#00FF00', this)"></button>
                        <button class="color-btn" style="background: #0000FF;" onclick="selectColor('#0000FF', this)"></button>
                        <button class="color-btn" style="background: #FFFF00;" onclick="selectColor('#FFFF00', this)"></button>
                        <button class="color-btn" style="background: #FF00FF;" onclick="selectColor('#FF00FF', this)"></button>
                        <button class="color-btn" style="background: #00FFFF;" onclick="selectColor('#00FFFF', this)"></button>
                        <button class="color-btn" style="background: #FFA500;" onclick="selectColor('#FFA500', this)"></button>
                        <button class="color-btn" style="background: #800080;" onclick="selectColor('#800080', this)"></button>
                        <button class="color-btn" style="background: #FFFFFF;" onclick="selectColor('#FFFFFF', this)">⚪</button>
                        <button class="color-btn" style="background: #000000;" onclick="selectColor('#000000', this)">⚫</button>
                    </div>
                    <canvas id="gameCanvas" class="game-canvas" width="600" height="400"></canvas>

                <?php elseif ($game['game_type'] === 'maze'): ?>
                    <canvas id="gameCanvas" class="game-canvas" width="600" height="600"></canvas>
                    <div class="controls">
                        <div></div>
                        <button class="control-btn" onclick="movePlayer('up')">↑</button>
                        <div></div>
                        <button class="control-btn" onclick="movePlayer('left')">←</button>
                        <div></div>
                        <button class="control-btn" onclick="movePlayer('right')">→</button>
                        <div></div>
                        <button class="control-btn" onclick="movePlayer('down')">↓</button>
                        <div></div>
                    </div>
                    <p class="mt-3">استخدم الأزرار أو مفاتيح الأسهم للتحرك</p>

                <?php else: ?>
                    <div class="alert alert-info">
                        <h4>قريباً!</h4>
                        <p>هذه اللعبة قيد التطوير حالياً.</p>
                    </div>
                <?php endif; ?>

                <div class="mt-4">
                    <button class="btn btn-success btn-lg" onclick="startGame()" id="startBtn">
                        <i class="fas fa-play"></i> ابدأ اللعبة
                    </button>
                    <button class="btn btn-danger btn-lg" onclick="endGame()" id="endBtn" disabled>
                        <i class="fas fa-stop"></i> إنهاء
                    </button>
                    <a href="focus-games.php" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-right"></i> العودة
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let score = 0;
    let timeElapsed = 0;
    let gameInterval;
    let timerInterval;
    let selectedColor = '#FF0000';
    let gameRunning = false;
    let playerX = 70;
    let playerY = 70;
    let playerSize = 20;
    let canvas, ctx;

    function selectColor(color, element) {
        selectedColor = color;
        document.querySelectorAll('.color-btn').forEach(btn => btn.classList.remove('active'));
        element.classList.add('active');
    }

    function startGame() {
        if (gameRunning) return;
        gameRunning = true;
        score = 0;
        timeElapsed = 0;
        updateScore();

        document.getElementById('startBtn').disabled = true;
        document.getElementById('endBtn').disabled = false;

        timerInterval = setInterval(() => {
            timeElapsed++;
            updateTimer();
        }, 1000);

        <?php if ($game['game_type'] === 'coloring'): ?>
            initColoringGame();
        <?php elseif ($game['game_type'] === 'maze'): ?>
            initMazeGame();
        <?php endif; ?>
    }

    function endGame() {
        if (!gameRunning) return;
        gameRunning = false;
        clearInterval(timerInterval);

        document.getElementById('startBtn').disabled = false;
        document.getElementById('endBtn').disabled = true;

        saveScore(<?php echo $game_id; ?>, score, timeElapsed);
        alert('انتهت اللعبة!\n\nالنقاط: ' + score + '\nالوقت: ' + Math.floor(timeElapsed / 60) + ':' + (timeElapsed % 60).toString().padStart(2, '0'));
    }

    function updateScore() {
        document.getElementById('score').textContent = score;
    }

    function updateTimer() {
        const minutes = Math.floor(timeElapsed / 60);
        const seconds = timeElapsed % 60;
        document.getElementById('timer').textContent = minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
    }

    function initColoringGame() {
        canvas = document.getElementById('gameCanvas');
        ctx = canvas.getContext('2d');

        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        ctx.strokeStyle = '#000';
        ctx.lineWidth = 3;

        ctx.beginPath();
        ctx.arc(150, 150, 80, 0, Math.PI * 2);
        ctx.stroke();

        ctx.beginPath();
        ctx.arc(450, 150, 80, 0, Math.PI * 2);
        ctx.stroke();

        ctx.beginPath();
        ctx.arc(300, 300, 100, 0, Math.PI * 2);
        ctx.stroke();

        ctx.beginPath();
        ctx.moveTo(100, 200);
        ctx.lineTo(200, 350);
        ctx.lineTo(50, 350);
        ctx.closePath();
        ctx.stroke();

        ctx.beginPath();
        ctx.moveTo(400, 200);
        ctx.lineTo(500, 350);
        ctx.lineTo(350, 350);
        ctx.closePath();
        ctx.stroke();

        canvas.addEventListener('click', (e) => {
            if (!gameRunning) return;
            const rect = canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            ctx.fillStyle = selectedColor;
            ctx.beginPath();
            ctx.arc(x, y, 15, 0, Math.PI * 2);
            ctx.fill();

            score += 10;
            updateScore();
        });
    }

    function initMazeGame() {
        canvas = document.getElementById('gameCanvas');
        ctx = canvas.getContext('2d');

        playerX = 70;
        playerY = 70;

        drawMaze();

        document.addEventListener('keydown', handleKeyPress);
    }

    function drawMaze() {
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        ctx.fillStyle = '#000';
        ctx.fillRect(50, 50, 500, 20);
        ctx.fillRect(50, 50, 20, 500);
        ctx.fillRect(530, 50, 20, 500);
        ctx.fillRect(50, 530, 500, 20);

        ctx.fillRect(150, 150, 20, 200);
        ctx.fillRect(250, 100, 20, 250);
        ctx.fillRect(350, 200, 20, 250);
        ctx.fillRect(200, 250, 150, 20);

        ctx.fillStyle = '#00FF00';
        ctx.fillRect(playerX, playerY, playerSize, playerSize);

        ctx.fillStyle = '#FF0000';
        ctx.fillRect(510, 510, 30, 30);
    }

    function handleKeyPress(e) {
        if (!gameRunning) return;

        switch (e.key) {
            case 'ArrowUp':
                e.preventDefault();
                movePlayer('up');
                break;
            case 'ArrowDown':
                e.preventDefault();
                movePlayer('down');
                break;
            case 'ArrowLeft':
                e.preventDefault();
                movePlayer('left');
                break;
            case 'ArrowRight':
                e.preventDefault();
                movePlayer('right');
                break;
        }
    }

    function movePlayer(direction) {
        if (!gameRunning) return;

        let newX = playerX;
        let newY = playerY;
        const step = 10;

        switch (direction) {
            case 'up':
                newY -= step;
                break;
            case 'down':
                newY += step;
                break;
            case 'left':
                newX -= step;
                break;
            case 'right':
                newX += step;
                break;
        }

        if (newX >= 60 && newX <= 520 && newY >= 60 && newY <= 520) {
            playerX = newX;
            playerY = newY;
            score += 1;
            updateScore();
            drawMaze();

            if (playerX >= 500 && playerY >= 500) {
                score += 500;
                updateScore();
                alert('فزت! 🎉');
                endGame();
            }
        }
    }

    function saveScore(gameId, finalScore, timeTaken) {
        fetch('/zat/api/save_game_score.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                game_id: gameId,
                score: finalScore,
                time_taken: timeTaken
            })
        }).catch(err => console.log('Score save error:', err));
    }
</script>

<?php
closeConnection($conn);
require_once '../includes/footer.php';
?>