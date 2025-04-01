
<!--footer-->
<footer class="footer">
<div class="footer-bg">
<div class="footer-flex">
<div class="footer-logo"><a href="index.html"><img src="img/logo.svg" alt="snj-kkm portfolio"></a></div>
<ul class="footer-list"> 
    <li><a href="#home">Home</a></li>
    <li><a href="#work">Work</a></li>
    <li><a href="#news">Skill</a></li>
    <li><a href="#news">Lab.</a></li>      
    <li><a href="#about">About</a></li>
    <li><a href="#contact">Contact</a></li>
    <!--<li><a href="#"><img src=img/icon-instagram.png alt="instagram"></a></li>-->
    </ul>
</div>

</div>

<p class="footer-copy">&copy; Snj-kkm PORTFOLIO</p>
</footer><!--/footer-->

<!--back_to_top-->
<script>
// ボタンの要素を取得
const backToTopButton = document.getElementById('back_to_top');

// スクロール位置に応じてボタンを表示・非表示
window.onscroll = function() {
    if (document.documentElement.scrollTop > 100 || document.body.scrollTop > 100) {
            backToTopButton.classList.add("show"); // ボタン表示
        } else {
            backToTopButton.classList.remove("show"); // ボタン非表示
        }
};

// ボタンクリックでページトップにスクロール
backToTopButton.onclick = function() {
    window.scrollTo({
        top: 0,
        behavior: "smooth"  // スムーズにスクロール
    });

};
</script>

