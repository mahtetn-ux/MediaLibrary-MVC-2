<?php

namespace App\Controller\Traits;

use PHPMailer\PHPMailer\PHPMailer;

trait SuggestionMailTrait
{
    protected function validateRequired(array $data, array $requiredFields): bool
    {
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                return false;
            }
        }
        return true;
    }

    protected function validateEmail(string $email): bool
    {
        return PHPMailer::validateAddress($email);
    }

    protected function checkHoneypot(array $data): bool
    {
        return empty($data['address']);
    }

    protected function buildEmailBody(array $data): string
    {
        return
            "Name: {$data['name']}\n" .
            "Email: {$data['email']}\n\n" .
            "Category: {$data['category']}\n" .
            "Title: {$data['title']}\n" .
            "Format: {$data['format']}\n" .
            "Genre: {$data['genre']}\n" .
            "Year: {$data['year']}\n" .
            "Details:\n{$data['details']}\n";
    }
}
