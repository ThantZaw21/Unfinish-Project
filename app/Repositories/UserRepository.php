<?php
require_once __DIR__ . "/../Models/User.php";
require_once __DIR__ . "/../Database/Database.php";

class UserRepository
{
    private $pdo;


    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByEmail(string $email)
    {
        $sql = "SELECT * FROM users WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'email' => $email
        ]);

        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        return new User(
            $data['id'],
            $data['name'],
            $data['email'],
            $data['password']
        );
    }

    public function create(
        String $name,
        String $email,
        String $password
    ): bool{
        $sql = "INSERT INTO users (name, email, password)
        VALUES (:name, :email, :password)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'name'=> $name,
            'email'=> $email,
            'password'=> $password
        ]);


    }
}

?>