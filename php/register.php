<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  
  if ($username == '' || $password == '') {
    echo '<script>alert("Fill required fields");history.back();</script>';
    exit;
  }
  
  $hash = password_hash($password, PASSWORD_DEFAULT);
  
  $stmt = $conn->prepare('SELECT id FROM users WHERE username=? OR email=? LIMIT 1');
  $stmt->bind_param('ss', $username, $email);
  $stmt->execute();
  $res = $stmt->get_result();
  
  if ($res && $res->num_rows > 0) {
    echo '<script>alert("User exists");history.back();</script>';
    exit;
  }
  
  $stmt = $conn->prepare('INSERT INTO users (username, email, password) VALUES (?,?,?)');
  $stmt->bind_param('sss', $username, $email, $hash);
  
  if ($stmt->execute()) {
    echo '<script>alert("Registered successfully! You can now login.");window.location="login.php";</script>';
    exit;
  } else {
    echo '<script>alert("DB error");history.back();</script>';
    exit;
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset='utf-8'>
  <meta name='viewport' content='width=device-width,initial-scale=1'>
  <title>Register</title>
  <link rel='stylesheet' href='../css/style.css'>
  <style>
    .info-box {
      background: #f0f7ff;
      border: 1px solid #dbeeff;
      border-radius: 8px;
      padding: 12px;
      margin-bottom: 16px;
      font-size: 13px;
      color: #0a4fb2;
    }
    .info-box strong {
      display: block;
      margin-bottom: 4px;
    }
  </style>
</head>
<body>
  <div class='container small'>
    <header class='topbar'>
      <h2>Register</h2>
    </header>
    <main class='content'>
      <div class='info-box'>
        <strong>🎯 Create your account</strong>
        After registration, you can login with "Remember Me" to stay logged in for 30 days!
      </div>
      
      <form method='post' class='form-stack'>
        <input name='username' required placeholder='Username' autocomplete='username'>
        <input name='email' type='email' placeholder='Email (optional)' autocomplete='email'>
        <input name='password' type='password' required placeholder='Password' autocomplete='new-password'>
        <button class='btn'>Register</button>
      </form>
      <p class='muted'>Already registered? <a href='login.php?force=1'>Login</a></p>
    </main>
  </div>
</body>
</html>