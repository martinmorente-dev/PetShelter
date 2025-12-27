<?php

require_once './autoload.php';

$controllerGiven = $_GET['controller'] ?? 'AuthController';
$method = $_GET['method'] ?? 'index';

$realControllerName = "controllers\\$controllerGiven";
$controller = new $realControllerName;
$controller->$method();
