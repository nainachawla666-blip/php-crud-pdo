<?php

require 'config.php';

// run only when the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sql = "INSERT INTO users (name, email, age) VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['age']
    ]);

    header("Location:read.php");
    exit;
}

?>

<html>
<body>

<h2>Create User</h2>

<form method="post">

    Name:
    <input type="text" name="name" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    Age:
    <input type="number" name="age" required>
    <br><br>

    <button type="submit">Save</button>

</form>

<p><a href="read.php">Back to list</a></p>

</body>
</html>