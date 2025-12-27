<?php

namespace utils;

final class Session
{

    private static ?Session $instance = null;

    private function __clone(){}

    private function __construct()
    {
        session_start();
    }

    /*
        Creates only one instance of the class

        @return Session
    */
    public static function getInstance(): Session
    {
        if(self::$instance == null)
            self::$instance = new Session();
        return self::$instance;
    }

    /*
        Creates the session

        @param string $user
        @param int $time
    */
    public function createSession(string $user): void
    {
        $_SESSION['user'] = $user;
    }


    /*
        Check if there is anyone logged

        @return bool
    */
    public function checkLogged(): bool
    {
        return isset($_SESSION['user']) ? true : false;
    }


    /*
        Close the session
    */
    
    public function closeSession(): void
    {
        $_SESSION['user'] = [];
        session_destroy();
    }


    /*
        Returns the authenticated user

        @return string
    */
    public function getUserAuthenticated(): string
    {
        return $_SESSION['user'];
    }

}