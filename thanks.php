<?php include 'header.php'; ?>

<?php
session_start();
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

$recaptcha = htmlspecialchars($_POST["g-recaptcha-response"],ENT_QUOTES,'UTF-8');

if(isset($recaptcha)){
	$captcha = $recaptcha;
}else{
	$captcha = "";
	echo "captchaエラー";
	exit;
}
$secretKey = "6Lc0M_oqAAAAAFp5WuXFgChzJVUykjcijZrjCcoE";

$resp = @file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captcha}");
$resp_result = json_decode($resp,true);

if(intval($resp_result["success"]) !== 1) {
	//認証失敗時の処理をここに書く
}else{
    try {
       // 送信設定
       $mail->isSMTP();
       $mail->Host = 'snj-kkm.sakura.ne.jp';
       $mail->SMTPAuth = true;
       $mail->Username = 'tst-tst@snj-kkm.sakura.ne.jp';
       $mail->Password = 'kkms59-0123';
       $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
       $mail->Port = 587;
   
       $mail->CharSet = 'UTF-8'; // 文字エンコーディングをUTF-8に設定
       $mail->Encoding = 'base64'; // エンコーディング方式をbase64に設定
     
       // 送信元と送信先
       $mail->setFrom('tst-tst@snj-kkm.sakura.ne.jp', 'Snj-Kkm');
       $mail->addAddress($_SESSION['email'], $_SESSION['name']);
     
       // 件名と本文
       $mail->Subject = 'お問い合わせありがとうございます';
       $mail->Body = "以下の内容でお問い合わせを受け付けました。\n\n"
       . "名前: " . $_SESSION['name'] . "\n"
       . "メールアドレス: " . $_SESSION['email'] . "\n"
       . "メッセージ:\n" . $_SESSION['message'];
     
       // メール送信
       $mail->send();
   
       // 送信設定管理者送信用
       $mail->isSMTP();
       $mail->Host = 'snj-kkm.sakura.ne.jp';
       $mail->SMTPAuth = true;
       $mail->Username = 'tst-tst@snj-kkm.sakura.ne.jp';
       $mail->Password = 'kkms59-0123';
       $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
       $mail->Port = 587;
   
       $mail->CharSet = 'UTF-8'; // 文字エンコーディングをUTF-8に設定
       $mail->Encoding = 'base64'; // エンコーディング方式をbase64に設定
     
       // 送信元と送信先
       $mail->setFrom('tst-tst@snj-kkm.sakura.ne.jp', 'Snj-Kkm');
       $mail->addAddress('fantasista_no_10@i.softbank.jp', 'portfoli');
     
       // 件名と本文
       $mail->Subject = '【お問い合わせ通知】新しいお問い合わせがありました';
       $mail->Body = "以下の内容でお問い合わせを受け付けました。\n\n"
       . "名前: " . $_SESSION['name'] . "\n"
       . "メールアドレス: " . $_SESSION['email'] . "\n"
       . "メッセージ:\n" . $_SESSION['message'];
     
       // メール送信
       $mail->send();
     } catch (Exception $e) {
       echo "メッセージの送信に失敗しました: {$mail->ErrorInfo}";
      exit;
     }
     
     // セッションをクリア
     session_destroy();
}


?>

<main>
<P>お問い合わせありがとうございます。</P>
</main>
<?php include 'footer.php'; ?>


<script src="js/validation.js"></script>
</body>
</html>