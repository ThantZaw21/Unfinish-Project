<?php
require_once __DIR__ . "/../Repositories/UserRepository.php";
require_once __DIR__ . "/../Models/User.php";

class UserService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function register(
        string $name,
        string $email,
        string $password
    ): bool {
        $checkExisitingUser = $this->userRepository->findByEmail($email);

        if ($checkExisitingUser) {
            return false;
        }

        $hashPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        return $this->userRepository->create(
            $name,
            $email,
            $hashPassword
        );
    }

    public function login(
        string $email,
        string $password
    ): ?User {
        $checkUser = $this->userRepository->findByEmail($email);
        if (!$checkUser) {
            return null;
        }
        if (
            !password_verify(
                $password,
                $checkUser->getPassword()
            )
        ) {
            return null;
        }
        return $checkUser;
    }
}

?>