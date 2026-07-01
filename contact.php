<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Contact Us';

$success = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = clean($_POST['name'] ?? '');
    $email   = clean($_POST['email'] ?? '');
    $subject = clean($_POST['subject'] ?? '');
    $message = clean($_POST['message'] ?? '');

    if (strlen($name) < 2)           $errors[] = 'Name must be at least 2 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (strlen($subject) < 3)        $errors[] = 'Subject required.';
    if (strlen($message) < 10)       $errors[] = 'Message must be at least 10 characters.';

    if (empty($errors)) {
        // In production, use mail() or PHPMailer
        $success = 'Thank you! Your message has been received. We\'ll respond within 24 hours.';
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <div class="text-center mb-5">
    <h1 class="section-title"><span class="neon-text">Contact</span> Us</h1>
    <div class="section-line mx-auto"></div>
    <p style="color:#64748B"><?= e(getSetting($pdo, 'contact_text', 'Get in touch with our team.')) ?></p>
  </div>

  <div class="row g-5 justify-content-center">
    <div class="col-lg-7">
      <?php if ($success): ?>
        <div class="alert-neon success mb-4"><i class="bi bi-check-circle me-2"></i><?= e($success) ?></div>
      <?php endif; ?>
      <?php if ($errors): ?>
        <div class="alert-neon error mb-4"><?php foreach ($errors as $err): ?><div>⚠ <?= e($err) ?></div><?php endforeach; ?></div>
      <?php endif; ?>

      <div class="glass-card p-5">
        <form method="POST">
          <div class="row g-4">
            <div class="col-md-6">
              <label class="form-label">Full Name</label>
              <input type="text" class="form-control" name="name" value="<?= e($_POST['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email Address</label>
              <input type="email" class="form-control" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label">Subject</label>
              <input type="text" class="form-control" name="subject" value="<?= e($_POST['subject'] ?? '') ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label">Message</label>
              <textarea class="form-control" name="message" rows="5" required><?= e($_POST['message'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn-neon w-100"><span><i class="bi bi-send me-2"></i>Send Message</span></button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="glass-card p-4 mb-4">
        <h5 style="font-family:'Orbitron',sans-serif;font-size:.9rem;color:#8B5CF6;margin-bottom:20px">GET IN TOUCH</h5>
        <?php
        $info = [
            ['bi-envelope', getSetting($pdo, 'site_email', 'info@soundgroup.com'), '#8B5CF6'],
            ['bi-telephone', getSetting($pdo, 'site_phone', '+1-800-SOUND'), '#EC4899'],
            ['bi-geo-alt', getSetting($pdo, 'site_address', '123 Neon Ave, Cyberpunk City'), '#06B6D4'],
        ];
        foreach ($info as [$icon, $text, $color]): ?>
        <div class="d-flex gap-3 mb-4">
          <div style="width:44px;height:44px;border-radius:50%;background:<?= $color ?>20;border:1px solid <?= $color ?>40;display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="bi <?= $icon ?>" style="color:<?= $color ?>"></i>
          </div>
          <div style="color:#94A3B8;font-size:.9rem;padding-top:10px"><?= e($text) ?></div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="glass-card p-4">
        <h5 style="font-family:'Orbitron',sans-serif;font-size:.9rem;color:#8B5CF6;margin-bottom:16px">FOLLOW US</h5>
        <div class="d-flex gap-3 flex-wrap">
          <a href="<?= e(getSetting($pdo,'facebook_url','#')) ?>" class="social-btn"><i class="bi bi-facebook"></i></a>
          <a href="<?= e(getSetting($pdo,'twitter_url','#')) ?>" class="social-btn"><i class="bi bi-twitter-x"></i></a>
          <a href="<?= e(getSetting($pdo,'instagram_url','#')) ?>" class="social-btn"><i class="bi bi-instagram"></i></a>
          <a href="<?= e(getSetting($pdo,'youtube_url','#')) ?>" class="social-btn"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
