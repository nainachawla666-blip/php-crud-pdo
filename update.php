<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE users SET name=?, email=?, age=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['age'],
        $_POST['id']
    ]);
    header("Location:read.php");
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$_GET['id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
   die("User not found.");
}
?>
<html>
<body>
<h2>Edit User</h2>
<form method="post">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    Name:
    <input type="text" name="name"
    value="<?= htmlspecialchars($user['name']) ?>" required>
    <br><br>
    Email:
    <input type="email" name="email"
    value="<?= htmlspecialchars($user['email']) ?>" required>
    <br><br>
    Age:
    <input type="number" name="age"
    value="<?= $user['age'] ?>" required>
    <br><br>
    <button type="submit">Update</button>
</form>
<p><a href="read.php">Cancel</a></p>
</body>
</html>