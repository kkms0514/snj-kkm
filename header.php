<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="img/favicon.ico">
<title>Snj-Kkm portfolio</title>
<meta name="robots" content="noindex, nofollow">
<meta name="description" content="デザインとコーディングの両方に取り組むWebクリエイターのポートフォリオ。web以外の制作にも取り組んでいます。時々寄り道も!お仕事のご依頼、お気軽にどうぞ!& more.コーヒーとブラックチョコが相棒">
<link rel="stylesheet" href="https://unpkg.com/ress/dist/ress.min.css"><!--リセット用CSS-->
<!-- jQuery 3.6.0のCDN -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- jQuery UIの読み込み (jQueryが先) -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<!-- recaptchaApi-->
<script src='https://www.google.com/recaptcha/api.js'></script>


<link rel="stylesheet" href="css/style.css">

<?php if ($_SERVER['REQUEST_URI'] === '/snj-kkm/' || $_SERVER['REQUEST_URI'] === '/snj-kkm/index.php'): ?><!--indexの分岐-->
    <link rel="stylesheet" href="css/top.css?">
<?php elseif ($_SERVER['REQUEST_URI'] === '/snj-kkm/contact.php'): ?><!--contactの分岐-->
    <link rel="stylesheet" href="css/contact.css">
<?php elseif ($_SERVER['REQUEST_URI'] === '/snj-kkm/confirm.php'): ?><!--confirmの分岐-->
        <link rel="stylesheet" href="css/confirm.css">
<?php endif; ?>

<script>
$(function(){
  $('.sp-menu-btn').on('click', function() {
    $(this).toggleClass('active');
    return false;
  });
});
function navFunc() {
                document.querySelector('html').classList.toggle('open');
            }



</script>
</head>

<body>

<!--header-->
<header class="header">
<div class="header-wrap">
<h1 class="header-title"><a href="index.php"> <img src=img/logo.svg alt="snj-kkm portfolio"></a></h1>

<!--nav-->
<nav class="g-nav">
<ul class="nav-list"> 
<li><a href="/snj-kkm/index.php">Home</a></li>
<li><a href="#work">Work</a></li>
<li><a href="#skill">Skill</a></li>
<li><a href="#news">Lab.</a></li>      
<li><a href="#about">About</a></li>
<li><a href="/snj-kkm/contact.php">Contact</a></li>
</ul>
</nav><!--/nav--> 

<!--sp-menu-->
<div class="sp-menu">
<button type="button" id="sp-menu-btn" class="sp-menu-btn" onclick="navFunc()">
     
<!--<span class="btn-trigger" id="btn03">-->
    <span></span>
    <span></span>
    <span></span>
<!--</span>-->
</button>

</div><!--/sp-menu-->


</div><!--header-wrap-->




</header><!--header-->