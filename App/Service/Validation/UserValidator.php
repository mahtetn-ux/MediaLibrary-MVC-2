<?php

namespace App\Service\Validation;

use App\Exception\AuthenticationException;
use App\Exception\ValidationException;
use PHPMailer\Test\PHPMailer\ValidateAddressCustomValidatorTest;

class UserValidator extends BaseValidator
{
    public function validateRegister(array $data): void
    {
        $this->errors = []; // Reset errors before validation
        $this->required('name', $data['name'] ?? '');
        $this->min('name', $data['name'] ?? '', 3);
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

        $errors = $this->errors();
        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    public function validateLogin(array $data): void
    {
        $this->errors = []; // Reset errors before validation
        $this->required('email', $data['email'] ?? '');
        $this->email('email', $data['email'] ?? '');

        $this->required('password', $data['password'] ?? '');

        $errors = $this->errors();
        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }
}
