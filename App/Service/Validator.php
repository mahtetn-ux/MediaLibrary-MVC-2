<?php

namespace App\Service;

class Validator
{
    private array $errors = [];

    public function validate(array $data, array $rules): bool
    {
        $this->errors = []; // 🔥 reset every time

        foreach ($rules as $field => $ruleSet) {

            $value = $data[$field] ?? null;

            // REQUIRED
            if (($ruleSet['required'] ?? false) && ($value === null || $value === '')) {
                $this->errors[$field] = "$field is required";
                continue;
            }

            // skip other checks if empty
            if ($value === null || $value === '') {
                continue;
            }

            // EMAIL
            if (!empty($ruleSet['email']) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $this->errors[$field] = "$field must be valid email";
            }

            // MIN LENGTH
            if (!empty($ruleSet['min']) && strlen($value) < $ruleSet['min']) {
                $this->errors[$field] = "$field must be at least {$ruleSet['min']} characters";
            }

            // MAX LENGTH
            if (!empty($ruleSet['max']) && strlen($value) > $ruleSet['max']) {
                $this->errors[$field] = "$field must not exceed {$ruleSet['max']} characters";
            }
        }

        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
