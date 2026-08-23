<?php 
class Database{
    public $host = "localhost";
    public $dbname = "MiniPj";
    public $username = "root";
    public $password = "";


    public function connect(){
        try{
            $pdo = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname",
                $this->username,
                $this->password
            );

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );
            return $pdo;
        }catch(PDOException $e){
            die("Database error" .$e->getMessage());
        }
    }
}



?>