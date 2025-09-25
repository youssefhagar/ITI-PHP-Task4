<?php

try {
    $connection = new PDO("mysql:host=localhost;dbname=users_db", "root", "123456");
} catch (PDOException $e) {
    echo "Not Connected" . $e->getMessage();
    die("exit");
}

