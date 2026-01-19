<?php
// process_voice.php
require_once 'config.php';

// 1. JSから届いた音声を受け取る
$audioFile = $_FILES["voice_data"];
$scriptHint = $_POST["script_hint"]??;

// 2. 音声をuploadsフォルダに移動させる（情報の保管）
$uploadPath = UPLOAD_DIR . date("YmdHis") . ".webm";
move_uploaded_file($audioFile["tmp_name"], $uploadPath);

// 3. Gamini APIへ送る「魔法の荷物を準備する」
// 音声データはbase64という形式にエンコードして梱包

$audioBase64 = base64_encode(file_get_contents($uploadPath));

$payload = [
    "contents" => [
        [
            "parts" => [
                ["text" => "あなたは、親子の対話を世界一温かく見守る「こども表彰委員会」の会長です。

【現在の状況】 今、あるご家庭で「今日のインタビュー」という大切な時間が行われました。 親御さんはお子様の成長を願い、お子様は今日一日の出来事を一生懸命言葉にしようとしています。 音声の冒頭、親御さんが「それではインタビューを始めます」と宣言し、最初にお子様の名前を確認する儀式からスタートします。

【入力データ】

インタビュー音声：親子二人の会話です。

親が用意した質問案：{$script_hint} 
※親御さんはお子様の反応を見てアドリブを入れることがありますが、その場のライブ感を優先して解析してください。

【あなたの仕事】

耳を澄ませて聞き分け（話者分離）: [親] と [子供] を正確に判別して文字起こししてください。特にお子様の「えーっと」などの迷いや、楽しそうな笑い声も可能な限り拾ってください。

キラリと光る瞬間を見つける: 会話の中から、お子様の「優しさ」「勇気」「成長」「ユーモア」が感じられる瞬間を特定してください。

今日の賞を授与する: その瞬間を象徴するユニークな「今日の〇〇賞」を考えてください。

心を込めた表彰文: お子様に直接語りかけるような、自己肯定感が爆上がりする100文字程度のメッセージを作ってください。

【出力形式（JSON厳守）】 { "transcription": [ {"speaker": "親", "text": "それではインタビューを始めます！お名前は？"}, {"speaker": "子供", "text": "〇〇です！"} ], "award_name": "...", "award_comment": "...", "stamp_emoji": "..." }"],
                [
                    "inline_data" => [
                        "mime_type" => "audio/webm",
                        "data" => $audioBase64
                    ]
                ]
            ]
        ]
    ]
];


// 4. APIへ送信（cURLの実行）
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . GEMINI_API_KEY;


$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type : application/json"]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);


// 5. 結果を解析してDBに保存（物語の記録）
$result = json_decode($response, true);
$ai_json = $result["candidates"][0]["content"]["parts"][0]["text"];
$data = json_decode($ai_json, true);

// DBへ保存
$stmt = $pdo ->prepare("INSERT INTO interview_logs(voice_path, transcription_json, award_name, award_comment) VALUES(?, ?, ?, ?)");
$stmt -> execute([
   $fileName,
   json_encode($data["transcription"], JSON_UNESCAPED_UNICODE),
   $data["award_name"];
   $data["award_comment"]

]);

// 最後に、新しく作ったデータのＩＤをＪＳに返して結果画面へ誘導
echo $pdo ->lastInsertID();


