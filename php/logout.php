<?php
include 'db.php';
session_start();

// Clear remember token from database
if (isset($_SESSION['user_id'])) {
  $user_id = $_SESSION['user_id'];
  $stmt = $conn->prepare('UPDATE users SET remember_token=NULL WHERE id=?');
  $stmt->bind_param('i', $user_id);
  $stmt->execute();
}

// Clear all cookies
setcookie('remember_token', '', time()-3600, '/', '', false, true);
setcookie('lastUser', '', time()-3600, '/', '', false, true);

// Destroy session
$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
?>