<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject = $_POST['subject'];
    $description = $_POST['description'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO complaints (user_id, subject, description) VALUES (?, ?, ?)");
    if ($stmt->execute([$user_id, $subject, $description])) {
        $message = "Complaint submitted successfully.";
    } else {
        $message = "Failed to submit complaint. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Complaint</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Submit Transfer Complaint</h2>
    <p style="color:green;"><?php echo $message; ?></p>
    <form method="POST" action="">
        <label>Subject:</label><br>
        <input type="text" name="subject" required><br><br>

        <label>Description:</label><br>
        <textarea name="description" rows="5" cols="40" required></textarea><br><br>

        <button type="submit">Submit</button>
    </form>
    <br>
    <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
