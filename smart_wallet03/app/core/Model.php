<?php
require_once __DIR__.'/Database.php';
class Model{
    protected PDO $conn;

    public function __construct(){
        $database = new Database();
        $this->conn = $database->getConnection();
    }
}
