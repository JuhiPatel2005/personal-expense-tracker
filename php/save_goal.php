<?php
include 'db.php';
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false,'message'=>'Not logged in']); exit; }
$user = $_SESSION['user_id'];
$goal_amount = floatval($_POST['goal_amount'] ?? 0);
$goal_date = $_POST['goal_date'] ?? null;
$stmt = $conn->prepare('SELECT id FROM budget WHERE user_id=? LIMIT 1'); $stmt->bind_param('i',$user); $stmt->execute(); $res = $stmt->get_result();
if ($res && $res->num_rows>0) {
    $stmt = $conn->prepare('UPDATE budget SET goal_amount=?, goal_date=? WHERE user_id=?'); $stmt->bind_param('dsi',$goal_amount,$goal_date,$user); $ok = $stmt->execute();
} else {
    $monthly = 0;
    $stmt = $conn->prepare('INSERT INTO budget (user_id,monthly_budget,goal_amount,goal_date) VALUES (?,?,?,?)'); $stmt->bind_param('idds',$user,$monthly,$goal_amount,$goal_date); $ok = $stmt->execute();
}
echo json_encode(['success'=>(bool)$ok,'message'=> $ok ? 'Goal saved' : 'DB error']);
?>