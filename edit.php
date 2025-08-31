<?php
require 'database.php';
$db = (new Database())->connect();

if (!isset($_GET['id'])) {
    die("User ID not provided.");
}

$id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $update = $db->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    if ($update->execute([$name, $email, $id])) {
        header("Location: index.php");
    } else {
        echo "Error updating user.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4 text-warning">✏ Edit User</h2>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>"
                        required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <button type="submit" name="submit" class="btn btn-warning">Update</button>
                <a href="index.php" class="btn btn-secondary">⬅ Back</a>
            </form>
        </div>
    </div>
</body>

</html>