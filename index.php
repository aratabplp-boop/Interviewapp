<?php
require_once 'config.php';
// セッションを開始して、登録した子供のIDを保持できるようにする

?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>きいてきいて！ - 登録</title>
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




<!-- <div id="app_container">

    <section id="screen_register" class="screen">
        <h2>お子様の登録</h2>
        <input type="text" id="child_name" placeholder="お名前">
        <input type="date" id="child_birthday">
        <button id="btn_register">登録してスタート</button>
    </section>

    <section id="screen_select" class="screen" style="display:none;">
        <h2>今日のテーマを選ぼう</h2>
        <div class="options">
            <label><input type="checkbox" class="theme_option" value="今日のがんばり">今日のがんばり</label>
            <label><input type="checkbox" class="theme_option" value="うれしかったこと">うれしかったこと</label>
            <label><input type="checkbox" class="theme_option" value="あしたの目標">あしたの目標</label>
        </div>
        <textarea id="free_input" placeholder="その他に聞きたいこと（自由入力）"></textarea>
        <button id="btn_generate_draft">インタビュー原稿作成</button>
    </section>

    <section id="screen_interview" class="screen" style="display:none;">
        <div id="display_question" class="baloon">ここに質問が表示されます</div>
        <div id="status_indicator">待機中</div>
        <button id="btn_record_start">🎤 録音スタート</button>
        <button id="btn_record_stop" disabled>⏹ ストップ（表彰案へ）</button>
    </section>

    <section id="screen_processing" class="screen" style="display:none;">
        <div class="loader"></div>
        <p id="loading_message">Geminiが今日のインタビューを振り返っています...<br>素敵な賞を考えているよ！</p>
    </section>

    <section id="screen_result" class="screen" style="display:none;">
        <h1 id="display_award_title">今日の○○賞！</h1>
        <div id="display_award_stamp">🏆</div>
        <div id="display_transcript" class="log-container">
            </div>
        <button id="btn_save_log">この内容を保存する</button>
        <button id="btn_reset">最初に戻る</button>
    </section>

</div> -->