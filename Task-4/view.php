<?php

// connect to DB
require_once 'connection.php';


try {
    $data = $connection->query("SELECT * FROM users WHERE id = {$_GET['id']} ");
    $user = $data->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Faild!" . $e->getMessage();
    die("exit");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/viewStyle.css">
</head>

<body>

    <div class="user-details">
        <h2>User Details</h2>

        <ul>
            <li>First Name: <?= $user['fname'] ?> </li>
            <li>Last Name: <?= $user['lname'] ?> </li>
            <li>Gender: <?= $user['gender'] ?> </li>
            <li>Country: <?= $user['country'] ?> </li>
            <li>Address: <?= $user['address'] ?> </li>
            <li>Skills: <?= $user['skills'] ?> </li>
            <li>Username: <?= $user['username'] ?> </li>
            <li>Department:<?= $user['department'] ?> </li>
        </ul>

        <a href="list.php" class="btn">Back to List</a>
    </div>

</body>

</html>