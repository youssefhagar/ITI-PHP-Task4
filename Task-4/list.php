<?php

// connect to DB
require_once 'connection.php';


//$skills = implode(" , ", $_POST['skills']) ?? '';

// List of All Users -> ( select )
// insert  ( page ) redir list 


// select 

try {
  $data = $connection->query("SELECT * FROM users");
  $users = $data->fetchAll(PDO::FETCH_ASSOC);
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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="css/linksStyle.css">
  <title>List | Users</title>
  <style>
    h1 {
      text-align: center;
      color: #0d6efd;
      font-size: 2.5rem;
      font-weight: bold;
      margin: 30px 0;
      padding-bottom: 10px;
      border-bottom: 3px solid #ffc107;
      display: inline-block;
    }
  </style>
</head>

<body>

  <h1> Users list </h1>

  <table class="table">
    <thead>
      <tr>
        <th scope="col">First Name</th>
        <th scope="col">Last Name</th>
        <th scope="col">Country</th>
        <th scope="col">Address</th>
        <th scope="col">User Name</th>
        <th scope="col">Password</th>
        <th scope="col">Skills</th>
        <th scope="col"></th>
      </tr>
    </thead>
    <tbody>

      <?php foreach ($users as $user): ?>
        <tr>
          <td> <?= $user['fname'] ?> </td>
          <td> <?= $user['lname'] ?> </td>
          <td><?= $user['country'] ?></td>
          <td><?= $user['address'] ?></td>
          <td><?= $user['username'] ?></td>
          <td><?= $user['password'] ?></td>
          <td><?= $user['skills'] ?></td>
          <td>
            <a href="delete.php?id=<?= $user['id'] ?>" class="btn btn-delete">Delete</a>
            <a href="view.php?id=<?= $user['id'] ?>" class="btn btn-view">View</a>
            <a href="edite.php?id=<?= $user['id'] ?>" class="btn btn-edit">Edit</a>
          </td>
        </tr>
      <?php endforeach; ?>

    </tbody>
  </table>

</body>

</html>