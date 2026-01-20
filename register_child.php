<?php
require_once 'config.php';


$name = $_POST['child_name'] ?? '';
$birthday = $_POST['child_birthday'] ?? '';

if ($name && $birthday) {
    try {
        $stmt = $pdo->prepare("INSERT INTO children (name, birthday) VALUES (?, ?)");
        $stmt->execute([$name, $birthday]);
        
        // 新しく作られた子供のIDを取得
        $child_id = $pdo->lastInsertId();
        
        // セッションに保存して、他のページでも誰のインタビューか分かるようにする
        $_SESSION['child_id'] = $child_id;
        $_SESSION['child_name'] = $name;
        $_SESSION['child_birthday'] = $birthday;

        echo $child_id; // 成功した証としてIDを返す
    } catch (PDOException $e) {
        http_response_code(500);
        echo "Error: " . $e->getMessage();
    }
}