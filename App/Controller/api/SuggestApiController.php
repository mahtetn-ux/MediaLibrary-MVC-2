<?php

namespace App\Controller\Api;

use App\Service\MailService;
use App\Controller\Traits\SuggestionMailTrait;

// require_once BASE_PATH . '/vendor/autoload.php';
// require_once BASE_PATH . '/App/Controller/api/ApiResponse.php';
// require_once BASE_PATH . '/App/Service/MailService.php';
// require_once BASE_PATH . '/App/Controller/Traits/SuggestionMailTrait.php';

use PHPMailer\PHPMailer\PHPMailer;

class SuggestApiController
{
    use SuggestionMailTrait;

    private MailService $mailService;

    public function __construct()
    {
        $this->mailService = new MailService();
    }

    public function submit(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            ApiResponse::badRequest('Only POST requests are allowed.');
            return;
        }

        $payload = $this->getJsonBody();

        $data = [
            'name' => trim($payload['name'] ?? ''),
            'email' => trim($payload['email'] ?? ''),
            'category' => trim($payload['category'] ?? ''),
            'title' => trim($payload['title'] ?? ''),
            'format' => trim($payload['format'] ?? ''),
            'genre' => trim($payload['genre'] ?? ''),
            'year' => trim($payload['year'] ?? ''),
            'details' => trim($payload['details'] ?? ''),
            'address' => trim($payload['address'] ?? ''),
        ];

        if (!$this->validateRequired($data, ['name', 'email', 'category', 'title'])) {
            ApiResponse::badRequest('Please fill in required fields.');
            return;
        }

        if (!$this->validateEmail($data['email'])) {
            ApiResponse::badRequest('Invalid email address.');
            return;
        }

        if (!$this->checkHoneypot($data)) {
            ApiResponse::badRequest('Bad form input.');
            return;
        }

        $subject = "Library Suggestion from: " . $data['name'];
        $body    = $this->buildEmailBody($data);

        try {
            $this->mailService->sendEmail($data['name'], $data['email'], $_ENV['MAIL_FROM_EMAIL'], $subject, $body);
            ApiResponse::success(['submitted' => true], 'Suggestion sent successfully.');
        } catch (Exception $e) {
            ApiResponse::error($e->getMessage(), 500);
        }
    }

    private function getJsonBody(): array
    {
        $body = file_get_contents('php://input');
        $json = json_decode($body, true);
        return is_array($json) ? $json : [];
    }
}
