<?php
// process_voice.php
require_once 'config.php';

// 1. JSから届いた音声を受け取る
$audioFile = $_FILES["voice_data"];
$scriptHint = $_POST["script_hint"] ?? "質問案なし";

// 2. 音声をuploadsフォルダに移動させる（情報の保管）
$fileName = date("YmdHis") . ".webm"; 
$uploadPath = UPLOAD_DIR . $fileName; 
move_uploaded_file($audioFile["tmp_name"], $uploadPath);

// 3. Gemini APIへ送る「魔法の荷物を準備する」
$audioBase64 = base64_encode(file_get_contents($uploadPath));

// JSから追加で送られてくる情報を受け取る
$childName = $_POST["child_name"] ?? "お子様";
$childAge = $_POST["child_age"] ?? "不明";


// プロンプトを一度変数に格納（一字一句踏襲し、{$scriptHint}を変数展開させる）
$promptText = "あなたは、親子の対話を世界一温かく見守る「こどもの気持ち応援委員会」の会長です。

【本日の主役】
名前：{$childName}
年齢：{$childAge}歳

【現在の状況】 今、あるご家庭で「今日のインタビュー」という大切な時間が行われました。 親御さんはお子様の成長を願い、お子様は今日一日の出来事を一生懸命言葉にしようとしています。 音声の冒頭、親御さんが「それではインタビューを始めます」と宣言し、最初にお子様の名前を確認する儀式からスタートします。

【入力データ】

インタビュー音声：親子二人の会話です。

親が用意した質問案：{$scriptHint} 
※親御さんはお子様の反応を見てアドリブを入れることがありますが、その場のライブ感を優先して解析してください。

【あなたの仕事】

1. 耳を澄ませて聞き分け（話者分離）: [親] と [子供({$childName})] を正確に判別して文字起こししてください。特にお子様の「えーっと」などの迷いや、楽しそうな笑い声も可能な限り拾ってください。
2. 漢字レベルの調整: {$childName}の発言（text）については、以下の基準を厳守してください。
   - 6歳以下の場合：すべて『ひらがな』と『カタカナ』のみで表記。
   - 7歳（小1）の場合：小1で習う漢字以外は使わない。
   - それ以上の場合：学年に応じた適切な漢字を使用。
   ※親の発言は通常の漢字表記で構いません。

3.キラリと光る瞬間を見つける: 会話の中から、お子様の「優しさ」「勇気」「成長」「ユーモア」が感じられる瞬間を特定してください。

4.今日の賞を授与する: その瞬間を象徴するユニークな「今日の〇〇賞」を考えてください。

5.心を込めた表彰文: お子様({$childName})に直接語りかけるような、自己肯定感が爆上がりする100文字程度のメッセージを作ってください。

【出力形式（JSON厳守）】 { \"transcription\": [ {
                         \"speaker\": 
                         \"親\", \"text\": 
                         \"それではインタビューを始めます！お名前は？\"}, 
                         {\"speaker\": \"{$childName}\", \"text\": \"〇〇です！\"} ], 
                         \"award_name\": \"（ここにメッセージ）\", 
                         \"award_comment\": \"...\", 
                         \"stamp_emoji\": \"...\" }";

$payload = [
    "contents" => [
        [
            "parts" => [
                ["text" => $promptText],
                [
                    "inline_data" => [
                        "mime_type" => "audio/webm",
                        "data" => $audioBase64
                    ]
                ]
            ]
        ]
    ],
    "generationConfig" => [
        "response_mime_type" => "application/json"
    ]
];

// 4. APIへ送信（cURLの実行）
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . GEMINI_API_KEY;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE); // 通信状態をチェック
curl_close($ch);

// --- 5. エラーチェック ---
if ($httpCode !== 200) {
    // 503などのエラーが起きたら、IDの代わりに「error」とだけ返す
    http_response_code(500);
    die("error_overloaded");
}


// 6. 結果を解析してDBに保存（物語の記録）
$result = json_decode($response, true);

// APIから正しくデータが来ているかチェック
if (!isset($result["candidates"][0]["content"]["parts"][0]["text"])) {
    http_response_code(500);
    die("error_invalid_response");
}

$ai_json = $result["candidates"][0]["content"]["parts"][0]["text"];
$data = json_decode($ai_json, true);

// DBへ保存
$stmt = $pdo->prepare("INSERT INTO interview_logs(voice_path, transcription_json, award_name, award_comment) VALUES(?, ?, ?, ?)");
$stmt->execute([
   $fileName,
   json_encode($data["transcription"], JSON_UNESCAPED_UNICODE),
   $data["award_name"],
   $data["award_comment"]
]);

// 最後に、新しく作ったデータのIDをJSに返して結果画面へ誘導
echo $pdo->lastInsertId();