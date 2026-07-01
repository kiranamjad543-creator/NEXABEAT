<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) { header('Location: ' . SITE_URL . '/'); exit; }

$pageTitle = 'Login';
$error     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = clean($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE (username=? OR email=?) AND status=1");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $redirect = $_GET['redirect'] ?? SITE_URL . '/';
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = 'Invalid username/email or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="text-center mb-5">
      <div style="font-size:2.5rem;margin-bottom:12px">🎵</div>
      <h1 class="auth-title"><span class="neon-text">Welcome Back</span></h1>
      <p class="auth-subtitle">Login to access your music & favorites</p>
    </div>

    <?php if ($error): ?>
    <div class="alert-neon error mb-4"><i class="bi bi-exclamation-circle me-2"></i><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label class="form-label">Username or Email</label>
        <input type="text" class="form-control" name="login" value="<?= e($_POST['login'] ?? '') ?>" required placeholder="Enter username or email" autofocus>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <div style="position:relative">
          <input type="password" class="form-control" name="password" id="pw-input" required placeholder="Enter your password">
          <button type="button" onclick="togglePw()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#64748B;cursor:pointer">
            <i class="bi bi-eye" id="pw-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-neon w-100 mb-4" style="padding:14px"><span><i class="bi bi-box-arrow-in-right me-2"></i>Login</span></button>
    </form>

    <p class="text-center" style="color:#64748B;font-size:.9rem">
      Don't have an account? <a href="<?= SITE_URL ?>/register.php" style="color:#8B5CF6;font-weight:600">Register here</a>
    </p>

    <hr class="neon-divider" style="margin:24px 0">

    <p class="text-center" style="color:#475569;font-size:.8rem">
      Admin? <a href="<?= SITE_URL ?>/admin/login.php" style="color:#EC4899">Admin Login</a>
    </p>
  </div>
</div>

<script>
function togglePw() {
  const input = document.getElementById('pw-input');
  const eye   = document.getElementById('pw-eye');
  if (input.type === 'password') {
    input.type = 'text';
    eye.className = 'bi bi-eye-slash';
  } else {
    input.type = 'password';
    eye.className = 'bi bi-eye';
  }
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
