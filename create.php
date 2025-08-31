<?php
require 'database.php';
$db = (new Database())->connect();

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $db->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    if ($stmt->execute([$name, $email])) {
        header("Location: index.php");
    } else {
        echo "Error adding user.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4 text-success">➕ Add New User</h2>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <button type="submit" name="submit" class="btn btn-success">Save</button>
                <a href="index.php" class="btn btn-secondary">⬅ Back</a>
            </form>
        </div>
    </div>
</body>

</html>