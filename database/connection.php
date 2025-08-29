<?php

session_start();

function db()
{
    $host = "localhost";
    $user = "root";
    $pass = "password";
    $database = "matokeo";
    $db = null;
    try {      
        $db = new PDO("mysql:host=$host;dbname=$database", $user, $pass);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }

    return $db;
}

$db = db();