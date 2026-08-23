<?php 
require_once __DIR__. "/../Database/Database.php";

class User{
    private int $id;
    private String $name;
    private String $email;
    private String $password;

    public function __construct(
        int $id,
        string $name,
        string $email,
        string $password
    ){
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    public function getId():int{
        return $this->id;
    }
    
    public function getName():String{
        return $this->name;
    }

    public function getEmail():String{
        return $this->email;
    }
    public function getPassword():String{
        return $this->password;
    }
}

?>