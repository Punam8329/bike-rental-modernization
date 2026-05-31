<?php

require_once 'app/Repositories/AuthRepository.php';

class AuthController
{
    public function loginPage()
    {
        require 'resources/views/auth/login.php';
    }

    public function login()
    {
        $repository = new AuthRepository();

        $user = $repository->login(

            $_POST['email'],
            $_POST['password']
        );

        if($user)
        {
            $_SESSION['user'] = $user;

            header("Location: ?page=dashboard");

            exit;
        }

        $_SESSION['error'] =
            "Invalid Email or Password";

        header("Location: ?page=login");

        exit;
    }

    public function logout()
    {
        session_destroy();

        header("Location: ?page=login");

        exit;
    }
}