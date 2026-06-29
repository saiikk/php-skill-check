<?php

namespace App\Validators;

class RequiredValidator implements Validator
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
        if (empty(trim($input[$this->field] ?? ''))) {
            return [$this->field => $this->message];
        }

        return [];
    }
}
