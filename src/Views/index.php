<?php
require_once "../vendor/autoload.php";
require_once "../config/database.php";

use Models\entity\Router;

$url = $_GET['route'] ?? '';

$router = new Router();

$router->add('', ['AuthController', 'login']);
$router->add('login', ['AuthController', 'login']);
$router->add('register', ['AuthController', 'register']);
$router->add('authenticate', ['AuthController', 'authenticate']);
$router->add('store', ['AuthController', 'store']);
$router->add('logout', ['AuthController', 'logout']);

$router->add('candidate/dashboard', ['CandidateController', 'dashboard']);
$router->add('admin/dashboard', ['AdminController', 'dashboard']);
$router->add('company/dashboard', ['CompanyController', 'dashboard']);

$router->dispatch($url);