<?php
/**
 * ★応用課題: 編集フォームのビュー
 *
 * 既存の値をフォームに初期表示し、/?page=update へ送信して更新します。
 * 用意されている変数（BookController::edit() から渡す想定）:
 *   $book       : 編集対象の書籍（Book::find($id) の結果）
 *   $categories : カテゴリ一覧
 *   $errors     : バリデーションエラー（任意）
 *
 * ヒント:
 *   - <form method="post" action="/?page=update"> に <input type="hidden" name="id" value="...">
 *   - 既存値を value= に入れて初期表示（必ず e(...) でエスケープ）
 */
$title = '編集';
?>

<h2>書籍の編集</h2>

<p><a class="btn" href="/">← 一覧へ戻る</a></p>

<form method="post" action="/?page=update">

    <input type="hidden" name="id" value="<?= e($book['id']) ?>">

    <label>タイトル：</label>
    <input type="text" name="title"
           value="<?= e($book['title'] ?? '') ?>">

    <?php if (!empty($errors['title'])): ?>
        <p class="error"><?= e($errors['title']) ?></p>
    <?php endif; ?>

    <br>

    <label>著者：</label>
    <input type="text" name="author"
           value="<?= e($book['author'] ?? '') ?>">

    <?php if (!empty($errors['author'])): ?>
        <p class="error"><?= e($errors['author']) ?></p>
    <?php endif; ?>

    <br>

    <label>カテゴリ：</label>
    <select name="category_id">
        <option value="">選択してください</option>

        <?php foreach ($categories as $category): ?>
            <option value="<?= e($category['id']) ?>"
                <?= ($book['category_id'] ?? '') == $category['id'] ? 'selected' : '' ?>>
                <?= e($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php if (!empty($errors['category_id'])): ?>
        <p class="error"><?= e($errors['category_id']) ?></p>
    <?php endif; ?>

    <br>

    <!-- 価格 -->
    <label>価格：</label>
    <input type="number" name="price" min="0"
           value="<?= e($book['price'] ?? '') ?>">

    <?php if (!empty($errors['price'])): ?>
        <p class="error"><?= e($errors['price']) ?></p>
    <?php endif; ?>

    <br><br>

    <button type="submit">更新する</button>

</form>