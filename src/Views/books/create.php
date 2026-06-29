<?php

/**
 * ★基礎課題: 新規登録フォームのビュー
 *
 * ここに登録フォームを実装してください。要件は README.md の「基礎課題」を参照。
 * 用意されている変数（BookController::create() から渡す想定）:
 *   $categories : カテゴリ一覧（Category::all() の結果）
 *   $errors     : バリデーションエラーの配列（再表示用、任意）
 *   $old        : 直前の入力値の配列（入力値保持用、任意）
 *
 * ヒント:
 *   - <form method="post" action="/?page=store"> で送信する
 *   - <input name="title">, <textarea>, <select name="category_id"> など
 *   - 値の出力は必ず e(...) でエスケープする（XSS 対策）
 *   - エラーがあれば <p class="error"> で表示する
 */
$title = '新規登録';
?>

<p><a class="btn" href="/">← 一覧へ戻る</a></p>

<form method="post" action="/?page=store">

    <label>タイトル：</label>
    <input type="text" name="title" value="<?= e($old['title'] ?? '') ?>">
    <?php if (!empty($errors['title'])): ?>
        <p class="error"><?= e($errors['title']) ?></p>
    <?php endif; ?>

    <br>

    <label>著者：</label>
    <input type="text" name="author" value="<?= e($old['author'] ?? '') ?>">
    <?php if (!empty($errors['author'])): ?>
        <p class="error"><?= e($errors['author']) ?></p>
    <?php endif; ?>

    <br>

    <label>カテゴリ：</label>
    <select name="category_id">
        <option value="">選択してください</option>

        <?php foreach ($categories as $category): ?>
            <option value="<?= e($category['id']) ?>"
                <?= ($old['category_id'] ?? '') == $category['id'] ? 'selected' : '' ?>>
                <?= e($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php if (!empty($errors['category_id'])): ?>
        <p class="error"><?= e($errors['category_id']) ?></p>
    <?php endif; ?>

    <br>

    <label>価格：</label>
    <input type="number" name="price" min="0" value="<?= e($old['price'] ?? '') ?>">
    <?php if (!empty($errors['price'])): ?>
        <p class="error"><?= e($errors['price']) ?></p>
    <?php endif; ?>

    <br>

    <button type="submit">登録</button>
</form>