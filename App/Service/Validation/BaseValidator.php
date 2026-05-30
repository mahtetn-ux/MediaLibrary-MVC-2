<?php

namespace App\Service\Validation;

class BaseValidator
{
    protected array $errors = [];

    protected function required(string $field, $value): void
    {
        if (empty(trim($value))) {
            $this->errors[$field] = "$field is required";
        }
    }

    protected function min(string $field, $value, int $min): void
    {
        if (strlen($value) < $min) {
            $this->errors[$field] =
                "$field must be at least $min characters";
        }
    } 

    protected function max(string $field, $value, int $max): void
    {
        if (strlen($value) > $max) {
            $this->errors[$field] =
                "$field must not exceed $max characters";
        }
    }

    protected function email(string $field, $value): void
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "Invalid email format";
        }
    }

    protected function match(
        string $field,
        $value,
        $matchValue
    ): void {
        if ($value !== $matchValue) {
            $this->errors[$field] =
                "$field does not match";
        }
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
