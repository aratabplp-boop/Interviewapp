$(function(){
    
    $("#btn_register").on("click", function(){
        const name = $("#child_name").val();
        const birthday = $("#child_birthday").val();

        // バリデーション
        if(!name || !birthday){
            alert("お名前と生年月日を教えてね！");
            return;
        }
        console.log("登録ボタンが押されました。情報の送信を開始します...");

        // PHPへデータを送る
        $.ajax({
            url: "./register_child.php",
            type: "POST",
            data: {
                child_name: name,
                child_birthday: birthday
            },
            success: function(response) {
                console.log("登録成功！サーバーからのID:", response);
                // 登録できたら、質問選択画面（select.php）へ移動
                window.location.href = "select.php";
            },
            error: function() {
                alert("登録に失敗しました。");
            }
        });


    })


})




$(function(){
    // --- 変数・関数を表すコードとその意味 ---
    let mediaRecorder; // 録音機本体を管理する
    let audioChunks = []; // 録音中のデータの断片を一時保存する配列
    let audioBlob = null; // 最終的に確定した音声ファイル（外の棚）

    console.log("main.jsが読み込まれました。");

    // --- 録音開始（処理を表すコードとその意味） ---
    $("#btn_record_start").on("click", async function () {
        console.log("録音ボタンが押されました。");
        audioChunks = []; // 情報を空にして新しい録音に備える

        // マイクから音を受け取る許可を得る
        const stream = await navigator.mediaDevices.getUserMedia({audio:true});
        mediaRecorder = new MediaRecorder(stream);

        // 録音中にデータが生成されたら、配列にどんどん送って貯める
        mediaRecorder.ondataavailable = (e) => { 
            audioChunks.push(e.data);
            console.log("音声を蓄積中..."); 
        };

        mediaRecorder.start();
        
        // ボタンの状態を「録音中」に切り替える
        $(this).prop("disabled", true); // 自分（開始ボタン）を押せなくする
        $("#btn_record_stop").prop("disabled", false);
        $("#btn_send_voice").prop("disabled", true);
        $("#status_indicator").text('🔴 録音中... 親子で楽しくお話ししてね！').css('color', 'red');
    });

    // --- 録音停止 ---
    $("#btn_record_stop").on("click", function(){
        console.log("停止ボタンが押されました");
        mediaRecorder.stop();

        // 録音が完全に停止した時に行われる処理
        mediaRecorder.onstop = () => {
            // 外の変数audioBlobに情報を送る
            audioBlob = new Blob(audioChunks, {type: "audio/webm"});
            console.log("録音データが確定しました。送信可能です。");

            // ボタンの状態を更新
            $("#btn_record_start").prop("disabled", false).text("録音しなおす");
            $("#btn_record_stop").prop("disabled", true);
            $("#btn_send_voice").prop("disabled", false); // 送信ボタンを解禁！
            $("#status_indicator").text('✅ 録音完了！表彰ボタンを押してね').css('color', 'green');
        };
    });

    // --- 送信実行 ---

    $("#btn_send_voice").on("click", function(){
        // 棚(audioBlob)にデータが入っていなければ、処理を中断する
        if(!audioBlob) return;

        console.log("送信を開始します。");

        // 画面を考察中セクションに切り替える（情報の見せ方を変える）
        $("#section_interview").hide();
        $("#section_processing").show();

        // 配送用の箱(FormData)を作り、音声とヒントを詰める
        const formData = new FormData();
        formData.append("voice_data", audioBlob);
        formData.append("script_hint", $("#interview_script").text());

        // ★ここを追加！ HTML側から名前と年齢を取得して詰め込む
        formData.append("child_name", $("#hidden_child_name").val()); 
        formData.append("child_age", $("#hidden_child_age").val());

        // さくらサーバー（Local host）の process_voice.php へ情報を送る
        $.ajax({
            url: "./process_voice.php",
            type: "POST",
            data: formData,      
            processData: false,  // データを加工せずそのまま送る
            contentType: false,  
            success: function(response){
                console.log("解析成功。サーバーからのID:", response);
                // 成功したら、結果画面(result.php)へ情報を引き継いで移動
                window.location.href = "result.php?id=" + response;
            },
            error: function(err) {
                

                $("#section_processing").hide();
                $("#section_interview").show();
                alert("ごめんね、いまGeminiがおつかれみたい。もう一度「送信」を押してみて！");
            }
        });
    });
});