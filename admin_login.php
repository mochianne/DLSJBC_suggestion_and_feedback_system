<?php
require_once 'config.php';

// If already logged in, redirect
if (isset($_SESSION['admin_id'])) {
    header('Location: admin_dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Enter username and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            // set session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['fullname'] ?: $admin['username'];
            header('Location: admin_dashboard.php');
            exit;
        } else {
            $error = 'Invalid credentials.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>SSG Admin Login - DSJBC</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Background image setup */
    body {
      background: url('images/bg_green.jpg') no-repeat center center/cover;
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      text-align: center;
      color: #fff; /* make all text white for contrast */
      overflow: hidden;
    }

    /* Add a semi-transparent dark overlay for better text readability */
    body::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
      z-index: 0;
    }

    .container {
      position: relative;
      z-index: 1;
      background: white;
      padding: 40px;
      border-radius: 16px;
      backdrop-filter: blur(4px);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
      color: black;
    }

    header h2 {
      color: black;
      font-size: 1.8rem;
      margin-bottom: 20px;
    }

    label {
      display: block;
      text-align: left;
      margin-bottom: 15px;
      font-weight: 600;
      color: black;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      border-color: green;
      font-size: 1rem;
      margin-top: 6px;
    }

    input:focus {
      outline: 2px solid #006b3f;
    }

    .actions {
      text-align: center;
      margin-top: 24px;
    }

    button {
      background: #006b3f;
      color: white;
      font-weight: 700;
      border: none;
      padding: 12px 28px;
      border-radius: 12px;
      cursor: pointer;
      font-size: 1.1rem;
      transition: all 0.3s ease;
    }

    button:hover {
      background: #00a651;
      transform: scale(1.05);
      box-shadow: 0 4px 10px rgba(0, 166, 81, 0.5);
    }

    .error {
      background: rgba(255, 0, 0, 0.7);
      color: black;
      padding: 10px 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <div class="container small">
    <header><h2>SSG Admin Login</h2></header>
    <main>
      <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>
      <form method="post" action="">
        <label>Username
          <input type="text" name="username" required>
        </label>
        <label>Password
          <input type="password" name="password" required>
        </label>
        <div class="actions">
          <button type="submit">Login</button>
        </div>
      </form>
    </main>
  </div>
</body>
</html>
