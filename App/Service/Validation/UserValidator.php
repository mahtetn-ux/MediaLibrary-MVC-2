<?php

namespace App\Service\Validation;

class UserValidator extends BaseValidator
{
    public function validateRegister(array $data): array
    {
        $this->errors = []; // Reset errors before validation
        $this->required('name', $data['name'] ?? '');
        $this->min('name', $data['name'] ?? '', 2);
        $this->max('name', $data['name'] ?? '', 50);

        $this->required('email', $data['email'] ?? '');
        $this->email('email', $data['email'] ?? '');

        $this->required('password', $data['password'] ?? '');
        $this->min('password', $data['password'] ?? '', 6);

        $this->required(
            'confirm_password',
            $data['confirm_password'] ?? ''
        );

        $this->match(
            'confirm_password',
            $data['confirm_password'] ?? '',
            $data['password'] ?? ''
        );

        return $this->errors();
    }

    public function validateLogin(array $data): array
    {
        $this->errors = []; // Reset errors before validation
        $this->required('email', $data['email'] ?? '');
        $this->email('email', $data['email'] ?? '');

        $this->required('password', $data['password'] ?? '');

        return $this->errors();
    }
}
