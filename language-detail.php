<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$id   = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM languages WHERE id=?");
$stmt->execute([$id]);
$lang = $stmt->fetch();
if (!$lang) { header('Location: ' . SITE_URL . '/languages.php'); exit; }

$pageTitle = $lang['name'] . ' Music & Videos';

$songs = $pdo->prepare("SELECT m.*,a.name as artist_name,g.name as genre_name,y.year FROM music m LEFT JOIN artists a ON m.artist_id=a.id LEFT JOIN genres g ON m.genre_id=g.id LEFT JOIN years y ON m.year_id=y.id WHERE m.language_id=? AND m.status=1 ORDER BY m.created_at DESC");
$songs->execute([$id]);
$songs = $songs->fetchAll();

$videos = $pdo->prepare("SELECT v.*,a.name as artist_name FROM videos v LEFT JOIN artists a ON v.artist_id=a.id WHERE v.language_id=? AND v.status=1 ORDER BY v.created_at DESC");
$videos->execute([$id]);
$videos = $videos->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <div class="d-flex align-items-center gap-4 mb-4">
    <div style="font-size:4rem"><?= e($lang['flag']) ?></div>
    <div>
      <h1 style="font-family:'Orbitron',sans-serif;font-size:2rem;margin-bottom:4px"><span class="neon-text"><?= e($lang['name']) ?></span></h1>
      <p style="color:#64748B"><?= count($songs) ?> songs · <?= count($videos) ?> videos</p>
    </div>
  </div>
  <hr class="neon-divider">

  <?php if ($songs): ?>
  <h3 style="font-family:'Orbitron',sans-serif;font-size:1rem;color:#8B5CF6;margin-bottom:20px"><i class="bi bi-music-note me-2"></i>Songs</h3>
  <div class="row g-4 mb-5">
    <?php foreach ($songs as $s): ?>
    <div class="col-xl-3 col-lg-4 col-md-6">
      <div class="glass-card media-card">
        <?php if ($s['is_latest']): ?><div class="badge-new">NEW</div><?php endif; ?>
        <div class="card-img-wrap">
          <img src="<?= getMediaThumbnail($s['thumbnail']) ?>" alt="<?= e($s['title']) ?>" loading="lazy" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
          <a href="<?= SITE_URL ?>/music-detail.php?id=<?= $s['id'] ?>" class="card-play-btn" style="text-decoration:none"><i class="bi bi-play-fill" style="margin-left:3px"></i></a>
        </div>
        <div class="card-body">
          <a href="<?= SITE_URL ?>/music-detail.php?id=<?= $s['id'] ?>" class="text-decoration-none"><div class="card-title"><?= e($s['title']) ?></div></a>
          <div class="card-subtitle"><?= e($s['artist_name']) ?></div>
          <?php if ($s['genre_name']): ?><div class="mt-2"><span class="badge-genre"><?= e($s['genre_name']) ?></span></div><?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if ($videos): ?>
  <h3 style="font-family:'Orbitron',sans-serif;font-size:1rem;color:#EC4899;margin-bottom:20px"><i class="bi bi-play-circle me-2"></i>Videos</h3>
  <div class="row g-4">
    <?php foreach ($videos as $v): ?>
    <div class="col-lg-4 col-md-6">
      <div class="glass-card media-card video-card">
        <div class="card-img-wrap">
          <img src="<?= getMediaThumbnail($v['thumbnail']) ?>" alt="<?= e($v['title']) ?>" loading="lazy" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
          <a href="<?= SITE_URL ?>/video-detail.php?id=<?= $v['id'] ?>" class="card-play-btn" style="text-decoration:none"><i class="bi bi-play-fill" style="margin-left:3px"></i></a>
        </div>
        <div class="card-body">
          <a href="<?= SITE_URL ?>/video-detail.php?id=<?= $v['id'] ?>" class="text-decoration-none"><div class="card-title"><?= e($v['title']) ?></div></a>
          <div class="card-subtitle"><?= e($v['artist_name']) ?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
