<?php
$host='localhost';$db='farmstore';$user='root';$pass='';$charset='utf8mb4';
try{$pdo=new PDO("mysql:host=$host;dbname=$db;charset=$charset",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}catch(PDOException $e){exit('Database connection failed. Check MySQL and includes/config.php.');}
?>
