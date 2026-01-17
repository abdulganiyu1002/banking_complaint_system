<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
    <p><a href="complaint_form.php">Submit a Complaint</a></p>
    <p><a href="view_complaints.php">View My Complaints</a></p>
    <p><a href="../logout.php">Logout</a></p>
</body>
</html>
