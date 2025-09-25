<?php
require_once 'connection.php';


if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid User ID");
}

$id = (int) $_GET['id'];


$stmt = $connection->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute(['id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found!");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h2>Edit User</h2>

    <form action="update.php" method="post">

        <input type="hidden" name="id" value="<?= $user['id'] ?>">

        <div class="row">
            <div>
                <label for="firstname">First Name</label>
                <input type="text" id="firstname" name="firstname" value="<?= $user['fname'] ?>">
            </div>
            <br>

            <div>
                <label for="lastname">Last Name</label>
                <input type="text" id="lastname" name="lastname" value="<?= $user['lname'] ?>">
            </div>
        </div>
        <br>

        <div>
            <label for="address">Address</label>
            <textarea id="address" name="address"><?= $user['address'] ?></textarea>
        </div>
        <br>

        <div class="row">
            <div>
                <label for="country">Country</label>
                <select id="country" name="country">
                    <option value="">Select Country...</option>
                    <option value="Egypt" <?= $user['country'] == "Egypt" ? "selected" : "" ?>>Egypt</option>
                    <option value="Saudi Arabia" <?= $user['country'] == "Saudi Arabia" ? "selected" : "" ?>>Saudi Arabia</option>
                    <option value="USA" <?= $user['country'] == "USA" ? "selected" : "" ?>>USA</option>
                    <option value="UK" <?= $user['country'] == "UK" ? "selected" : "" ?>>UK</option>
                </select>
            </div>
            <br>

            <div>
                <label>Gender</label>
                <div class="radio-group">
                    <label><input type="radio" name="gender" value="male" <?= $user['gender'] == "male" ? "checked" : "" ?>> Male</label>
                    <label><input type="radio" name="gender" value="female" <?= $user['gender'] == "female" ? "checked" : "" ?>> Female</label>
                </div>
            </div>
        </div>
        <br>

        <div>
            <label>Skills</label>
            <div class="checkbox-group">
                <?php $skills = explode(", ", $user['skills']); ?>
                <label><input type="checkbox" name="skills[]" value="php" <?= in_array("php", $skills) ? "checked" : "" ?>> PHP</label>
                <label><input type="checkbox" name="skills[]" value="css" <?= in_array("css", $skills) ? "checked" : "" ?>> CSS</label>
                <label><input type="checkbox" name="skills[]" value="html" <?= in_array("html", $skills) ? "checked" : "" ?>> HTML</label>
                <label><input type="checkbox" name="skills[]" value="js" <?= in_array("js", $skills) ? "checked" : "" ?>> JavaScript</label>
                <label><input type="checkbox" name="skills[]" value="mysql" <?= in_array("mysql", $skills) ? "checked" : "" ?>> MySQL</label>
            </div>
        </div>
        <br>

        <div class="row">
            <div>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= $user['username'] ?>">
            </div>
            <br>

            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" value="<?= $user['password'] ?>">
            </div>
        </div>
        <br>

        <div>
            <label for="department">Department</label>
            <input type="text" id="department" name="department" value="<?= $user['department'] ?>">
        </div>
        <br>

        <div class="buttons">
            <button type="submit" class="btn-submit">Update</button>
        </div>
    </form>
</body>

</html>
