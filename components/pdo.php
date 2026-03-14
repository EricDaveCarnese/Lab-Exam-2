<?php

$host = "localhost";
$db = "labexam2";
$user = "root";
$pass = "";
$charset = "utf8mb4";

try{
    $sql = new PDO ("mysql:host=$host; dbname=$db; charset=$charset;", $user,$pass);
    $sql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "connected";
}catch(PDOException $e){
    echo $e->getMessage("Error");
}

?>