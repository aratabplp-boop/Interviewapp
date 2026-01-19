<?php
// 1. 設定ファイルの読み込み（DB接続情報）
require_once 'config.php';

try {
    // 2. データベースへの接続（PDOという道具を使用）
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2>データベース初期化開始...</h2>";

    // 3. 子どもの情報テーブル（画面①用）
    $pdo->exec("CREATE TABLE IF NOT EXISTS children (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        birthday DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    // echo "・children テーブルを確認しました。<br>";

    // 4. インタビュー質問マスター（画面②用）
    $pdo->exec("CREATE TABLE IF NOT EXISTS interview_master (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category VARCHAR(50) NOT NULL,
        question_text TEXT NOT NULL
    )");
    // echo "・interview_master テーブルを確認しました。<br>";

    // 5. インタビューログテーブル（画面④・⑤用）
    // transcription_json: 親子分けされた会話ログ
    // award_name: AIが考えた賞の名前
    // award_comment: AIからのメッセージ
    $pdo->exec("CREATE TABLE IF NOT EXISTS interview_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        child_id INT DEFAULT 1, -- MVPでは便宜上1を固定
        voice_path VARCHAR(255),
        transcription_json JSON,
        award_name VARCHAR(255),
        award_comment TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    // echo "・interview_logs テーブルを確認しました。<br>";

    // 6. 初期データの投入（質問マスターが空の場合のみ）
    $check = $pdo->query("SELECT COUNT(*) FROM interview_master")->fetchColumn();
    if ($check == 0) {
        $stmt = $pdo->prepare("INSERT INTO interview_master (category, question_text) VALUES (?, ?)");
        $masters = [
            ['今日のできごと', '今日はどんな一日だった？一番心に残っていることを教えて！'],
            ['今日のがんばり', '今日、自分で「がんばったな！」って思うことは何かな？'],
            ['うれしかったこと', '今日、心がポカポカしたり、ニコニコになったことはあった？'],
            ['あしたの目標', '明日、楽しみなことや、やってみたいことはある？'],
            ['運動会・イベント', 'もうすぐイベントだね！今の気持ちをインタビューさせて！']
        ];
        foreach ($masters as $m) {
            $stmt->execute($m);
        }
        // echo "・初期質問データを5件投入しました。<br>";
    }

    // echo "<h3>すべての準備が整いました！</h3>";

} catch (PDOException $e) {
    // 接続に失敗した場合は、エラー内容を分かりやすく表示
    // die("エラーが発生しました: " . $e->getMessage());
}
?>