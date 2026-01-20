<?php
// config.phpで session_start() と $pdo接続 が行われています
require_once 'config.php';

// 1. URLの「?id=XXX」から、どの記録を表示するか受け取る
$log_id = $_GET['id'] ?? null;

if (!$log_id) {
    die("エラー：インタビューの結果が見つかりませんでした。");
}

// 2. データベースからそのIDのデータを取ってくる
$stmt = $pdo->prepare("SELECT * FROM interview_logs WHERE id = ?");
$stmt->execute([$log_id]);
$log = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$log) {
    die("エラー：指定された記録は存在しません。");
}

// 3. JSONで保存されている会話ログを、PHPの配列に戻す
$transcription = json_decode($log['transcription_json'], true);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>おめでとう！今日の表彰状</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kiwi+Maru:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div id="wrapper">
    <section id="section_result">
        <div class="award-card">
            <div class="award-header">
                <span class="emoji"><?php echo htmlspecialchars($log['stamp_emoji'] ?? '🏆'); ?></span>
                <h1>今日の表彰状</h1>
            </div>

            <div class="award-name">
                <h2><?php echo htmlspecialchars($log['award_name']); ?></h2>
            </div>

            <div class="award-comment">
                <p><?php echo nl2br(htmlspecialchars($log['award_comment'])); ?></p>
            </div>

            <div class="award-footer">
                <p class="date"><?php echo date('Y年m月d日', strtotime($log['created_at'])); ?></p>
                <p class="committee">こどもの気持ち応援委員会</p>
            </div>
        </div>

        <hr>

        <div class="transcript-box">
            <h3>🎙 インタビューのきろく</h3>
            <div class="chat-logs">
                <?php foreach ($transcription as $line): ?>
                    <div class="chat-line <?php echo ($line['speaker'] === '親') ? 'parent' : 'child'; ?>">
                        <span class="speaker"><?php echo htmlspecialchars($line['speaker']); ?>:</span>
                        <span class="text"><?php echo htmlspecialchars($line['text']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="actions">
            <button onclick="location.href='index.php'" id="btn_back">もういちど遊ぶ</button>
            <button onclick="window.print()" id="btn_print">印刷してかざる</button>
        </div>
    </section>
</div>

<script>
$(function() {
    console.log("結果画面が表示されました。ログID: <?php echo $log_id; ?>");
});
</script>

</body>
</html>