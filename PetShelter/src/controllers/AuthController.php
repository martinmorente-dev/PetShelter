<?php

namespace controllers;

use controllers\TwigController;
use Exception;
use utils\Session;
use models\User;
use utils\Request;

class AuthController extends TwigController
{

    /*
        Handles the petition of Auth
    */
    public function index(): void
    {
        if(Session::getInstance()->checkLogged())
            $this->render('dashboard.twig');
        else if(Request::isMethod("get"))
            $this->render('login.twig');
        else
        {
            $nickname = Request::get('nickname');
            $password = Request::get('password');
            self::login($nickname, $password);
        }
    }


    /*
        Check if the user exist

        @param string $nickname
        @param string $password
    */
    public function login(string $nickname, string $password): void
    {
        try
        {
            if(User::checkUserByNicknameAndPassword($nickname, $password))
                $this->render('dashboard.twig');    
        }
        catch (Exception $err)
        {
            $this->render('login.twig', ["error" => $err->getMessage()]);
        }
    }


    /*
        Closes the actual session
    */
    public function closeSession(): void
    {
        Session::getInstance()->closeSession();
        Request::redirectTo('auth');
    }
}