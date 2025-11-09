<?php
// Remove session_start from here - let each file handle its own session
$servername = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'expense_tracker_final';

$conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
if ($conn && $conn->connect_error) {
  die('DB connect error: ' . $conn->connect_error);
}
?>