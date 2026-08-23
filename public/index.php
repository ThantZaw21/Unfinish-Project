<?php

session_start();
require_once __DIR__ . "/../app/Database/Database.php";
require_once __DIR__ . "/../app/Models/User.php";
require_once __DIR__ . "/../app/Controllers/UserController.php";
require_once __DIR__ . "/../app/Services/UserService.php";
require_once __DIR__ . "/../app/Repositories/UserRepository.php";

require_once __DIR__ . "/../app/Models/Movies.php";
require_once __DIR__ . "/../app/Controllers/MovieController.php";
require_once __DIR__ . "/../app/Services/MovieService.php";
require_once __DIR__ . "/../app/Repositories/MovieRepository.php";



$database = new Database();

$pdo = $database->connect();

$userRepository = new UserRepository($pdo);

$userService = new UserService($userRepository);

$userController = new UserController($userService);

$movieRepository = new MovieRepository($pdo);

$movieService = new MovieService($movieRepository);

$movieController = new MovieController($movieService);

$page = $_GET['page'] ?? 'login';


switch ($page) {
    case 'home':
        $movieController->showMovies();
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userController->register();
        } else {
            $userController->showRegister();
        }
        break;

    case 'login':
    default:
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userController->login();
        } else {
            $userController->showLogin();
        }

    case 'movie-create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $movieController->create();
        } else {
            $movieController->showCreate();
        }
        break;
}

?>