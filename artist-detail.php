<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$id     = (int)($_GET['id'] ?? 0);
$stmt   = $pdo->prepare("SELECT * FROM artists WHERE id=?");
$stmt->execute([$id]);
$artist = $stmt->fetch();
if (!$artist) { header('Location: ' . SITE_URL . '/artists.php'); exit; }

$pageTitle = $artist['name'];

$songs = $pdo->prepare("SELECT m.*,al.title as album_title,g.name as genre_name,l.name as language_name,y.year FROM music m LEFT JOIN albums al ON m.album_id=al.id LEFT JOIN genres g ON m.genre_id=g.id LEFT JOIN languages l ON m.language_id=l.id LEFT JOIN years y ON m.year_id=y.id WHERE m.artist_id=? AND m.status=1 ORDER BY m.created_at DESC LIMIT 12");
$songs->execute([$id]);
$songs = $songs->fetchAll();

$videos = $pdo->prepare("SELECT v.*,g.name as genre_name FROM videos v LEFT JOIN genres g ON v.genre_id=g.id WHERE v.artist_id=? AND v.status=1 ORDER BY v.created_at DESC LIMIT 6");
$videos->execute([$id]);
$videos = $videos->fetchAll();

$albums = $pdo->prepare("SELECT al.*,y.year FROM albums al LEFT JOIN years y ON al.year_id=y.id WHERE al.artist_id=? ORDER BY al.created_at DESC");
$albums->execute([$id]);
$albums = $albums->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <nav aria-label="breadcrumb" class="mb-4"><ol class="breadcrumb" style="background:none;font-size:.85rem">
    <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/artists.php" style="color:#8B5CF6">Artists</a></li>
    <li class="breadcrumb-item active" style="color:#64748B"><?= e($artist['name']) ?></li>
  </ol></nav>

  <!-- Artist Hero -->
  <div class="glass-card p-5 mb-5" style="position:relative;overflow:hidden">
    <div style="position:absolute;top:-80px;right:-80px;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(139,92,246,.2) 0%,transparent 70%)"></div>
    <div class="row align-items-center g-4">
      <div class="col-md-2">
        <img src="<?= getMediaThumbnail($artist['photo'], 'artists') ?>" alt="<?= e($artist['name']) ?>"
          style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid rgba(139,92,246,.5);box-shadow:0 0 30px rgba(139,92,246,.4)"
          onerror="this.src='<?= SITE_URL ?>/assets/images/default-artist.jpg'">
      </div>
      <div class="col-md-10">
        <div style="color:#8B5CF6;font-size:.8rem;letter-spacing:2px;text-transform:uppercase">ARTIST</div>
        <h1 style="font-family:'Orbitron',sans-serif;font-size:2.5rem;font-weight:900;margin-bottom:8px"><?= e($artist['name']) ?></h1>
        <?php if ($artist['country']): ?><p style="color:#8B5CF6;margin-bottom:8px"><i class="bi bi-geo-alt me-1"></i><?= e($artist['country']) ?></p><?php endif; ?>
        <?php if ($artist['bio']): ?><p style="color:#94A3B8;max-width:600px;line-height:1.7"><?= e($artist['bio']) ?></p><?php endif; ?>
        <div class="d-flex flex-wrap gap-3 mt-3">
          <span class="stat-chip"><i class="bi bi-music-note"></i> <?= count($songs) ?>+ Songs</span>
          <span class="stat-chip"><i class="bi bi-play-circle"></i> <?= count($videos) ?> Videos</span>
          <span class="stat-chip"><i class="bi bi-collection"></i> <?= count($albums) ?> Albums</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Songs -->
  <?php if ($songs): ?>
  <h3 style="font-family:'Orbitron',sans-serif;font-size:1.1rem;color:#8B5CF6;margin-bottom:20px"><i class="bi bi-music-note me-2"></i>Songs</h3>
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
          <a href="<?= SITE_URL ?>/music-detail.php?id=<?= $s['id'] ?>" class="text-decoration-none">
            <div class="card-title"><?= e($s['title']) ?></div>
          </a>
          <div class="card-subtitle"><?= $s['album_title'] ? e($s['album_title']) : '—' ?> <?php if ($s['year']): ?>· <?= e($s['year']) ?><?php endif; ?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- Albums -->
  <?php if ($albums): ?>
  <h3 style="font-family:'Orbitron',sans-serif;font-size:1.1rem;color:#EC4899;margin-bottom:20px"><i class="bi bi-collection me-2"></i>Albums</h3>
  <div class="row g-4 mb-5">
    <?php foreach ($albums as $al): ?>
    <div class="col-md-3">
      <a href="<?= SITE_URL ?>/album-detail.php?id=<?= $al['id'] ?>" class="text-decoration-none">
        <div class="glass-card album-card p-0">
          <div style="overflow:hidden;border-radius:16px 16px 0 0">
            <img src="<?= getMediaThumbnail($al['cover']) ?>" alt="<?= e($al['title']) ?>" class="album-cover" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
          </div>
          <div class="card-body">
            <div class="card-title"><?= e($al['title']) ?></div>
            <?php if ($al['year']): ?><div class="card-subtitle"><?= e($al['year']) ?></div><?php endif; ?>
          </div>
        </div>
      </a>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
