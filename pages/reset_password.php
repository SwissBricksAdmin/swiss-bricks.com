<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/pages/myaccount.php');
    exit;
}

$token = sanitize($_GET['token'] ?? '');
$error = '';
$done  = false;

if (!$token) {
    header('Location: ' . BASE_URL . '/pages/login.php');
    exit;
}

$stmt = $conn->prepare("SELECT id, first_name FROM users WHERE reset_token=? AND reset_expiry > NOW() LIMIT 1");
$stmt->bind_param('s', $token);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    $error = 'This reset link is invalid or has expired. Please request a new one.';
}

if (!$error && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $password  = $_POST['password']  ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $password2) {
        $error = 'Passwords do not match.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $conn->execute_query(
            "UPDATE users SET password=?, reset_token=NULL, reset_expiry=NULL WHERE id=?",
            [$hash, $user['id']]
        );
        $done = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password — SwissBricks</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <a href="<?= BASE_URL ?>/"><img src="<?= BASE_URL ?>/assets/logo.png" alt="SwissBricks"></a>
    </div>
    <h1 class="auth-title">New Password</h1>

    <?php if ($done): ?>
      <p class="auth-subtitle">Your password has been updated. You can now log in.</p>
      <div style="text-align:center;margin-top:24px;">
        <a href="<?= BASE_URL ?>/pages/login.php" class="btn btn-primary" style="font-size:1rem;padding:14px 32px;">Log In</a>
      </div>
    <?php elseif ($error && !$user): ?>
      <div class="alert alert-error"><?= $error ?></div>
      <p class="auth-link"><a href="<?= BASE_URL ?>/pages/forgot_password.php">Request a new link →</a></p>
    <?php else: ?>
      <p class="auth-subtitle">Hi <?= htmlspecialchars($user['first_name']) ?>, choose a new password.</p>

      <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>New Password</label>
          <input type="password" name="password" placeholder="At least 8 characters" required autofocus>
        </div>
        <div class="form-group">
          <label>Confirm Password</label>
          <input type="password" name="password2" placeholder="Repeat password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-full" style="font-size:1rem;padding:14px;margin-top:8px;">
          Set New Password
        </button>
      </form>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
