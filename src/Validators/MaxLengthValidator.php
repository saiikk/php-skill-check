<?php

namespace App\Validators;

class MaxLengthValidator implements Validator
{
    private string $field;
    private int $max;
    private string $message;

    public function __construct(string $field, int $max, string $message)
    {
        $this->field = $field;
        $this->max = $max;
        $this->message = $message;
    }

    public function validate(array $input): array
    {
        $value = $input[$this->field] ?? '';

        if (mb_strlen($value) > $this->max) {
            return [$this->field => $this->message];
        }

        return [];
    }
}
