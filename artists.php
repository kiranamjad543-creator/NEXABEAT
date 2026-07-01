<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Artists';
$artists   = $pdo->query("
    SELECT a.*,
           (SELECT COUNT(*) FROM music WHERE artist_id=a.id AND status=1) as music_count,
           (SELECT COUNT(*) FROM videos WHERE artist_id=a.id AND status=1) as video_count,
           (SELECT COUNT(*) FROM albums WHERE artist_id=a.id) as album_count
    FROM artists a ORDER BY a.name
")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <h1 class="section-title"><span class="neon-text">Artists</span></h1>
  <div class="section-line"></div>
  <div class="row g-4">
    <?php foreach ($artists as $a): ?>
    <div class="col-xl-3 col-lg-4 col-md-6">
      <a href="<?= SITE_URL ?>/artist-detail.php?id=<?= $a['id'] ?>" class="text-decoration-none">
        <div class="glass-card p-4 text-center h-100">
          <img src="<?= getMediaThumbnail($a['photo'], 'artists') ?>" alt="<?= e($a['name']) ?>"
            style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:3px solid rgba(139,92,246,.4);box-shadow:0 0 20px rgba(139,92,246,.3);margin-bottom:16px"
            onerror="this.src='<?= SITE_URL ?>/assets/images/default-artist.jpg'">
          <h5 style="font-weight:700;color:#F8FAFC;margin-bottom:4px"><?= e($a['name']) ?></h5>
          <?php if ($a['country']): ?><p style="color:#64748B;font-size:.85rem;margin-bottom:12px"><?= e($a['country']) ?></p><?php endif; ?>
          <div class="d-flex justify-content-center gap-3">
            <span class="stat-chip"><i class="bi bi-music-note"></i> <?= $a['music_count'] ?></span>
            <span class="stat-chip"><i class="bi bi-play-circle"></i> <?= $a['video_count'] ?></span>
            <span class="stat-chip"><i class="bi bi-collection"></i> <?= $a['album_count'] ?></span>
          </div>
        </div>
      </a>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
