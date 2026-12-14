<?php
         $pdo=new PDO("mysql:host=localhost", "root", "");
         $pdo->setAttribute(PDO :: ATTR_ERRMODE, PDO :: ERRMODE_EXCEPTION);
         $pdo->exec("CREATE DATABASE IF NOT EXISTS university");
          $pdo->exec(" USE university");
$pdo->exec("DROP TABLE IF EXISTS user");
             $pdo->exec("CREATE TABLE user(
           id INT AUTO_INCREMENT PRIMARY KEY,
           name VARCHAR (100)NOT NULL,
           email  VARCHAR (100)NOT NULL,
            age INT NOT NULL
)");
echo "database and table is ready.";
    
          