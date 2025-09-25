<?php

if (isset($_GET['errors'])) {

    $errors = explode("|", $_GET['errors']);

    echo "<ul style='color:red'>";
    foreach ($errors as $err) {
        echo "<li>" . htmlspecialchars($err) . "</li>";
    }
    echo "</ul>";
}
?>



<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <form id="regForm" action="insert.php" method="post">

        <div class="row">
            <div>
                <label for="firstname">First Name</label>
                <input type="text" id="firstname" name="firstname">
            </div>
            <br>

            <div>
                <label for="lastname">Last Name</label>
                <input type="text" id="lastname" name="lastname">
            </div>
        </div>
        <br>

        <div>
            <label for="address">Address</label>
            <textarea id="address" name="address"></textarea>
        </div>
        <br>

        <div class="row">
            <div>
                <label for="country">Country</label>
                <select id="country" name="country">
                    <option value="">Select Country...</option>
                    <option value="Egypt">Egypt</option>
                    <option value="Saudi Arabia">Saudi Arabia</option>
                    <option value="USA">USA</option>
                    <option value="UK">UK</option>
                </select>
            </div>
            <br>

            <div>
                <label>Gender</label>
                <div class="radio-group">
                    <label><input type="radio" name="gender" value="male"> Male</label>
                    <label><input type="radio" name="gender" value="female"> Female</label>
                </div>
            </div>
        </div>
        <br>

        <div>
            <label>Skills</label>
            <div class="checkbox-group">
                <label><input type="checkbox" name="skills[]" value="php"> PHP</label>
                <label><input type="checkbox" name="skills[]" value="css"> CSS</label>
                <label><input type="checkbox" name="skills[]" value="html"> HTML</label>
                <label><input type="checkbox" name="skills[]" value="js"> JavaScript</label>
                <label><input type="checkbox" name="skills[]" value="mysql"> MySQL</label>
            </div>
        </div>
        <br>

        <div class="row">
            <div>
                <label for="username">Username</label>
                <input type="text" id="username" name="username">

            </div>
            <br>

            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
            </div>
        </div>
        <br>

        <div>
            <label for="department">Department</label>
            <input type="text" id="department" name="department">
        </div>
        <br>
        <div class="buttons">
            <button type="submit" class="btn-submit">Submit</button>
        </div>
    </form>


</body>

</html>