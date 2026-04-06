<?php
$page_title = 'إجراء تقييم نفسي';
require_once '../config/database.php';
require_once '../config/session.php';
require_once '../config/helpers.php';
requireRole('client');

$conn = getConnection();
$assessment_id = $_GET['id'] ?? 0;

// Get assessment details
$assessment_query = $conn->prepare("SELECT * FROM assessments WHERE assessment_id = ?");
$assessment_query->bind_param("i", $assessment_id);
$assessment_query->execute();
$assessment = $assessment_query->get_result()->fetch_assoc();

if (!$assessment) {
    header('Location: assessments.php');
    exit();
}

// Assessment questions based on type
$questions = [];
switch ($assessment['assessment_type']) {
    case 'PHQ9':
        $questions = [
            'قلة الاهتمام أو المتعة في فعل الأشياء',
            'الشعور بالإحباط أو الاكتئاب أو اليأس',
            'صعوبة في النوم أو البقاء نائماً، أو النوم أكثر من اللازم',
            'الشعور بالتعب أو قلة الطاقة',
            'ضعف الشهية أو الإفراط في تناول الطعام',
            'الشعور السيء حيال نفسك - أو أنك فاشل أو خذلت نفسك أو عائلتك',
            'صعوبة في التركيز على أشياء مثل قراءة الصحيفة أو مشاهدة التلفزيون',
            'التحرك أو التحدث ببطء شديد بحيث يلاحظه الآخرون، أو العكس - كونك متململاً أو مضطرباً',
            'أفكار أنك ستكون أفضل حالاً ميتاً أو إيذاء نفسك بطريقة ما'
        ];
        break;
    case 'GAD7':
        $questions = [
            'الشعور بالعصبية أو القلق أو التوتر',
            'عدم القدرة على إيقاف القلق أو السيطرة عليه',
            'القلق المفرط حول أشياء مختلفة',
            'صعوبة في الاسترخاء',
            'كونك مضطرباً لدرجة يصعب معها الجلوس ساكناً',
            'سهولة الانزعاج أو الاستثارة',
            'الشعور بالخوف كما لو أن شيئاً سيئاً سيحدث'
        ];
        break;
    case 'PSS':
        $questions = [
            'كم مرة شعرت بالانزعاج بسبب حدوث شيء غير متوقع؟',
            'كم مرة شعرت أنك غير قادر على التحكم في الأمور المهمة في حياتك؟',
            'كم مرة شعرت بالتوتر والضغط؟',
            'كم مرة شعرت بالثقة في قدرتك على التعامل مع مشاكلك الشخصية؟',
            'كم مرة شعرت أن الأمور تسير في طريقك؟',
            'كم مرة وجدت أنك لا تستطيع التعامل مع كل الأشياء التي يجب عليك القيام بها؟',
            'كم مرة تمكنت من التحكم في الانزعاجات في حياتك؟',
            'كم مرة شعرت أنك في السيطرة على الأمور؟',
            'كم مرة غضبت بسبب أشياء خارجة عن سيطرتك؟',
            'كم مرة شعرت أن الصعوبات تتراكم لدرجة أنك لا تستطيع التغلب عليها؟'
        ];
        break;
    case 'CONNERS':
        $questions = [
            'يعاني من صعوبة في البقاء جالساً',
            'متململ أو مفرط النشاط',
            'يشتت انتباهه بسهولة',
            'يجد صعوبة في الانتظار لدوره في الألعاب أو المجموعات',
            'ينطلق بالإجابات قبل اكتمال الأسئلة',
            'صعوبة في اتباع التعليمات',
            'يجد صعوبة في الانتباه',
            'يفقد الأشياء اللازمة للمهام',
            'يبدو أنه لا يستمع',
            'لا ينهي ما يبدأه',
            'يتململ بسهولة',
            'يتحدث بشكل مفرط',
            'يقاطع أو يتطفل على الآخرين',
            'لا يبدو أنه يفهم',
            'يفقد السيطرة على نفسه',
            'يتصرف دون تفكير',
            'يطلب الكثير من الاهتمام',
            'يتحدى بصوت عالٍ',
            'يزعج الأطفال الآخرين',
            'له مزاج متقلب'
        ];
        break;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answers = $_POST['answers'] ?? [];

    if (count($answers) !== count($questions)) {
        $error = 'يرجى الإجابة على جميع الأسئلة';
    } else {
        $total_score = array_sum($answers);

        // Determine severity level
        $severity = 'minimal';
        if ($assessment['assessment_type'] === 'PHQ9') {
            if ($total_score >= 20) $severity = 'severe';
            elseif ($total_score >= 15) $severity = 'moderate';
            elseif ($total_score >= 10) $severity = 'mild';
        } elseif ($assessment['assessment_type'] === 'GAD7') {
            if ($total_score >= 15) $severity = 'severe';
            elseif ($total_score >= 10) $severity = 'moderate';
            elseif ($total_score >= 5) $severity = 'mild';
        }

        // Get or create case
        $user_id = getUserId();
        $client_query = $conn->prepare("SELECT client_id FROM clients WHERE user_id = ?");
        $client_query->bind_param("i", $user_id);
        $client_query->execute();
        $client = $client_query->get_result()->fetch_assoc();
        $client_id = $client['client_id'];

        // Check for existing active case
        $case_query = $conn->prepare("SELECT case_id FROM cases WHERE client_id = ? AND status = 'active' LIMIT 1");
        $case_query->bind_param("i", $client_id);
        $case_query->execute();
        $case_result = $case_query->get_result();

        if ($case_result->num_rows > 0) {
            $case = $case_result->fetch_assoc();
            $case_id = $case['case_id'];
        } else {
            // Create new case (assign to first therapist for now)
            $therapist = $conn->query("SELECT therapist_id FROM therapists LIMIT 1")->fetch_assoc();
            if ($therapist) {
                $create_case = $conn->prepare("INSERT INTO cases (client_id, therapist_id, case_title, started_date, status) VALUES (?, ?, 'تقييم ذاتي', CURDATE(), 'active')");
                $create_case->bind_param("ii", $client_id, $therapist['therapist_id']);
                $create_case->execute();
                $case_id = $conn->insert_id;
            }
        }

        // Save assessment result
        if (isset($case_id)) {
            $answers_json = json_encode($answers);
            $save_result = $conn->prepare("INSERT INTO assessment_results (case_id, assessment_id, total_score, severity_level, answers) VALUES (?, ?, ?, ?, ?)");
            $save_result->bind_param("iiiss", $case_id, $assessment_id, $total_score, $severity, $answers_json);

            if ($save_result->execute()) {
                $success = 'تم حفظ نتائج التقييم بنجاح!';

                // Create alert if severe
                if (in_array($severity, ['severe', 'very_severe'])) {
                    createAlert($conn, $case_id, 'critical_score', 'نتيجة تقييم حرجة: ' . $assessment['assessment_name'], 'critical');
                }
            }
        }
    }
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4"><?php echo htmlspecialchars($assessment['assessment_name']); ?></h2>

    <div class="card">
        <div class="card-body">
            <p class="lead"><?php echo htmlspecialchars($assessment['description']); ?></p>
            <p><strong>عدد الأسئلة:</strong> <?php echo count($questions); ?></p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                    <br>
                    <a href="assessments.php" class="btn btn-success mt-2">العودة للتقييمات</a>
                </div>
            <?php else: ?>
                <form method="POST">
                    <div class="alert alert-info">
                        <strong>تعليمات:</strong> يرجى تقييم كل عبارة بناءً على شعورك خلال الأسبوعين الماضيين.
                        <br>0 = على الإطلاق | 1 = عدة أيام | 2 = أكثر من نصف الأيام | 3 = كل يوم تقريباً
                    </div>

                    <?php foreach ($questions as $index => $question): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <h6>السؤال <?php echo $index + 1; ?>:</h6>
                                <p><?php echo htmlspecialchars($question); ?></p>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="answers[<?php echo $index; ?>]" id="q<?php echo $index; ?>_0" value="0" required>
                                    <label class="btn btn-outline-primary" for="q<?php echo $index; ?>_0">0</label>

                                    <input type="radio" class="btn-check" name="answers[<?php echo $index; ?>]" id="q<?php echo $index; ?>_1" value="1">
                                    <label class="btn btn-outline-primary" for="q<?php echo $index; ?>_1">1</label>

                                    <input type="radio" class="btn-check" name="answers[<?php echo $index; ?>]" id="q<?php echo $index; ?>_2" value="2">
                                    <label class="btn btn-outline-primary" for="q<?php echo $index; ?>_2">2</label>

                                    <input type="radio" class="btn-check" name="answers[<?php echo $index; ?>]" id="q<?php echo $index; ?>_3" value="3">
                                    <label class="btn btn-outline-primary" for="q<?php echo $index; ?>_3">3</label>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <button type="submit" class="btn btn-primary btn-lg w-100">إرسال التقييم</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
closeConnection($conn);
require_once '../includes/footer.php';
?>