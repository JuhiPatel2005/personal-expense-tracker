<?php
include 'db.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { 
    echo json_encode([]); 
    exit; 
}

$user = $_SESSION['user_id'];
$meta = $_GET['meta'] ?? null;

// Fetch budget data
if ($meta == 'budget') {
    $stmt = $conn->prepare('SELECT monthly_budget, goal_amount, goal_date, current_savings FROM budget WHERE user_id=? LIMIT 1');
    $stmt->bind_param('i', $user); 
    $stmt->execute(); 
    $res = $stmt->get_result()->fetch_assoc();
    echo json_encode($res ?: ['monthly_budget' => 0, 'goal_amount' => 0, 'goal_date' => null, 'current_savings' => 0]); 
    exit;
}

// Fetch goal data (includes current_savings)
if ($meta == 'goal') {
    $stmt = $conn->prepare('SELECT goal_amount, goal_date, current_savings FROM budget WHERE user_id=? LIMIT 1');
    $stmt->bind_param('i', $user); 
    $stmt->execute(); 
    $res = $stmt->get_result()->fetch_assoc();
    echo json_encode($res ?: ['goal_amount' => 0, 'goal_date' => null, 'current_savings' => 0]); 
    exit;
}

// Fetch records
$type = $_GET['type'] ?? null;

if ($type && in_array($type, ['income', 'expense'])) {
    $stmt = $conn->prepare('SELECT id, title, amount, category, type, DATE_FORMAT(date, "%Y-%m-%d %H:%i") as date FROM records WHERE user_id=? AND type=? ORDER BY date DESC');
    $stmt->bind_param('is', $user, $type);
} else {
    $stmt = $conn->prepare('SELECT id, title, amount, category, type, DATE_FORMAT(date, "%Y-%m-%d %H:%i") as date FROM records WHERE user_id=? ORDER BY date DESC');
    $stmt->bind_param('i', $user);
}

$stmt->execute(); 
$res = $stmt->get_result();
$rows = []; 

while ($r = $res->fetch_assoc()) {
    $rows[] = $r;
}

echo json_encode($rows);
?>