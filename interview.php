<?php

require_once "config.php";

// セッションに誕生日があれば計算、なければ「2020-01-01」などを仮で入れる
$bday_str = $_SESSION['child_birthday'] ?? '2020-01-01'; 
$birthDate = new DateTime($bday_str);
$today = new DateTime();
$age = $today->diff($birthDate)->y;


// 1.　前の画面から届いた質問IDと自由入力を受け取る
$selected_ids = $_POST["question_ids"]??[];
$free_input = $_POST["free_input"]??"";

// 2. DBから具体的な質問文を取得する
$questions = [];
if (!empty($selected_ids)){
    $placeholders = implode(',', array_fill(0, count($selected_ids), "?"));
    $stmt = $pdo ->prepare("SELECT question_text FROM interview_master WHERE id IN($placeholders)");
    $stmt -> execute($selected_ids);
    $questions = $stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kiwi+Maru:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <title>インタビュー本番</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div id="wrapper">
    <section id="section_interview">
        <h2>🎤 インタビューを始めよう！</h2>

        <div id="interview_script">
            <p><strong>親御さんへ：</strong>「それではインタビューを始めます」と言ってから開始してくださいね！</p>
            <ul>
                <li>「お名前は何ですか？」</li>
                <?php foreach ($questions as $q): ?>
                    <li>「<?php echo htmlspecialchars($q); ?>」</li>
                <?php endforeach; ?>
                <?php if ($free_input): ?>
                    <li>「<?php echo htmlspecialchars($free_input); ?>」</li>
                <?php endif; ?>
            </ul>
        </div>

        <div id="status_indicator">録音ボタンを押してね</div>
        
        <button id="btn_record_start">録音スタート</button>
        <button id="btn_record_stop" disabled>ストップ</button>
        <hr>
        <button id="btn_send_voice">表彰タイムへ（送信）</button>
    </section>

    <section id="section_processing" style="display:none;">
        <div class="loader"></div> <h2>ただいま表彰案考察中...</h2>
        <p>Geminiが今日のインタビューを振り返っています。<br>素敵な賞を考えているから、そのまま待っててね！</p>
    </section>
</div>

<input type="hidden" id="hidden_child_name" value="<?php echo htmlspecialchars($_SESSION['child_name']); ?>">
<input type="hidden" id="hidden_child_age" value="<?php echo $age; ?>">


<script src="js/main.js"></script>

</body>
</html>