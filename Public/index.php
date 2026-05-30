<?php

use App\Service\CatalogService;
use App\Service\FormatService;
use App\Service\UserService;

use  App\Controller\CatalogController;
use App\Controller\SuggestController;
use App\Controller\DetailsController;
use App\Controller\AuthController;

use App\Controller\api\CatalogApiController;
use App\Controller\Api\DetailsApiController;
use App\Controller\Api\SuggestApiController;

use App\Exception\ValidationException;
use App\Exception\AuthenticationException;
use App\Exception\DatabaseException;
use App\Exception\NotFoundException;

use App\Helper\Auth;


define('BASE_PATH', dirname(__DIR__));

session_start();

require_once BASE_PATH . '/vendor/autoload.php';

try {

    // routes

    $catalogService = new CatalogService();
    $formatService = new FormatService();
    $userService = new UserService();

    $catalogController = new CatalogController($catalogService);
    $suggestController = new SuggestController($formatService);
    $detailsController = new DetailsController($catalogService);
    $authController = new AuthController($userService);

    $catalogApiController = new CatalogApiController($catalogService);
    $detailsApiController = new DetailsApiController($catalogService);
    $suggestApiController = new SuggestApiController();
    /*
|--------------------------------------------------------------------------
| PATH INFO
|--------------------------------------------------------------------------
*/

    $dotenv = Dotenv\Dotenv::createImmutable(BASE_PATH);
    $dotenv->load();

    $path = $_SERVER['PATH_INFO'] ?? null;

    if ($path === null) {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $basePath = rtrim(dirname($scriptName), '/');

        if ($basePath !== '' && $basePath !== '/') {
            $path = substr($requestUri, strlen($basePath));
        } else {
            $path = $requestUri;
        }
    }

    $path = '/' . trim($path, '/');



    /*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

    if ($path === '/api/catalog') {
        Auth::requireLogin();
        $catalogApiController->index();
        exit;
    }

    if (preg_match('#^/api/details(?:/(\d+))?$#', $path, $matches)) {
        if (!empty($matches[1])) {
            $_GET['id'] = $matches[1];
        }

        $detailsApiController->show();
        exit;
    }

    if ($path === '/api/suggest') {
        $suggestApiController->submit();
        exit;
    }

    /*
|--------------------------------------------------------------------------
| AUTH API ROUTES (NEW)
|--------------------------------------------------------------------------
*/

    if ($path === '/auth/login') {
        $authController->login();
        exit;
    }

    if ($path === '/auth/register') {
        $authController->register();
        exit;
    }

    if ($path === '/auth/logout') {
        $authController->logout();
        exit;
    }


    /*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

    $page = $_GET['page'] ?? 'home';

    switch ($page) {

        case 'catalog':
            Auth::requireLogin();
            $catalogController->index();
            break;
        case 'suggest':
            Auth::requireLogin();
            $suggestController->index();
            break;

        case 'details':
            Auth::requireLogin();
            $detailsController->show();
            break;

        case 'login':
            $authController->login();
            break;

        case 'register':
            $authController->register();
            break;

        case 'logout':
            $authController->logout();
            break;

        case 'home':
            $catalogController->home();
            break;

        default:
            throw new NotFoundException(
                'Page not found'
            );
    }

    // controller calls

} catch (ValidationException $e) {

    $_SESSION['errors'] = $e->getErrors();
    $_SESSION['old'] = $_POST;

    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '/'));
    exit;
} catch (AuthenticationException $e) {

    $_SESSION['errors'] = [
        'password' => $e->getMessage()
    ];
    $_SESSION['old'] = $_POST;

    header("Location: index.php?page=login");
    exit;
} catch (DatabaseException $e) {

    error_log($e);

    http_response_code(500);

    require BASE_PATH . '/view/errors/500.php';

    exit;
} catch (NotFoundException $e) {

    http_response_code(404);

    $message = $e->getMessage();

    require BASE_PATH . '/view/errors/404.php';

    exit;
} catch (\Throwable $e) {

    error_log($e);

    http_response_code(500);
    require BASE_PATH . '/view/errors/500.php';
}
