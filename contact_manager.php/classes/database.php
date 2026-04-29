<?php
class Database{
    private $pdo;
    private $host;
    private $dbase;
    private $user;
    private $password;


    public function __construct(){
        $this->host = 'localhost';
        $this->dbbase = 'contact_db';
        $this->user = 'root';
        $this->password = '';
        try {
            $this->pdo = new PDO("mysql:host={$this->host};dbname={$this->dbbase};charset=utf8", $this->user, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $error){
            die("Database connection failed: {$error->getMessage()}");
        }
    }
    public function getconnection() {
        return $this->pdo;
    }

}
?>