<?php

namespace App\Validators;

class BookValidator
{
    public function validate(array $input): array
    {
        $errors = [];

        $rules = [
            new RequiredValidator('title', 'タイトルは必須です'),
            new MaxLengthValidator('title', 100, '100文字以内です'),

            new RequiredValidator('author', '著者は必須です'),
            new RequiredValidator('category_id', 'カテゴリは必須です'),

            new RequiredValidator('price', '価格は必須です'),
            new NumericValidator('price', '0以上の数値を入力してください'),
        ];

        foreach ($rules as $rule) {
            $errors = array_merge($errors, $rule->validate($input));
        }

        return $errors;
    }
}
