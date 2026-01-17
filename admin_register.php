<?php
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT); // Secure hash

 $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    if ($stmt->execute([$username, $password])) {
        $msg = "Admin created successfully. <a href='login.php'>Login</a>";
    } else {
        $msg = "Error: Could not create admin.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Registration</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Create Admin Account</h2>
    <?php if (isset($msg)) echo "<p>$msg</p>"; ?>
    <form method="post">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Register Admin</button>
    </form>
</body>
</html>
