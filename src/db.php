<?php
try{
    $dsn = "mysql:host=mysql;dbname=skillhub_db;port=3306;charset=utf8mb4";
    $user = "root";
    $password = "root";

    $pdo = new PDO($dsn ,$user ,$password);
}catch(PDOException $e){
    echo "connection failed" . $e->getMessage();
};
?>