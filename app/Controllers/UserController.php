<?php
require_once __DIR__ . "/../Services/UserService.php";

class UserController
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function showLogin()
    {
        require_once __DIR__ . "/../Views/auth/login.php";
    }

    public function showRegister()
    {
        require_once __DIR__ . "/../Views/auth/register.php";
    }

    public function register(): void
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $success = $this->userService->register(
            $name,
            $email,
            $password
        );

        if (!$success) {
            $emailExist = "Email already exist";
            require_once __DIR__ . "/../Views/auth/register.php";
            return;
        } else {
            header("Location: ?page=login");
            exit;
        }

    }

    public function login(): void
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $success = $this->userService->login($email, $password);

        if ($success) {

        $_SESSION['user_name'] = $success->getName();
            header("Location: ?page=home");
            exit;
        } else {
            $error = "Invalid Email or Password!";
            require_once __DIR__ . "/../Views/auth/login.php";
        }
    }
}



?>