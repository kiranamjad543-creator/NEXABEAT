<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) { header('Location: ' . SITE_URL . '/'); exit; }

$pageTitle = 'Register';
$errors    = [];
$success   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName  = clean($_POST['full_name'] ?? '');
    $address   = clean($_POST['address'] ?? '');
    $phone     = clean($_POST['phone'] ?? '');
    $email     = strtolower(clean($_POST['email'] ?? ''));
    $username  = clean($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    // Validations
    if (strlen($fullName) < 2)  $errors[] = 'Full name must be at least 2 characters.';
    if (strlen($address) < 5)   $errors[] = 'Please enter a valid address.';
    if (!preg_match('/^\+?[\d\s\-()]{7,20}$/', $phone)) $errors[] = 'Please enter a valid phone number.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($username) < 3 || !preg_match('/^[a-zA-Z0-9_]+$/', $username)) $errors[] = 'Username: 3+ chars, letters/numbers/underscore only.';
    if (strlen($password) < 8)  $errors[] = 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Z]/', $password)) $errors[] = 'Password must contain at least one uppercase letter.';
    if (!preg_match('/[0-9]/', $password)) $errors[] = 'Password must contain at least one number.';
    if ($password !== $confirm)  $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        // Check uniqueness
        $chk = $pdo->prepare("SELECT id FROM users WHERE email=? OR username=?");
        $chk->execute([$email, $username]);
        if ($chk->fetch()) {
            $errors[] = 'Email or username already exists.';
        } else {
            $userId   = generateUserId($pdo);
            $passHash = password_hash($password, PASSWORD_DEFAULT);
            $ins      = $pdo->prepare("INSERT INTO users (userid,full_name,address,phone,email,username,password) VALUES (?,?,?,?,?,?,?)");
            $ins->execute([$userId, $fullName, $address, $phone, $email, $username, $passHash]);
            $success = 'Registration successful! Your User ID is <strong>' . e($userId) . '</strong>. <a href="' . SITE_URL . '/login.php">Login now</a>.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="auth-wrapper">
  <div class="auth-card" style="max-width:600px">
    <div class="text-center mb-5">
      <div style="font-size:2.5rem;margin-bottom:12px">🎵</div>
      <h1 class="auth-title"><span class="neon-text">Create Account</span></h1>
      <p class="auth-subtitle">Join SOUND Group and start your music journey</p>
    </div>

    <?php if ($success): ?>
      <div class="alert-neon success mb-4"><i class="bi bi-check-circle me-2"></i><?= $success ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
      <div class="alert-neon error mb-4"><?php foreach ($errors as $e): ?><div>⚠ <?= e($e) ?></div><?php endforeach; ?></div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST" id="register-form" novalidate>
      <div class="row g-4">
        <div class="col-md-6">
          <label class="form-label">Full Name *</label>
          <input type="text" class="form-control" name="full_name" value="<?= e($_POST['full_name'] ?? '') ?>" required placeholder="John Doe">
        </div>
        <div class="col-md-6">
          <label class="form-label">Phone Number *</label>
          <input type="tel" class="form-control" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" required placeholder="+1-555-0100">
        </div>
        <div class="col-12">
          <label class="form-label">Address *</label>
          <input type="text" class="form-control" name="address" value="<?= e($_POST['address'] ?? '') ?>" required placeholder="123 Main St, City, State">
        </div>
        <div class="col-md-6">
          <label class="form-label">Email Address *</label>
          <input type="email" class="form-control" name="email" value="<?= e($_POST['email'] ?? '') ?>" required placeholder="john@example.com">
        </div>
        <div class="col-md-6">
          <label class="form-label">Username *</label>
          <input type="text" class="form-control" name="username" value="<?= e($_POST['username'] ?? '') ?>" required placeholder="johnDoe123">
          <small style="color:#64748B">Letters, numbers, underscore only</small>
        </div>
        <div class="col-md-6">
          <label class="form-label">Password *</label>
          <input type="password" class="form-control" name="password" id="password" required placeholder="Min 8 chars">
          <div class="strength-bar mt-1"><div class="strength-fill" id="strength-fill"></div></div>
          <small id="strength-text" style="color:#64748B;font-size:.78rem"></small>
        </div>
        <div class="col-md-6">
          <label class="form-label">Confirm Password *</label>
          <input type="password" class="form-control" name="confirm_password" id="confirm_password" required placeholder="Repeat password">
          <small id="match-text" style="font-size:.78rem"></small>
        </div>
        <div class="col-12">
          <button type="submit" class="btn-neon w-100" style="padding:14px"><span><i class="bi bi-person-check me-2"></i>Create Account</span></button>
        </div>
      </div>
    </form>

    <p class="text-center mt-4" style="color:#64748B">
      Already have an account? <a href="<?= SITE_URL ?>/login.php" style="color:#8B5CF6">Login</a>
    </p>
    <?php endif; ?>
  </div>
</div>

<script>
const pwInput = document.getElementById('password');
const fillEl  = document.getElementById('strength-fill');
const textEl  = document.getElementById('strength-text');
const confEl  = document.getElementById('confirm_password');
const matchEl = document.getElementById('match-text');

if (pwInput) {
  pwInput.addEventListener('input', function() {
    const val = this.value;
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
      {width:'25%', color:'#EF4444', text:'Weak'},
      {width:'50%', color:'#F59E0B', text:'Fair'},
      {width:'75%', color:'#06B6D4', text:'Good'},
      {width:'100%',color:'#10B981', text:'Strong'},
    ];
    const lvl = levels[Math.min(score-1, 3)] || {width:'0%',color:'#64748B',text:''};
    fillEl.style.width = val ? lvl.width : '0%';
    fillEl.style.background = lvl.color;
    textEl.textContent = val ? lvl.text : '';
    textEl.style.color = lvl.color;
  });
}

if (confEl) {
  confEl.addEventListener('input', function() {
    if (this.value === pwInput.value) {
      matchEl.textContent = '✓ Passwords match';
      matchEl.style.color = '#10B981';
    } else {
      matchEl.textContent = '✗ Passwords do not match';
      matchEl.style.color = '#EF4444';
    }
  });
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
