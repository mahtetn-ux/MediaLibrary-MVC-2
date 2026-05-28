<?php

namespace App\Response;

class ServiceResponse
{
    public function __construct(
        public bool $success,
        public mixed $data = null,
        public array $errors = [],
        public string $message = ''
    ) {}

    public static function success($data = null, string $message = ''): self
    {
        return new self(true, $data, [], $message);
    }

    public static function fail(array $errors = [], string $message = ''): self
    {
        return new self(false, null, $errors, $message);
    }
}
