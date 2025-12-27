<?php

namespace utils;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use utils\Session;

require_once __DIR__ . '../../vendor/autoload.php';

class TwigExtension extends AbstractExtension
{

    /*
        Returns the funcions created in this class

        @return array
    */
    public function getFunctions(): array
    {
        return [
            new TwigFunction('user', [$this, 'getUser']),
            new TwigFunction('logged', [$this, 'isLogged'])
        ];
    }


    /*
        Returns the logged user

        @return string | null
    */
    public function getUser(): ?string
    {
        return Session::getInstance()->getUserAuthenticated();
    }


    /*
        Check if the user is logged

        @return bool
    */
    public function isLogged(): bool
    {
        return Session::getInstance()->checkLogged();
    }
}
