<?php
require_once 'config.php';
// セッションを開始して、登録した子供のIDを保持できるようにする

?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>きいてきいて！ - 登録</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kiwi+Maru:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div id="wrapper">
    <section id="screen_register">
        <h2>お子様の登録</h2>
        <p>インタビューを始める前に、<br>お子様のことを教えてね！</p>
        
        <div class="input-form">
            <div class="field">
                <label for="child_name">お名前</label>
                <input type="text" id="child_name" placeholder="例：ひかり">
            </div>
            
            <div class="field">
                <label for="child_birthday">生年月日</label>
                <input type="date" id="child_birthday">
            </div>

            <button id="btn_register">登録してスタート！</button>
        </div>
    </section>
</div>

<script src="js/main.js"></script>
</body>
</html>


