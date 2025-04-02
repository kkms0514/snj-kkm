<?php include 'header.php'; ?>
<?php
session_start(); // セッションを開始
?>

<!--Back to top-->
<button id="back_to_top" class="back_to_top"><img src="img/btt_btn.png"></button>
<!--/Back to top-->

<main class="main">
<div class="main-inner">

<!--contact-->
<section class="sec wrapper">
<h2 class="sec-title"><span>お問い合わせ</span><br>CONTACT</h2>

<p>お仕事の依頼・相談などはこちらからお願いいたします</P>

<div class="contact-form ">
<form id="contact-form" method="post" action="confirm.php">            

  <?php if (!empty($errors)): ?><!--エラーメッセージ-->
    <div id="error-messages">
        <?php foreach ($errors as $error): ?>
            <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

    <div class="form-group">
      <label for="name">お名前 <span class="required">*</span></label>
      <input type="text" id="name" name="name" value="<?php echo isset($_SESSION['name']) ? $_SESSION['name'] : ''; ?>" required>
    </div>
    
    <div class="form-group">
      <label for="email">メールアドレス <span class="required">*</span></label>
      <input type="email" id="email" name="email" value="<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>" required>
    </div>
    
    <div class="form-group">
      <label for="subject">お問い合わせ件名</label>
      <select id="subject" name="subject">
      <option value="" selected disabled>下記から選択をお願いします</option>
        <option value="お仕事依頼・相談"<?php echo (isset($_SESSION['subject']) && $_SESSION['subject'] == 'お仕事依頼・相談') ? 'selected' : ''; ?>>お仕事依頼・相談</option>
        <option value="お見積もり依頼"<?php echo (isset($_SESSION['subject']) && $_SESSION['subject'] == 'お見積もり依頼') ? 'selected' : ''; ?>>お見積もり依頼</option>
        <option value="その他"<?php echo (isset($_SESSION['subject']) && $_SESSION['subject'] == 'その他') ? 'selected' : ''; ?>>その他</option>
      </select>
    </div>
    
    <div class="form-group">
      <label for="message">お問い合わせ内容 <span class="required">*</span></label>
      <textarea id="message" name="message" rows="5" required><?php echo isset($_SESSION['message']) ? htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
    </div>
    
    <button type="submit">送信</button>
  </form>
  </div>

</section>
</div><!--main-inner-->
</main>

<?php include 'footer.php'; ?>

<script src="js/validation.js"></script>
</body>
</html>