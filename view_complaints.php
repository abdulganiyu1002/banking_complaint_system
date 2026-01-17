<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's complaints
$stmt = $conn->prepare("SELECT * FROM complaints WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Complaints</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>My Complaints</h2>
    <p><a href="dashboard.php">← Back to Dashboard</a></p>

    <?php if (count($complaints) > 0): ?>
        <table border="1" cellpadding="10">
            <tr>
                <th>Subject</th>
                <th>Description</th>
                <th>Status</th>
                <th>Admin Response</th>
                <th>Date</th>
            </tr>
            <?php foreach ($complaints as $c): ?>
                <tr>
                    <td><?php echo htmlspecialchars($c['subject']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($c['description'])); ?></td>
                    <td><?php echo $c['status']; ?></td>
                    <td><?php echo $c['response'] ?? 'N/A'; ?></td>
                    <td><?php echo $c['created_at']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>You have not submitted any complaints yet.</p>
    <?php endif; ?>
</body>
</html>
