<?php
include('view/head.html.php');
include('Controller/AuthorController.php');
include('Controller/BookController.php');
include('Controller/CategoryController.php');
require_once 'config/config.php';

$infos_uri = explode('/', $_SERVER['REQUEST_URI']);
$controller = ucfirst($infos_uri[1]).'Controller';

$allowedControllers = ['AuthorController', 'BookController', 'CategoryController', 'HomeController'];

if (!in_array($controller, $allowedControllers, true)) {
    die('Controller not found');
}

if ($controller === 'HomeController') {
    include('./View/homePage.html.php');
    exit();
}

$action = $infos_uri[2] ?? 'list';
$controllerInstance = new $controller($pdo);

if (!empty($infos_uri[3])) {
    $controllerInstance->$action($infos_uri[3]);
} else $controllerInstance->$action();
