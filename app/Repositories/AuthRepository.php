<?php

require_once 'app/Helpers/database.php';

class AuthRepository
{
    private $pdo;

    public function __construct()
    {
        global $pdo;

        $this->pdo = $pdo;
    }

    public function login($email, $password)
    {
        $query = $this->pdo->prepare(

            "SELECT * FROM users

             WHERE email = :email
             AND password = :password"
        );

        $query->execute([

            'email' => $email,
            'password' => md5($password)
        ]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }
}