<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/pages/myaccount.php');
    exit;
}

$sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $conn->prepare("SELECT id, first_name, last_name FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user) {
            $token  = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', time() + 3600); // 1 hour
            $conn->execute_query("UPDATE users SET reset_token=?, reset_expiry=? WHERE id=?", [$token, $expiry, $user['id']]);
            sendPasswordResetEmail($email, $user['first_name'] . ' ' . $user['last_name'], $token);
        }
        // Always show success to prevent email enumeration
        $sent = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password — SwissBricks</title>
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
    <h1 class="auth-title">Reset Password</h1>

    <?php if ($sent): ?>
      <p class="auth-subtitle">If that email is registered, you'll receive a reset link shortly. Check your inbox.</p>
      <p style="text-align:center;margin-top:24px;"><a href="<?= BASE_URL ?>/pages/login.php" class="auth-link-inline">← Back to login</a></p>
    <?php else: ?>
      <p class="auth-subtitle">Enter your email and we'll send you a reset link.</p>

      <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="you@example.com" required autofocus>
        </div>
        <button type="submit" class="btn btn-primary btn-full" style="font-size:1rem;padding:14px;margin-top:8px;">
          Send Reset Link
        </button>
      </form>

      <p class="auth-link"><a href="<?= BASE_URL ?>/pages/login.php">← Back to login</a></p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
