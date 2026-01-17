<?php

class Database {
    private const DB_HOST = 'localhost';
    private const DB_NAME = 'smart_wallet03';
    private const DB_USER = 'postgres';
    private const DB_PASS = 'khaweela';

    private PDO $conn;
    public function getConnection(): PDO {
        if (!isset($this->conn)) {
            $this->conn = new PDO("pgsql:host=".self::DB_HOST.";dbname=".self::DB_NAME,self::DB_USER, self::DB_PASS );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return $this->conn;
    }
}

