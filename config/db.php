<?php
    try{
        $host = $_ENV['DB_HOST'] ?? 'localhost';
        $db = $_ENV['DB_NAME'] ?? 'inventariorubik';
        $user = $_ENV['DB_USER'] ?? 'root';
        $password = $_ENV['DB_PASSWORD'] ?? '';
        $charset = "utf8mb4";
    
        $dns = "mysql:host=$host;dbname=$db;charset=$charset";
    
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];
    
        $pdo = new PDO($dns, $user, $password, $options);
    
        return $pdo;
        
    }catch (\PDOException $e){
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
?>