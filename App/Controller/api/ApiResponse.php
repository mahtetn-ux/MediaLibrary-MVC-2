<?php

namespace App\Controller\Api;

class ApiResponse
{
    public static function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');

        echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    public static function success(array $data, string $message = 'OK'): void
    {
        self::json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], 200);
    }

    public static function error(string $message, int $statusCode = 400, array $details = []): void
    {
        $payload = array_merge([
            'success' => false,
            'message' => $message
        ], $details);

        self::json($payload, $statusCode);
    }

    public static function notFound(string $message = 'Resource not found'): void
    {
        self::error($message, 404);
    }

    public static function badRequest(string $message = 'Bad request'): void
    {
        self::error($message, 400);
    }
}
