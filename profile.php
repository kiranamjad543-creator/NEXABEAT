<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$user      = getCurrentUser($pdo);
$pageTitle = 'My Profile';
$errors    = [];
$success   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName  = clean($_POST['full_name'] ?? '');
    $address   = clean($_POST['address'] ?? '');
    $phone     = clean($_POST['phone'] ?? '');
    $email     = strtolower(clean($_POST['email'] ?? ''));
    $curPass   = $_POST['current_password'] ?? '';
    $newPass   = $_POST['new_password'] ?? '';
    $confPass  = $_POST['confirm_password'] ?? '';

    if (strlen($fullName) < 2)  $errors[] = 'Full name required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (!preg_match('/^\+?[\d\s\-()]{7,20}$/', $phone)) $errors[] = 'Valid phone required.';

    // Password change
    if ($curPass || $newPass) {
        if (!password_verify($curPass, $user['password'])) $errors[] = 'Current password incorrect.';
        if (strlen($newPass) < 8) $errors[] = 'New password: min 8 chars.';
        if ($newPass !== $confPass) $errors[] = 'Passwords do not match.';
    }

    // Email unique check
    if (!$errors) {
        $chk = $pdo->prepare("SELECT id FROM users WHERE email=? AND id!=?");
        $chk->execute([$email, $user['id']]);
        if ($chk->fetch()) $errors[] = 'Email already in use.';
    }

    if (empty($errors)) {
        if ($curPass && $newPass) {
            $pdo->prepare("UPDATE users SET full_name=?,address=?,phone=?,email=?,password=? WHERE id=?")->execute([$fullName,$address,$phone,$email,password_hash($newPass,PASSWORD_DEFAULT),$user['id']]);
        } else {
            $pdo->prepare("UPDATE users SET full_name=?,address=?,phone=?,email=? WHERE id=?")->execute([$fullName,$address,$phone,$email,$user['id']]);
        }
        $_SESSION['full_name'] = $fullName;
        $success = 'Profile updated successfully!';
        $user    = getCurrentUser($pdo);
    }
}

// User stats
$favCount  = $pdo->prepare("SELECT COUNT(*) FROM favorites WHERE user_id=?"); $favCount->execute([$user['id']]); $favCount = $favCount->fetchColumn();
$revCount  = $pdo->prepare("SELECT COUNT(*) FROM reviews WHERE user_id=?"); $revCount->execute([$user['id']]); $revCount = $revCount->fetchColumn();
$dlCount   = $pdo->prepare("SELECT COUNT(*) FROM downloads WHERE user_id=?"); $dlCount->execute([$user['id']]); $dlCount = $dlCount->fetchColumn();

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <div class="row g-5">
    <!-- Sidebar -->
    <div class="col-lg-4">
      <div class="glass-card p-5 text-center mb-4">
        <div style="width:100px;height:100px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;font-size:2.5rem;font-weight:700;margin:0 auto 16px;box-shadow:0 0 30px rgba(139,92,246,.4)">
          <?= strtoupper(substr($user['full_name'],0,1)) ?>
        </div>
        <h4 style="font-weight:700;margin-bottom:4px"><?= e($user['full_name']) ?></h4>
        <p style="color:#8B5CF6;font-size:.85rem;margin-bottom:4px">@<?= e($user['username']) ?></p>
        <p style="color:#64748B;font-size:.8rem;margin-bottom:20px">Member since <?= date('M Y', strtotime($user['created_at'])) ?></p>
        <div class="glass-card p-1 d-inline-block mb-3" style="font-size:.7rem;color:#10B981">
          <i class="bi bi-shield-check me-1"></i> ID: <?= e($user['userid']) ?>
        </div>
        <div class="d-flex justify-content-around">
          <div class="text-center"><div style="font-family:'Orbitron',sans-serif;font-size:1.4rem;color:#EC4899"><?= $favCount ?></div><div style="color:#64748B;font-size:.78rem">Favorites</div></div>
          <div class="text-center"><div style="font-family:'Orbitron',sans-serif;font-size:1.4rem;color:#8B5CF6"><?= $revCount ?></div><div style="color:#64748B;font-size:.78rem">Reviews</div></div>
          <div class="text-center"><div style="font-family:'Orbitron',sans-serif;font-size:1.4rem;color:#06B6D4"><?= $dlCount ?></div><div style="color:#64748B;font-size:.78rem">Downloads</div></div>
        </div>
      </div>
      <a href="<?= SITE_URL ?>/favorites.php" class="btn-neon w-100 text-center text-decoration-none d-block mb-3"><span><i class="bi bi-heart me-2"></i>My Favorites</span></a>
      <a href="<?= SITE_URL ?>/logout.php" class="btn-neon-outline w-100 text-center text-decoration-none d-block" style="color:#EF4444;border-color:#EF4444">
        <i class="bi bi-box-arrow-right me-2"></i>Logout
      </a>
    </div>

    <!-- Edit Form -->
    <div class="col-lg-8">
      <h2 class="section-title mb-2"><span class="neon-text">Edit</span> Profile</h2>
      <div class="section-line"></div>

      <?php if ($success): ?><div class="alert-neon success mb-4"><i class="bi bi-check-circle me-2"></i><?= e($success) ?></div><?php endif; ?>
      <?php if ($errors): ?><div class="alert-neon error mb-4"><?php foreach ($errors as $er): ?><div>⚠ <?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>

      <div class="glass-card p-5">
        <form method="POST">
          <div class="row g-4">
            <div class="col-md-6">
              <label class="form-label">Full Name</label>
              <input type="text" class="form-control" name="full_name" value="<?= e($user['full_name']) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Phone</label>
              <input type="tel" class="form-control" name="phone" value="<?= e($user['phone']) ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label">Address</label>
              <input type="text" class="form-control" name="address" value="<?= e($user['address']) ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email" value="<?= e($user['email']) ?>" required>
            </div>
            <div class="col-12"><hr class="neon-divider" style="margin:8px 0"></div>
            <div class="col-12"><h6 style="color:#64748B;font-size:.85rem;letter-spacing:1px">CHANGE PASSWORD (optional)</h6></div>
            <div class="col-md-4">
              <label class="form-label">Current Password</label>
              <input type="password" class="form-control" name="current_password" placeholder="Current">
            </div>
            <div class="col-md-4">
              <label class="form-label">New Password</label>
              <input type="password" class="form-control" name="new_password" placeholder="New (min 8)">
            </div>
            <div class="col-md-4">
              <label class="form-label">Confirm New</label>
              <input type="password" class="form-control" name="confirm_password" placeholder="Repeat new">
            </div>
            <div class="col-12">
              <button type="submit" class="btn-neon"><span><i class="bi bi-save me-2"></i>Save Changes</span></button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
