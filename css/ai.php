<?php
// Bật hiển thị lỗi (chỉ dùng khi phát triển)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Mảng câu hỏi trắc nghiệm
$questions = [
    [
        "question" => "PHP là viết tắt của cụm từ nào?",
        "options" => [
            "A" => "Personal Home Page",
            "B" => "Private Hypertext Processor",
            "C" => "PHP: Hypertext Preprocessor",
            "D" => "Programming Home Protocol"
        ],
        "answer" => "C"
    ],
    [
        "question" => "Hàm nào dùng để xuất dữ liệu ra màn hình trong PHP?",
        "options" => [
            "A" => "echo",
            "B" => "print",
            "C" => "printf",
            "D" => "Tất cả các đáp án trên"
        ],
        "answer" => "D"
    ]
];

// Xử lý khi người dùng gửi form
$score = 0;
$total = count($questions);
$resultMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($questions as $index => $q) {
        $userAnswer = isset($_POST["q$index"]) ? $_POST["q$index"] : null;
        if ($userAnswer === $q["answer"]) {
            $score++;
        }
    }
    $resultMessage = "Bạn trả lời đúng $score / $total câu.";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trắc nghiệm PHP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .question { margin-bottom: 15px; }
        .options label { display: block; }
        .result { font-weight: bold; color: green; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Bài trắc nghiệm PHP</h1>
    <form method="post">
        <?php foreach ($questions as $index => $q): ?>
            <div class="question">
                <p><strong>Câu <?= $index + 1 ?>:</strong> <?= htmlspecialchars($q["question"]) ?></p>
                <div class="options">
                    <?php foreach ($q["options"] as $key => $value): ?>
                        <label>
                            <input type="radio" name="q<?= $index ?>" value="<?= $key ?>" required>
                            <?= "$key. " . htmlspecialchars($value) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <button type="submit">Nộp bài</button>
    </form>

    <?php if ($resultMessage): ?>
        <div class="result"><?= htmlspecialchars($resultMessage) ?></div>
    <?php endif; ?>
</body>
</html>