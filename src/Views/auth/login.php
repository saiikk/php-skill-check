<?php
$title = 'ログイン';
?>

<h2>ログイン</h2>

<?php if (!empty($_GET['error'])): ?>
    <p style="color:red;">ログイン失敗</p>
<?php endif; ?>

<?php if (!empty($_GET['created'])): ?>
    <p style="color:green;">登録完了しました</p>
<?php endif; ?>

<form method="post" action="/?page=login_post">
    <label>Email</label>
    <input type="email" name="email">

    <br>

    <label>Password</label>
    <input type="password" name="password">

    <br>

    <button type="submit">ログイン</button>
</form>

<p><a href="/?page=register">新規登録</a></p>