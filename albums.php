<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Albums';
$albums = $pdo->query("
    SELECT al.*, a.name as artist_name, y.year,
           (SELECT COUNT(*) FROM music WHERE album_id=al.id AND status=1) +
           (SELECT COUNT(*) FROM videos WHERE album_id=al.id AND status=1) as track_count
    FROM albums al
    LEFT JOIN artists a ON al.artist_id=a.id
    LEFT JOIN years y ON al.year_id=y.id
    ORDER BY al.created_at DESC
")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <h1 class="section-title"><span class="neon-text">Albums</span></h1>
  <div class="section-line"></div>
  <div class="row g-4">
    <?php foreach ($albums as $al): ?>
    <div class="col-xl-3 col-lg-4 col-md-6">
      <a href="<?= SITE_URL ?>/album-detail.php?id=<?= $al['id'] ?>" class="text-decoration-none">
        <div class="glass-card album-card p-0 h-100">
          <div style="overflow:hidden;border-radius:16px 16px 0 0">
            <img src="<?= getMediaThumbnail($al['cover']) ?>" alt="<?= e($al['title']) ?>" class="album-cover" loading="lazy" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
          </div>
          <div class="card-body">
            <div class="card-title"><?= e($al['title']) ?></div>
            <div class="card-subtitle"><?= e($al['artist_name']) ?> <?php if ($al['year']): ?>· <?= e($al['year']) ?><?php endif; ?></div>
            <div class="d-flex justify-content-between mt-2">
              <span class="stat-chip"><i class="bi bi-collection"></i> <?= $al['track_count'] ?> tracks</span>
            </div>
          </div>
        </div>
      </a>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
