<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Languages';
$languages = $pdo->query("
    SELECT l.*,
           (SELECT COUNT(*) FROM music WHERE language_id=l.id AND status=1) as music_count,
           (SELECT COUNT(*) FROM videos WHERE language_id=l.id AND status=1) as video_count
    FROM languages l ORDER BY l.name
")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <h1 class="section-title"><span class="neon-text">Languages</span></h1>
  <div class="section-line"></div>
  <div class="row g-4">
    <?php foreach ($languages as $l): ?>
    <div class="col-xl-3 col-lg-4 col-md-6">
      <a href="<?= SITE_URL ?>/language-detail.php?id=<?= $l['id'] ?>" class="text-decoration-none">
        <div class="glass-card p-5 text-center h-100">
          <div style="font-size:3rem;margin-bottom:12px"><?= e($l['flag']) ?></div>
          <h4 style="color:#F8FAFC;font-weight:700;margin-bottom:4px"><?= e($l['name']) ?></h4>
          <p style="color:#64748B;font-size:.85rem;margin-bottom:12px"><?= strtoupper(e($l['code'])) ?></p>
          <div class="d-flex justify-content-center gap-3">
            <span class="stat-chip"><i class="bi bi-music-note"></i> <?= $l['music_count'] ?></span>
            <span class="stat-chip"><i class="bi bi-play-circle"></i> <?= $l['video_count'] ?></span>
          </div>
        </div>
      </a>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
