document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("contact-form");

    form.addEventListener("submit", function (event) {
        let isValid = true;
        const name = document.getElementById("name");
        const email = document.getElementById("email");
        const subject = document.getElementById("subject");
        const message = document.getElementById("message");
        const errorContainer = document.getElementById("error-messages");

        errorContainer.innerHTML = ""; // エラーメッセージをリセット

        if (name.value.trim() === "") {
            isValid = false;
            errorContainer.innerHTML += "<p>お名前を入力してください。</p>";
        }

        if (email.value.trim() === "" || !email.value.match(/^[^@]+@[^@]+\.[a-zA-Z]{2,}$/)) {
            isValid = false;
            errorContainer.innerHTML += "<p>正しいメールアドレスを入力してください。</p>";
        }

        if (subject.value === "") {
            isValid = false;
            errorContainer.innerHTML += "<p>お問い合わせ件名を選択してください。</p>";
        }

        if (message.value.trim() === "") {
            isValid = false;
            errorContainer.innerHTML += "<p>お問い合わせ内容を入力してください。</p>";
        }

        if (!isValid) {
            event.preventDefault(); // フォーム送信を停止
        }
    });
});