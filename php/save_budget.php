<?php
include 'db.php';
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false,'message'=>'Not logged in']); exit; }
$user = $_SESSION['user_id'];
$monthly = floatval($_POST['monthly_budget'] ?? 0);
$stmt = $conn->prepare('SELECT id FROM budget WHERE user_id=? LIMIT 1'); $stmt->bind_param('i',$user); $stmt->execute(); $res = $stmt->get_result();
if ($res && $res->num_rows>0) {
    $stmt = $conn->prepare('UPDATE budget SET monthly_budget=? WHERE user_id=?'); $stmt->bind_param('di',$monthly,$user); $ok = $stmt->execute();
} else {
    $stmt = $conn->prepare('INSERT INTO budget (user_id,monthly_budget) VALUES (?,?)'); $stmt->bind_param('id',$user,$monthly); $ok = $stmt->execute();
}
echo json_encode(['success'=>(bool)$ok,'message'=> $ok ? 'Budget saved' : 'DB error']);
?>