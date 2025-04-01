

<main>

<!--contact-->
<section class="contact wrapper">
<h2 class="sub-title"><span>お問い合わせ</span><br>CONTACT</h2>


<div class="contact-form ">
<form id="contact-form" method="post" action="php/process_contact.php">            

  <?php if (!empty($errors)): ?><!--エラーメッセージ-->
    <div id="error-messages">
        <?php foreach ($errors as $error): ?>
            <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

    <div class="form-group">
      <label for="name">お名前 <span class="required">*</span></label>
      <input type="text" id="name" name="name" required>
    </div>
    
    <div class="form-group">
      <label for="email">メールアドレス <span class="required">*</span></label>
      <input type="email" id="email" name="email" required>
    </div>
    
    <div class="form-group">
      <label for="subject">お問い合わせ件名</label>
      <select id="subject" name="subject">
      <option value="" selected disabled>下記から選択をお願いします</option>
        <option value="お仕事依頼・相談">お仕事依頼・相談</option>
        <option value="お見積もり依頼">お見積もり依頼</option>
        <option value="その他">その他</option>
      </select>
    </div>
    
    <div class="form-group">
      <label for="message">お問い合わせ内容 <span class="required">*</span></label>
      <textarea id="message" name="message" rows="5" required></textarea>
    </div>
    
    <button type="submit">送信</button>
  </form>
  </div>

</section>
</main>



<script src="js/validation.js"></script>
</body>
</html>