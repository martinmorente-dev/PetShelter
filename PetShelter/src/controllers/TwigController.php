<?php

namespace controllers;

require_once __DIR__ . '../../vendor/autoload.php';
use utils\TwigExtension;

abstract class TwigController
{
    private \Twig\Environment $twig;

    function __construct()
    {
        $loader = new \Twig\Loader\FilesystemLoader('./views');
        
        $this->twig = new \Twig\Environment($loader);

        $this->twig->addExtension(new TwigExtension());
    }
    
    // Renders the view
    public function render(string $view, array $data = []): void
    {
        echo $this->twig->render($view, $data);
    }


}