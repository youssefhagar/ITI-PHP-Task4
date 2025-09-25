<?php

require_once 'connection.php';


// validation 
$errors = [];
if (empty($_POST['password']) || strlen($_POST['password']) < 6) {
    array_push($errors, 'please! Enter a Valid password');
}
if (empty($_POST['firstname']) || strlen($_POST['firstname']) <= 3 || !ctype_alpha($_POST['firstname'])) {
    array_push($errors, 'please! Enter ur First Name correctly');
}
if (empty($_POST['lastname']) || strlen($_POST['lastname']) <= 3 || !ctype_alpha($_POST['lastname'])) {
    array_push($errors, 'please! Enter your Last Name correctly');
}
if (empty($_POST['gender'])) {
    array_push($errors, 'please! Choose your Gender');
}
if (empty($_POST['country'])) {
    array_push($errors, 'please! Select your Country');
}
if (empty($_POST['address'])) {
    array_push($errors, 'please! Enter your Address');
}
if (empty($_POST['username']) || strlen($_POST['username']) <= 5) {
    array_push($errors, 'please! Enter a Valid Username');
}
if (empty($_POST['department'])) {
    array_push($errors, 'please! Enter your Department');
}

$skills = isset($_POST['skills']) ? implode(", ", $_POST['skills']) : '';
// if eror -> header->location:index.php?error

/**
 * in index.php
 * if have error 
 * print errors
 */
// echo "<pre>";
// var_dump($errors);
// echo "</pre>";

if (!empty($errors)) {
    $msg = implode("|", $errors);
    header("Location: index.php?errors=$msg");
    exit;
}


try {
    $connection->beginTransaction();

    $stmt = $connection->prepare("INSERT INTO users(fname,lname,gender,country,address,skills,username,password,department) VALUES
                                    (:fname,:lname,:gender,:country,:address,:skills,:username,:password,:department)");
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
    ]);
    $connection->commit();

    header('location:list.php');
} catch (PDOException $e) {
    echo " <br> Faild!" . $e->getMessage();
    die("<br> exit");
}
