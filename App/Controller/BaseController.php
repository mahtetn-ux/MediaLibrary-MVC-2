<?php

namespace App\Controller;

abstract class BaseController
{
    /*
    |--------------------------------------------------------------------------
    | Redirect
    |--------------------------------------------------------------------------
    */
    protected function redirect(string $url): never
    {
        header("Location: {$url}");
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | Redirect With Errors
    |--------------------------------------------------------------------------
    */
    protected function redirectWithErrors(
        string $url,
        array $errors = [],
        array $old = []
    ): never {

        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $old;

        $this->redirect($url);
    }

    /*
    |--------------------------------------------------------------------------
    | Redirect With Success
    |--------------------------------------------------------------------------
    */
    protected function redirectWithSuccess(
        string $url,
        string $message
    ): never {

        $_SESSION['success'] = $message;

        $this->redirect($url);
    }

    /*
    |--------------------------------------------------------------------------
    | Login User
    |--------------------------------------------------------------------------
    */
    protected function loginUser(object $user): void
    {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_name'] = $user->name;
    }

    protected function view(
        string $path,
        array $data = []
    ): void {

        extract($data);

        require BASE_PATH . "/view/{$path}.php";
    }
}
