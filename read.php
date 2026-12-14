<?php
require 'config.php';
$stmt = $pdo->query("SELECT * FROM users ORDER BY id");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<html>
<body>

<h2>All Users</h2>

<p><a href="create.php">+Add New user</a></p>

<table border="1" cellpadding="8" cellspacing="0">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
        <th>Action</th>
    </tr>

    <?php foreach($users as $u): ?>

    <tr>

        <td><?= $u['id'] ?></td>

        <td><?= htmlspecialchars($u['name']) ?></td>

        <td><?= htmlspecialchars($u['email']) ?></td>

        <td><?= $u['age'] ?></td>

        <td>
            <a href="update.php?id=<?= $u['id'] ?>">Edit</a> |

            <a href="delete.php?id=<?= $u['id'] ?>"
            onclick="return confirm('Delete this user?')">Delete</a>
        </td>

    </tr>

    <?php endforeach; ?>

</table>

</body>
</html>