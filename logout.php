<?php
session_start();
session_unset();
session_destroy();

// Redirect based on where the logout came from
$referer = $_SERVER['HTTP_REFERER'] ?? '';

if (strpos($referer, '/admin/') !== false) {
    header("Location: admin/login.php");
} else {
    header("Location: user/login.php");
}
exit();
?>
