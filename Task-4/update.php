<?php
require_once 'connection.php';

$id =  $_POST['id'] ;



$skills = isset($_POST['skills']) ? implode(", ", $_POST['skills']) : '';

try {
    $stmt = $connection->prepare("UPDATE users SET 
            fname = :fname,
            lname = :lname,
            gender = :gender,
            country = :country,
            address = :address,
            skills = :skills,
            username = :username,
            password = :password,
            department = :department
            WHERE id = :id");

    $stmt->execute([
        'fname' => $_POST['firstname'],
        'lname' => $_POST['lastname'],
        'gender' => $_POST['gender'],
        'country' => $_POST['country'],
        'address' => $_POST['address'],
        'skills' => $skills,
        'username' => $_POST['username'],
        'password' => $_POST['password'],  
        'department' => $_POST['department'],
        'id' => $id
    ]);

    header("Location: list.php");
    exit;
} catch (PDOException $e) {
    echo "Update Failed: " . $e->getMessage();
}
