<?php

require_once 'config.php';    //includes config file


try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);    //creates new connection

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);                              //sets error mode to exception, throws exception
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);                         //fetches database as associative array

} catch (PDOException $e) {                                                 //catches errors and displays message, handles exception
    die("error: database connection failed" . $e->getMessage());
}

