<?php
$title = '新規登録';
?>

<h2>新規登録</h2>

<?php if (!empty($_GET['error'])): ?>
    <p style="color:red;">入力してください</p>
<?php endif; ?>

<form method="post" action="/?page=register_post">
    <label>名前</label>
    <input type="text" name="name">

    <br>

    <label>メール</label>
    <input type="email" name="email">

    <br>

    <label>パスワード</label>
    <input type="password" name="password">

    <br>

    <button type="submit">登録</button>
</form>

<p><a href="/?page=login">ログインへ</a></p>