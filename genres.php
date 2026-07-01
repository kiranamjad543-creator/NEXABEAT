<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Genres';
$genres = $pdo->query("
    SELECT g.*,
           (SELECT COUNT(*) FROM music WHERE genre_id=g.id AND status=1) as music_count,
           (SELECT COUNT(*) FROM videos WHERE genre_id=g.id AND status=1) as video_count
    FROM genres g ORDER BY g.name
")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <h1 class="section-title"><span class="neon-text">Genres</span></h1>
  <div class="section-line"></div>
  <div class="row g-4">
    <?php foreach ($genres as $g): ?>
    <div class="col-xl-3 col-lg-4 col-md-6">
      <a href="<?= SITE_URL ?>/genre-detail.php?id=<?= $g['id'] ?>" class="text-decoration-none">
        <div class="glass-card p-5 text-center h-100" style="border-color:<?= e($g['color']) ?>40">
          <div style="width:64px;height:64px;border-radius:50%;background:<?= e($g['color']) ?>20;border:2px solid <?= e($g['color']) ?>50;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:1.8rem">🎵</div>
          <h4 style="color:<?= e($g['color']) ?>;font-weight:700;margin-bottom:8px"><?= e($g['name']) ?></h4>
          <p style="color:#64748B;font-size:.85rem;margin-bottom:12px"><?= e($g['description'] ?? '') ?></p>
          <div class="d-flex justify-content-center gap-3">
            <span class="stat-chip"><i class="bi bi-music-note"></i> <?= $g['music_count'] ?></span>
            <span class="stat-chip"><i class="bi bi-play-circle"></i> <?= $g['video_count'] ?></span>
          </div>
        </div>
      </a>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
