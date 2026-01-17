<?php 
require_once __DIR__.'/Database.php';
class Model{
    private $conn;

    public function __construct($conn){
        $database= new Database();
        $database->getConnexion();
    }
}