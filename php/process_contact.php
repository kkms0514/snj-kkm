<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// PHPMailerのクラスを読み込む
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';  // Composerでインストールされたクラスを読み込む

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $subject = $_POST["subject"];
    $message = trim($_POST["message"]);
    $errors = [];

    // 必須チェック
    if (empty($name)) {
        $errors[] = "お名前を入力してください。";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "正しいメールアドレスを入力してください。";
    }
    if (empty($subject)) {
        $errors[] = "お問い合わせ件名を選択してください。";
    }
    if (empty($message)) {
        $errors[] = "お問い合わせ内容を入力してください。";
    }

    // エラーがない場合、メール送信処理
    if (empty($errors)) {
        $mail = new PHPMailer(true); // PHPMailerオブジェクトを作成
        
        try {
            // SMTP設定（例としてGmailを使用）
            $mail->isSMTP();
            $mail->Host = 'snj-kkm.sakura.ne.jp'; // SMTPサーバーさくらサーバー
            $mail->SMTPAuth = true;
            $mail->Username = 'tst-tst@snj-kkm.sakura.ne.jp'; // Gmailのアカウント
            $mail->Password = 'kkms59-0123'; // メールアカウントのパスワード
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS暗号化
            $mail->Port = 587;

            // 送信者・受信者設定
            $mail->setFrom($email, $name);
            $mail->addAddress('fantasista_no_10@i.softbank.jp'); // 宛先

            // メール内容設定
            $mail->isHTML(false); // HTMLメールの場合はtrueに
            $mail->Subject = $subject;
            $mail->Body    = "お名前: $name\nメール: $email\n件名: $subject\n\nメッセージ:\n$message";

            // メール送信
            $mail->send();
            echo 'メールが送信されました。';
        } catch (Exception $e) {
            echo "メール送信に失敗しました: {$mail->ErrorInfo}";
        }
    } else {
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
    }
}


?>