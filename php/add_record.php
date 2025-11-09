<?php
include 'db.php';
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false,'message'=>'Not logged in']); exit; }
$user = $_SESSION['user_id'];
$title = $_POST['title'] ?? '';
$amount = floatval($_POST['amount'] ?? 0);
$category = $_POST['category'] ?? '';
$type = $_POST['type'] ?? 'expense';
$stmt = $conn->prepare('INSERT INTO records (user_id,title,amount,category,type) VALUES (?,?,?,?,?)');
$stmt->bind_param('isdss',$user,$title,$amount,$category,$type);
$ok = $stmt->execute();
echo json_encode(['success'=>$ok,'message'=> $ok ? 'Added successfully' : 'DB error']);
?>