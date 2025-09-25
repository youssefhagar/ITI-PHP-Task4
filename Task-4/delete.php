<?php

// connect to DB
require_once 'connection.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid User ID");
}

$id = (int) $_GET['id'];

try {
    $connection->beginTransaction();

    $stmt = $connection->prepare("DELETE FROM users WHERE id = :id");
    $stmt->execute([':id' =>$id]);

    $connection->commit();
    
    $msg = 'Deleted done';
    header('location:list.php?msg=$msg');

} catch (PDOException $e) {
    echo " <br> Faild!" . $e->getMessage();
    die("<br> exit");
}



