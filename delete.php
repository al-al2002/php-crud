<?php
require 'database.php';
$db = (new Database())->connect();

if (isset($_GET['id'])) {
    $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}
header("Location: index.php");
