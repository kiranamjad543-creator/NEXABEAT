<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$id     = (int)($_GET['id'] ?? 0);
$album  = $pdo->prepare("SELECT al.*,a.name as artist_name,a.id as artist_id,y.year FROM albums al LEFT JOIN artists a ON al.artist_id=a.id LEFT JOIN years y ON al.year_id=y.id WHERE al.id=?");
$album->execute([$id]);
$album  = $album->fetch();
if (!$album) { header('Location: ' . SITE_URL . '/albums.php'); exit; }

$pageTitle = $album['title'];

$songs = $pdo->prepare("SELECT m.*,a.name as artist_name,g.name as genre_name,l.name as language_name FROM music m LEFT JOIN artists a ON m.artist_id=a.id LEFT JOIN genres g ON m.genre_id=g.id LEFT JOIN languages l ON m.language_id=l.id WHERE m.album_id=? AND m.status=1 ORDER BY m.id");
$songs->execute([$id]);
$songs = $songs->fetchAll();

$videos = $pdo->prepare("SELECT v.*,a.name as artist_name FROM videos v LEFT JOIN artists a ON v.artist_id=a.id WHERE v.album_id=? AND v.status=1 ORDER BY v.id");
$videos->execute([$id]);
$videos = $videos->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <nav aria-label="breadcrumb" class="mb-4"><ol class="breadcrumb" style="background:none;font-size:.85rem">
    <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/" style="color:#8B5CF6">Home</a></li>
    <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/albums.php" style="color:#8B5CF6">Albums</a></li>
    <li class="breadcrumb-item active" style="color:#64748B"><?= e($album['title']) ?></li>
  </ol></nav>

  <div class="row g-5 mb-5">
    <div class="col-md-3">
      <img src="<?= getMediaThumbnail($album['cover']) ?>" alt="<?= e($album['title']) ?>"
        style="width:100%;border-radius:16px;box-shadow:0 20px 60px rgba(139,92,246,.4);border:2px solid rgba(139,92,246,.3)" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
    </div>
    <div class="col-md-9 d-flex flex-column justify-content-center">
      <div style="color:#8B5CF6;font-size:.8rem;letter-spacing:2px;text-transform:uppercase;margin-bottom:8px">ALBUM</div>
      <h1 style="font-family:'Orbitron',sans-serif;font-size:2.5rem;font-weight:900;margin-bottom:12px"><?= e($album['title']) ?></h1>
      <p style="color:#94A3B8;margin-bottom:16px">
        <a href="<?= SITE_URL ?>/artist-detail.php?id=<?= $album['artist_id'] ?>" style="color:#8B5CF6;text-decoration:none;font-weight:600"><?= e($album['artist_name']) ?></a>
        <?php if ($album['year']): ?> · <span style="color:#64748B"><?= e($album['year']) ?></span><?php endif; ?>
      </p>
      <div class="d-flex gap-3">
        <span class="stat-chip"><i class="bi bi-music-note"></i> <?= count($songs) ?> songs</span>
        <span class="stat-chip"><i class="bi bi-play-circle"></i> <?= count($videos) ?> videos</span>
      </div>
      <?php if ($album['description']): ?>
      <p style="color:#64748B;margin-top:16px;font-size:.95rem;line-height:1.7"><?= e($album['description']) ?></p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Songs Table -->
  <?php if ($songs): ?>
  <h3 style="font-family:'Orbitron',sans-serif;font-size:1.1rem;color:#8B5CF6;margin-bottom:20px"><i class="bi bi-music-note me-2"></i>Songs</h3>
  <div class="glass-card p-3 mb-5">
    <table class="neon-table w-100">
      <thead><tr>
        <th>#</th><th>Title</th><th>Genre</th><th>Language</th><th>Duration</th><th>Actions</th>
      </tr></thead>
      <tbody>
        <?php foreach ($songs as $i => $s): ?>
        <tr>
          <td style="color:#64748B;width:40px"><?= $i+1 ?></td>
          <td>
            <div class="d-flex align-items-center gap-3">
              <img src="<?= getMediaThumbnail($s['thumbnail']) ?>" alt="" style="width:40px;height:40px;border-radius:8px;object-fit:cover" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
              <div>
                <a href="<?= SITE_URL ?>/music-detail.php?id=<?= $s['id'] ?>" style="color:#F8FAFC;font-weight:600;text-decoration:none"><?= e($s['title']) ?></a>
                <div style="font-size:.8rem;color:#64748B"><?= e($s['artist_name']) ?></div>
              </div>
            </div>
          </td>
          <td><?php if ($s['genre_name']): ?><span class="badge-genre"><?= e($s['genre_name']) ?></span><?php endif; ?></td>
          <td><?php if ($s['language_name']): ?><span class="badge-lang"><?= e($s['language_name']) ?></span><?php endif; ?></td>
          <td style="color:#64748B"><?= e($s['duration'] ?? '—') ?></td>
          <td>
            <div class="d-flex gap-2">
              <a href="<?= SITE_URL ?>/music-detail.php?id=<?= $s['id'] ?>" class="btn-icon" title="Play" style="width:32px;height:32px;text-decoration:none"><i class="bi bi-play-fill" style="font-size:.8rem"></i></a>
              <a href="<?= SITE_URL ?>/download.php?type=music&id=<?= $s['id'] ?>" class="btn-icon" title="Download" style="width:32px;height:32px;text-decoration:none"><i class="bi bi-download" style="font-size:.8rem"></i></a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

  <!-- Videos -->
  <?php if ($videos): ?>
  <h3 style="font-family:'Orbitron',sans-serif;font-size:1.1rem;color:#EC4899;margin-bottom:20px"><i class="bi bi-play-circle me-2"></i>Videos</h3>
  <div class="row g-4">
    <?php foreach ($videos as $v): ?>
    <div class="col-md-4">
      <div class="glass-card media-card video-card">
        <div class="card-img-wrap">
          <img src="<?= getMediaThumbnail($v['thumbnail']) ?>" alt="<?= e($v['title']) ?>" loading="lazy" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
          <a href="<?= SITE_URL ?>/video-detail.php?id=<?= $v['id'] ?>" class="card-play-btn" style="text-decoration:none"><i class="bi bi-play-fill" style="margin-left:3px"></i></a>
        </div>
        <div class="card-body">
          <a href="<?= SITE_URL ?>/video-detail.php?id=<?= $v['id'] ?>" class="text-decoration-none">
            <div class="card-title"><?= e($v['title']) ?></div>
          </a>
          <div class="card-subtitle"><?= e($v['artist_name']) ?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
