<?php
require 'config.php';
$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$_GET['id']]);
header("Location: read.php");
exit;
?>