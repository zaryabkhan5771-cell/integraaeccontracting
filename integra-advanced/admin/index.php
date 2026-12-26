<?php
session_start();
$username = getenv('INTEGRA_ADMIN_USERNAME') ?: 'admin';
$password = getenv('INTEGRA_ADMIN_PASSWORD') ?: '';
$loggedIn = !empty($_SESSION['integra_admin']);

if (isset($_GET['logout'])) {
  unset($_SESSION['integra_admin']);
  session_destroy();
  header('Location: index.php');
  exit;
}
if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$loggedIn) {
  $login = isset($_POST['login']) && is_string($_POST['login']) ? trim($_POST['login']) : '';
  $pass = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
  $csrf = isset($_POST['csrf']) && is_string($_POST['csrf']) ? $_POST['csrf'] : '';
  if (!hash_equals($_SESSION['csrf'], $csrf)) {
    $error = 'Your session expired. Please try again.';
  } elseif ($password === '') {
    $error = 'Admin password is not configured. Set INTEGRA_ADMIN_PASSWORD on your PHP host.';
  } elseif (!hash_equals($username, $login) || !hash_equals($password, $pass)) {
    $error = 'Invalid username or password.';
  } else {
    session_regenerate_id(true);
    $_SESSION['integra_admin'] = true;
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    $loggedIn = true;
  }
}

$projects = json_decode(file_get_contents(__DIR__ . '/../inc/projects.json'), true);
$projectCount = is_array($projects) ? count($projects) : 0;
$pageTitle = $loggedIn ? 'Admin Dashboard' : 'Admin Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex,nofollow">
  <title><?php echo htmlspecialchars($pageTitle); ?> — INTEGRA Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<main class="admin-wrap">
  <?php if ($loggedIn): ?>
    <div class="lock"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg></div>
    <span class="kicker center">Admin Dashboard</span>
    <h1>Website overview</h1>
    <p>Signed in as <?php echo htmlspecialchars($username); ?>. Content is maintained in the PHP templates and <strong>inc/projects.json</strong>.</p>
    <div class="admin-stats">
      <div><b><?php echo $projectCount; ?></b><span>Project areas</span></div>
      <div><b>3</b><span>Service cities</span></div>
    </div>
    <div class="admin-actions">
      <a href="../index.php" class="btn btn-gold">View Website</a>
      <a href="../projects.php" class="btn btn-ghost">Manage Projects</a>
      <a href="?logout=1" class="btn btn-ghost">Log Out</a>
    </div>
  <?php else: ?>
    <img src="../assets/img/logo-icon.png" alt="INTEGRA AEC CONTRACTING" style="width:58px;height:58px;object-fit:contain;margin:0 auto 22px;filter:grayscale(1) brightness(1.65)">
    <span class="kicker center">INTEGRA Admin</span>
    <h1>Admin Login</h1>
    <p>Manage your website content, services, projects and SEO.</p>
    <?php if ($error): ?><div class="admin-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="post" class="form">
      <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf']); ?>">
      <div class="field"><label for="f-login">Username or email</label><input id="f-login" type="text" name="login" required autocomplete="username"></div>
      <div class="field"><label for="f-password">Password</label><input id="f-password" type="password" name="password" required autocomplete="current-password"></div>
      <button class="btn btn-gold" type="submit" style="width:100%;justify-content:center">Log In</button>
    </form>
    <p class="form-note" style="margin-top:18px">Use the username and password configured on your PHP hosting.</p>
  <?php endif; ?>
</main>
</body>
</html>
