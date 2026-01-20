<?php
// config.phpの中で session_start(); と DB接続($pdo) が行われている前提
require_once 'config.php';

// もしセッションにお子様の名前がなければ、index.phpに戻す（安全策）
if (!isset($_SESSION['child_name'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>質問を選ぼう</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kiwi+Maru:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div id="wrapper">
    <h2><?php echo htmlspecialchars($_SESSION['child_name']); ?>ちゃんへのインタビュー</h2>
    <p>ききたい内容をチェックしてね！</p>

    <form action="interview.php" method="POST">
        <?php
        // 1. DBからカテゴリー一覧を取得（config.phpの$pdoを使用）
        $stmt = $pdo->query("SELECT * FROM interview_master");
        
        // 2. データの数だけループしてチェックボックスを作る
        while ($row = $stmt->fetch()): 
        ?>
            <label>
                <input type="checkbox" name="question_ids[]" value="<?php echo $row['id']; ?>">
                <?php echo htmlspecialchars($row['category']); ?>
            </label><br>
        <?php endwhile; ?>

        <p>その他に聞きたいこと（アドリブ用）:</p>
        <textarea name="free_input" placeholder="例：好きな食べ物は？"></textarea>

        <button type="submit">インタビュー画面へすすむ</button>
    </form>
</div>

</body>
</html>