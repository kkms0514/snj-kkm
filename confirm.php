<?php include 'header.php'; ?>

<?php
session_start();

// POSTデータを受け取り、セッションに保存
$_SESSION['name'] = $_POST['name'];
$_SESSION['email'] = $_POST['email'];
$_SESSION['subject'] = $_POST['subject'];
$_SESSION['message'] = $_POST['message'];
?>
<!--confirm-->
<section class="contact wrapper">
<h2 class="sub-title"><span>お問い合わせ</span><br>CONTACT</h2>


<p>下記内容で送信いたします</P>
<div class="contact-form ">

<div class="form-group">
<p>名前<span class="required">*</span>: <?php echo htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8'); ?></p>
</div>

<div class="form-group">
<p>メールアドレス<span class="required">*</span>: <?php echo htmlspecialchars($_SESSION['email'], ENT_QUOTES, 'UTF-8'); ?></p>
</div>

<div class="form-group">
<p>お問い合わせ件名: <?php echo htmlspecialchars($_SESSION['subject'], ENT_QUOTES, 'UTF-8'); ?></p>
</div>

<div class="form-group">
<p>メッセージ<span class="required">*</span>: <?php echo nl2br(htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8')); ?></p>
</div>

</div>

<form action="thanks.php" method="post">
<div class="g-recaptcha" data-callback="clearcall" data-sitekey="6Lc0M_oqAAAAAIodizDnE0Ue7ZTuMnfKI2UxmrWS"></div>
<input type="submit" value="送信">
</form>

<form action="contact.php" method="post">
<input type="submit" value="修正">
</form>

</section>

<?php include 'footer.php'; ?>