<?php

namespace App\Validators;

class NumericValidator implements Validator
{
    private string $field;
    private string $message;

    public function __construct(string $field, string $message)
    {
        $this->field = $field;
        $this->message = $message;
    }

    public function validate(array $input): array
    {
        $value = $input[$this->field] ?? '';

        if (!is_numeric($value) || $value < 0) {
            return [$this->field => $this->message];
        }

        return [];
    }
}
