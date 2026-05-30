<?php

namespace App\Controller;

use App\Service\MailService;
use App\Service\FormatService;
use App\Controller\Traits\SuggestionMailTrait;
use App\Exception\AuthenticationException;

require_once BASE_PATH . '/vendor/autoload.php';


// require_once BASE_PATH . '/App/Service/MailService.php';
// require_once BASE_PATH . '/App/Service/FormatService.php';
// require_once BASE_PATH . '/App/Controller/Traits/SuggestionMailTrait.php';

class SuggestController extends BaseController
{
    use SuggestionMailTrait;

    private FormatService $formatService;
    private MailService $mailService;

    public function __construct(FormatService $formatService)
    {
        $this->formatService = $formatService;
        $this->mailService   = new MailService();
    }

    public function index()
    {
        $pageTitle   = "Suggest a media item";
        $section     = "suggest";
        $hideSearch  = true;

        $name = $email = $category = $title = $format = $genre = $year = $details = null;
        $error_message = null;

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $result = $this->handleForm();
            extract($result);
        }

        $categories = $this->formatService->category_drop_down();
        $formats    = $this->formatService->format_array();
        $genres     = $this->formatService->genres_array();

        require BASE_PATH . '/view/suggest.php';
    }

    private function handleForm(): array
    {
        $data = [
            'name' => trim(filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS)),
            'email' => trim(filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL)),
            'category' => trim(filter_input(INPUT_POST, "category", FILTER_SANITIZE_SPECIAL_CHARS)),
            'title' => trim(filter_input(INPUT_POST, "title", FILTER_SANITIZE_SPECIAL_CHARS)),
            'format' => trim(filter_input(INPUT_POST, "format", FILTER_SANITIZE_SPECIAL_CHARS)),
            'genre' => trim(filter_input(INPUT_POST, "genre", FILTER_SANITIZE_SPECIAL_CHARS)),
            'year' => trim(filter_input(INPUT_POST, "year", FILTER_SANITIZE_NUMBER_INT)),
            'details' => trim(filter_input(INPUT_POST, "details", FILTER_SANITIZE_SPECIAL_CHARS)),
            'address' => trim($_POST['address'] ?? ''),
            'error_message' => null
        ];

        if (!$this->validateRequired($data, ['name', 'email', 'category', 'title'])) {
            $data['error_message'] = "Please fill required fields";
            return $data;
        }

        if (!$this->checkHoneypot($data)) {
            $data['error_message'] = "Bad form input";
            return $data;
        }

        if (!$this->validateEmail($data['email'])) {
            $data['error_message'] = "Invalid email address";
            return $data;
        }

        $subject = "Library Suggestion from: " . $data['name'];
        $body    = $this->buildEmailBody($data);

        try {
            $this->mailService->sendEmail($data['name'], $data['email'], $_ENV['MAIL_FROM_EMAIL'], $subject, $body);
            $this->redirect("index.php?page=suggest&status=thanks");
        } catch (AuthenticationException $e) {
            $data['error_message'] = $e->getMessage();
        }

        return $data;
    }
}
