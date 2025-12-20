<?php
// Cấu hình kết nối MySQL
$host = "localhost";
$user = "root"; // thay bằng user MySQL của bạn
$pass = "";     // thay bằng mật khẩu MySQL của bạn
$dbname = "quiz_db";

// Kết nối CSDL
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy 5 câu hỏi ngẫu nhiên
$sql = "SELECT * FROM questions ORDER BY RAND() LIMIT 5";
$result = $conn->query($sql);

$questions = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }
}

$score = 0;
$total = count($questions);
$resultMessage = "";

// Xử lý khi nộp bài
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $score = 0;
    foreach ($_POST as $qid => $answer) {
        $qid = (int)$qid;
        $stmt = $conn->prepare("SELECT correct FROM questions WHERE id = ?");
        $stmt->bind_param("i", $qid);
        $stmt->execute();
        $stmt->bind_result($correct);
        if ($stmt->fetch() && $answer === $correct) {
            $score++;
        }
        $stmt->close();
    }
    $resultMessage = "Bạn trả lời đúng $score / $total câu.";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trắc nghiệm PHP - MySQL</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .question { margin-bottom: 15px; }
        .options label { display: block; }
        .result { font-weight: bold; color: green; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Bài trắc nghiệm PHP (MySQL)</h1>
    <?php if ($resultMessage): ?>
        <div class="result"><?= htmlspecialchars($resultMessage) ?></div>
        <a href="quiz.php">Làm lại</a>
    <?php else: ?>
        <form method="post">
            <?php foreach ($questions as $q): ?>
                <div class="question">
                    <p><strong><?= htmlspecialchars($q["question"]) ?></strong></p>
                    <div class="options">
                        <?php foreach (['A','B','C','D'] as $opt): ?>
                            <label>
                                <input type="radio" name="<?= $q["id"] ?>" value="<?= $opt ?>" required>
                                <?= $opt . ". " . htmlspecialchars($q["option_" . strtolower($opt)]) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            <button type="submit">Nộp bài</button>
        </form>
    <?php endif; ?>
</body>
</html>
<?php $conn->close(); ?>