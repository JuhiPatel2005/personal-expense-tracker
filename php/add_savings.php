<?php
include 'db.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { 
    echo json_encode(['success'=>false,'message'=>'Not logged in']); 
    exit; 
}

$user = $_SESSION['user_id'];
$amount = floatval($_POST['amount'] ?? 0);

if ($amount <= 0) {
    echo json_encode(['success'=>false,'message'=>'Invalid amount']); 
    exit;
}

// Check if budget record exists
$stmt = $conn->prepare('SELECT id, current_savings FROM budget WHERE user_id=? LIMIT 1');
$stmt->bind_param('i', $user);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows > 0) {
    // Update existing savings
    $row = $res->fetch_assoc();
    $newSavings = floatval($row['current_savings']) + $amount;
    
    $stmt = $conn->prepare('UPDATE budget SET current_savings=? WHERE user_id=?');
    $stmt->bind_param('di', $newSavings, $user);
    $ok = $stmt->execute();
} else {
    // Create new record with savings
    $stmt = $conn->prepare('INSERT INTO budget (user_id, current_savings) VALUES (?, ?)');
    $stmt->bind_param('id', $user, $amount);
    $ok = $stmt->execute();
}

echo json_encode([
    'success' => (bool)$ok,
    'message' => $ok ? 'Savings added successfully' : 'DB error'
]);
?>