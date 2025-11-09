<?php
include 'db.php';
session_start();

// Check if user explicitly wants to logout and see login page
$forceLogin = isset($_GET['force']) && $_GET['force'] == '1';

// If already logged in via session and not forced to login page, redirect to dashboard
if (isset($_SESSION['user_id']) && !$forceLogin) {
  header('Location: ../dashboard.html');
  exit;
}

// Auto-login: Check if user has remember_me cookie (only if not forced to login)
if (!$forceLogin && !isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
  $token = $_COOKIE['remember_token'];
  $stmt = $conn->prepare('SELECT id, username FROM users WHERE remember_token=? AND remember_token IS NOT NULL LIMIT 1');
  $stmt->bind_param('s', $token);
  $stmt->execute();
  $res = $stmt->get_result();
  
  if ($res && $res->num_rows > 0) {
    $user = $res->fetch_assoc();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    header('Location: ../dashboard.html');
    exit;
  } else {
    // Invalid token, clear cookie
    setcookie('remember_token', '', time()-3600, '/', '', false, true);
  }
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $identifier = trim($_POST['identifier'] ?? '');
  $password = $_POST['password'] ?? '';
  $remember = isset($_POST['remember_me']);
  
  if ($identifier == '' || $password == '') {
    echo '<script>alert("Provide credentials");history.back();</script>';
    exit;
  }
  
  $stmt = $conn->prepare('SELECT id, username, password FROM users WHERE username=? OR email=? LIMIT 1');
  $stmt->bind_param('ss', $identifier, $identifier);
  $stmt->execute();
  $res = $stmt->get_result();
  
  if ($res && $res->num_rows > 0) {
    $u = $res->fetch_assoc();
    
    if (password_verify($password, $u['password'])) {
      // Set session
      $_SESSION['user_id'] = $u['id'];
      $_SESSION['username'] = $u['username'];
      
      // Handle "Remember Me"
      if ($remember) {
        // Generate secure random token
        $token = bin2hex(random_bytes(32));
        
        // Store token in database
        $stmt = $conn->prepare('UPDATE users SET remember_token=? WHERE id=?');
        $stmt->bind_param('si', $token, $u['id']);
        $stmt->execute();
        
        // Set cookie for 30 days
        setcookie('remember_token', $token, time() + (86400 * 30), '/', '', false, true);
      } else {
        // Clear any existing remember token
        $stmt = $conn->prepare('UPDATE users SET remember_token=NULL WHERE id=?');
        $stmt->bind_param('i', $u['id']);
        $stmt->execute();
        
        setcookie('remember_token', '', time()-3600, '/', '', false, true);
      }
      
      // Short-term last user cookie for welcome message
      setcookie('lastUser', $u['username'], time()+86400, '/', '', false, true);
      
      header('Location: ../dashboard.html');
      exit;
    }
  }
  
  echo '<script>alert("Invalid login");history.back();</script>';
  exit;
}

// Check for last user cookie to show welcome message
$lastUser = $_COOKIE['lastUser'] ?? '';
?>
<!doctype html>
<html>
<head>
  <meta charset='utf-8'>
  <meta name='viewport' content='width=device-width,initial-scale=1'>
  <title>Login</title>
  <link rel='stylesheet' href='../css/style.css'>
  <style>
    .welcome-back {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 16px;
      text-align: center;
      font-weight: 600;
      animation: slideIn 0.5s ease;
    }
    @keyframes slideIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .checkbox-group {
      display: flex;
      align-items: center;
      gap: 8px;
      margin: 10px 0;
    }
    .checkbox-group input[type="checkbox"] {
      width: 18px;
      height: 18px;
      cursor: pointer;
    }
    .checkbox-group label {
      cursor: pointer;
      user-select: none;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class='container small'>
    <header class='topbar'>
      <h2>Login</h2>
    </header>
    <main class='content'>
      <?php if ($lastUser): ?>
        <div class='welcome-back'>
          👋 Welcome back, <?php echo htmlspecialchars($lastUser); ?>!
        </div>
      <?php endif; ?>
      
      <form method='post' class='form-stack'>
        <input name='identifier' required placeholder='Username or Email' autocomplete='username'>
        <input name='password' type='password' required placeholder='Password' autocomplete='current-password'>
        
        <div class='checkbox-group'>
          <input type='checkbox' id='remember_me' name='remember_me'>
          <label for='remember_me'>Remember me for 30 days</label>
        </div>
        
        <button class='btn'>Login</button>
      </form>
      <p class='muted'>Not registered? <a href='register.php'>Register</a></p>
    </main>
  </div>
</body>
</html>