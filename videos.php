<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Videos';
$perPage   = 9;
$page      = max(1, (int)($_GET['page'] ?? 1));
$offset    = ($page - 1) * $perPage;

$where  = ["v.status = 1"];
$params = [];
if (!empty($_GET['artist'])) { $where[] = "v.artist_id = ?"; $params[] = (int)$_GET['artist']; }
if (!empty($_GET['genre']))  { $where[] = "v.genre_id = ?";  $params[] = (int)$_GET['genre']; }
if (!empty($_GET['lang']))   { $where[] = "v.language_id = ?"; $params[] = (int)$_GET['lang']; }
if (!empty($_GET['year']))   { $where[] = "v.year_id = ?";   $params[] = (int)$_GET['year']; }
if (!empty($_GET['q']))      { $where[] = "(v.title LIKE ? OR a.name LIKE ?)"; $q = '%'.clean($_GET['q']).'%'; $params[] = $q; $params[] = $q; }

$whereSQL = 'WHERE ' . implode(' AND ', $where);

$cStmt = $pdo->prepare("SELECT COUNT(*) FROM videos v LEFT JOIN artists a ON v.artist_id=a.id $whereSQL");
$cStmt->execute($params);
$total = $cStmt->fetchColumn();

$params[] = $perPage; $params[] = $offset;
$stmt = $pdo->prepare("
    SELECT v.*, a.name as artist_name, g.name as genre_name, l.name as language_name, y.year
    FROM videos v
    LEFT JOIN artists a ON v.artist_id=a.id
    LEFT JOIN genres g ON v.genre_id=g.id
    LEFT JOIN languages l ON v.language_id=l.id
    LEFT JOIN years y ON v.year_id=y.id
    $whereSQL ORDER BY v.created_at DESC LIMIT ? OFFSET ?
");
$stmt->execute($params);
$videos = $stmt->fetchAll();

$artists   = $pdo->query("SELECT id,name FROM artists ORDER BY name")->fetchAll();
$genres    = $pdo->query("SELECT id,name FROM genres ORDER BY name")->fetchAll();
$languages = $pdo->query("SELECT id,name FROM languages ORDER BY name")->fetchAll();
$years     = $pdo->query("SELECT id,year FROM years ORDER BY year DESC")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="section-title"><span class="neon-text">Video</span> Gallery</h1>
      <div class="section-line" style="background:linear-gradient(135deg,#EC4899,#8B5CF6)"></div>
    </div>
    <span style="color:#64748B;font-size:.9rem"><?= number_format($total) ?> videos</span>
  </div>

  <!-- Filters -->
  <div class="glass-card p-4 mb-5">
    <form method="GET" class="row g-3 align-items-end">
      <div class="col-md-3"><label class="form-label">Search</label>
        <input type="text" class="form-control" name="q" placeholder="Video title, artist..." value="<?= e($_GET['q'] ?? '') ?>">
      </div>
      <div class="col-md-2"><label class="form-label">Artist</label>
        <select name="artist" class="form-select"><option value="">All Artists</option>
          <?php foreach ($artists as $a): ?><option value="<?= $a['id'] ?>" <?= (($_GET['artist'] ?? '') == $a['id']) ? 'selected' : '' ?>><?= e($a['name']) ?></option><?php endforeach; ?>
        </select></div>
      <div class="col-md-2"><label class="form-label">Genre</label>
        <select name="genre" class="form-select"><option value="">All Genres</option>
          <?php foreach ($genres as $g): ?><option value="<?= $g['id'] ?>" <?= (($_GET['genre'] ?? '') == $g['id']) ? 'selected' : '' ?>><?= e($g['name']) ?></option><?php endforeach; ?>
        </select></div>
      <div class="col-md-2"><label class="form-label">Language</label>
        <select name="lang" class="form-select"><option value="">All Languages</option>
          <?php foreach ($languages as $l): ?><option value="<?= $l['id'] ?>" <?= (($_GET['lang'] ?? '') == $l['id']) ? 'selected' : '' ?>><?= e($l['name']) ?></option><?php endforeach; ?>
        </select></div>
      <div class="col-md-2"><label class="form-label">Year</label>
        <select name="year" class="form-select"><option value="">All Years</option>
          <?php foreach ($years as $y): ?><option value="<?= $y['id'] ?>" <?= (($_GET['year'] ?? '') == $y['id']) ? 'selected' : '' ?>><?= e($y['year']) ?></option><?php endforeach; ?>
        </select></div>
      <div class="col-md-1"><button type="submit" class="btn-neon w-100"><span><i class="bi bi-search"></i></span></button></div>
    </form>
  </div>

  <?php if (empty($videos)): ?>
    <div class="text-center py-5" style="color:#64748B">
      <i class="bi bi-camera-video" style="font-size:3rem;color:#EC4899;opacity:.3"></i>
      <p class="mt-3">No videos found.</p>
    </div>
  <?php else: ?>
  <div class="row g-4">
    <?php foreach ($videos as $v): ?>
    <div class="col-lg-4 col-md-6">
      <div class="glass-card media-card video-card h-100">
        <?php if ($v['is_latest']): ?><div class="badge-new">NEW</div><?php endif; ?>
        <div class="card-img-wrap">
          <img src="<?= getMediaThumbnail($v['thumbnail']) ?>" alt="<?= e($v['title']) ?>" loading="lazy" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
          <a href="<?= SITE_URL ?>/video-detail.php?id=<?= $v['id'] ?>" class="card-play-btn" style="text-decoration:none">
            <i class="bi bi-play-fill" style="margin-left:3px"></i>
          </a>
          <?php if ($v['duration']): ?>
          <span style="position:absolute;bottom:8px;right:8px;background:rgba(0,0,0,.8);color:#fff;font-size:.75rem;padding:2px 8px;border-radius:4px"><?= e($v['duration']) ?></span>
          <?php endif; ?>
          <div class="card-overlay">
            <div class="d-flex gap-2">
              <button class="btn-icon btn-favorite <?= isFavorite($pdo, $_SESSION['user_id'] ?? null, 'video', $v['id']) ? 'active' : '' ?>"
                data-type="video" data-id="<?= $v['id'] ?>" data-fav><i class="bi bi-heart-fill"></i></button>
              <a href="<?= SITE_URL ?>/download.php?type=video&id=<?= $v['id'] ?>" class="btn-icon"><i class="bi bi-download"></i></a>
            </div>
          </div>
        </div>
        <div class="card-body">
          <a href="<?= SITE_URL ?>/video-detail.php?id=<?= $v['id'] ?>" class="text-decoration-none">
            <div class="card-title"><?= e($v['title']) ?></div>
          </a>
          <div class="card-subtitle"><?= e($v['artist_name']) ?> <?php if ($v['year']): ?>· <?= e($v['year']) ?><?php endif; ?></div>
          <div class="card-meta mt-2">
            <?php if ($v['genre_name']): ?><span class="badge-genre"><?= e($v['genre_name']) ?></span><?php endif; ?>
            <?php if ($v['language_name']): ?><span class="badge-lang"><?= e($v['language_name']) ?></span><?php endif; ?>
          </div>
          <div class="d-flex justify-content-between mt-2">
            <span class="stat-chip"><i class="bi bi-eye"></i> <?= formatCount($v['view_count']) ?></span>
            <span class="stat-chip"><i class="bi bi-download"></i> <?= formatCount($v['download_count']) ?></span>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="mt-5">
    <?php $qParams = $_GET; unset($qParams['page']); echo getPagination($total, $page, $perPage, '?' . http_build_query($qParams)); ?>
  </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
