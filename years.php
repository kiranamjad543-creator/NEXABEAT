<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Years';
$years = $pdo->query("
    SELECT y.*,
           (SELECT COUNT(*) FROM music WHERE year_id=y.id AND status=1) as music_count,
           (SELECT COUNT(*) FROM videos WHERE year_id=y.id AND status=1) as video_count
    FROM years y ORDER BY y.year DESC
")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <h1 class="section-title"><span class="neon-text">Browse by Year</span></h1>
  <div class="section-line"></div>
  <div class="row g-4">
    <?php foreach ($years as $y): ?>
    <div class="col-xl-2 col-lg-3 col-md-4 col-6">
      <a href="<?= SITE_URL ?>/search.php?year=<?= $y['id'] ?>" class="text-decoration-none">
        <div class="glass-card p-4 text-center h-100">
          <div style="font-family:'Orbitron',sans-serif;font-size:2rem;font-weight:900;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:8px">
            <?= e($y['year']) ?>
          </div>
          <div class="d-flex justify-content-center gap-2 flex-wrap">
            <span class="stat-chip"><i class="bi bi-music-note"></i> <?= $y['music_count'] ?></span>
            <span class="stat-chip"><i class="bi bi-play-circle"></i> <?= $y['video_count'] ?></span>
          </div>
        </div>
      </a>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
