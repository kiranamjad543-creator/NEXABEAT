<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Music';
$perPage   = 12;
$page      = max(1, (int)($_GET['page'] ?? 1));
$offset    = ($page - 1) * $perPage;

// Filters
$where  = ["m.status = 1"];
$params = [];

if (!empty($_GET['artist'])) { $where[] = "m.artist_id = ?"; $params[] = (int)$_GET['artist']; }
if (!empty($_GET['album']))  { $where[] = "m.album_id = ?";  $params[] = (int)$_GET['album']; }
if (!empty($_GET['genre']))  { $where[] = "m.genre_id = ?";  $params[] = (int)$_GET['genre']; }
if (!empty($_GET['lang']))   { $where[] = "m.language_id = ?"; $params[] = (int)$_GET['lang']; }
if (!empty($_GET['year']))   { $where[] = "m.year_id = ?";   $params[] = (int)$_GET['year']; }
if (!empty($_GET['q']))      { $where[] = "(m.title LIKE ? OR a.name LIKE ?)"; $q = '%'.clean($_GET['q']).'%'; $params[] = $q; $params[] = $q; }

$whereSQL = 'WHERE ' . implode(' AND ', $where);

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM music m LEFT JOIN artists a ON m.artist_id=a.id $whereSQL");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();

$params[] = $perPage; $params[] = $offset;
$stmt = $pdo->prepare("
    SELECT m.*, a.name as artist_name, g.name as genre_name, l.name as language_name, y.year, al.title as album_title
    FROM music m
    LEFT JOIN artists a ON m.artist_id=a.id
    LEFT JOIN genres g ON m.genre_id=g.id
    LEFT JOIN languages l ON m.language_id=l.id
    LEFT JOIN years y ON m.year_id=y.id
    LEFT JOIN albums al ON m.album_id=al.id
    $whereSQL ORDER BY m.created_at DESC LIMIT ? OFFSET ?
");
$stmt->execute($params);
$songs = $stmt->fetchAll();

// Filter options
$artists   = $pdo->query("SELECT id,name FROM artists ORDER BY name")->fetchAll();
$genres    = $pdo->query("SELECT id,name FROM genres ORDER BY name")->fetchAll();
$languages = $pdo->query("SELECT id,name FROM languages ORDER BY name")->fetchAll();
$years     = $pdo->query("SELECT id,year FROM years ORDER BY year DESC")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="section-title"><span class="neon-text">Music</span> Library</h1>
      <div class="section-line"></div>
    </div>
    <span style="color:#64748B;font-size:.9rem"><?= number_format($total) ?> songs</span>
  </div>

  <!-- Filters -->
  <div class="glass-card p-4 mb-5">
    <form method="GET" class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label">Search</label>
        <input type="text" class="form-control" name="q" placeholder="Song title, artist..." value="<?= e($_GET['q'] ?? '') ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Artist</label>
        <select name="artist" class="form-select">
          <option value="">All Artists</option>
          <?php foreach ($artists as $a): ?><option value="<?= $a['id'] ?>" <?= (($_GET['artist'] ?? '') == $a['id']) ? 'selected' : '' ?>><?= e($a['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Genre</label>
        <select name="genre" class="form-select">
          <option value="">All Genres</option>
          <?php foreach ($genres as $g): ?><option value="<?= $g['id'] ?>" <?= (($_GET['genre'] ?? '') == $g['id']) ? 'selected' : '' ?>><?= e($g['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Language</label>
        <select name="lang" class="form-select">
          <option value="">All Languages</option>
          <?php foreach ($languages as $l): ?><option value="<?= $l['id'] ?>" <?= (($_GET['lang'] ?? '') == $l['id']) ? 'selected' : '' ?>><?= e($l['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Year</label>
        <select name="year" class="form-select">
          <option value="">All Years</option>
          <?php foreach ($years as $y): ?><option value="<?= $y['id'] ?>" <?= (($_GET['year'] ?? '') == $y['id']) ? 'selected' : '' ?>><?= e($y['year']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-1">
        <button type="submit" class="btn-neon w-100"><span><i class="bi bi-search"></i></span></button>
      </div>
    </form>
  </div>

  <!-- Music Grid -->
  <?php if (empty($songs)): ?>
    <div class="text-center py-5" style="color:#64748B">
      <i class="bi bi-music-note-list" style="font-size:3rem;color:#8B5CF6;opacity:.3"></i>
      <p class="mt-3">No songs found matching your criteria.</p>
      <a href="<?= SITE_URL ?>/music.php" class="btn-neon-outline mt-2">Clear Filters</a>
    </div>
  <?php else: ?>
  <div class="row g-4">
    <?php foreach ($songs as $song): ?>
    <div class="col-xl-3 col-lg-4 col-md-6">
      <div class="glass-card media-card h-100">
        <?php if ($song['is_latest']): ?><div class="badge-new">NEW</div><?php endif; ?>
        <div class="card-img-wrap">
          <img src="<?= getMediaThumbnail($song['thumbnail']) ?>" alt="<?= e($song['title']) ?>" loading="lazy" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
          <a href="<?= SITE_URL ?>/music-detail.php?id=<?= $song['id'] ?>" class="card-play-btn" style="text-decoration:none">
            <i class="bi bi-play-fill" style="margin-left:3px"></i>
          </a>
          <div class="card-overlay">
            <div class="d-flex gap-2">
              <button class="btn-icon btn-favorite <?= isFavorite($pdo, $_SESSION['user_id'] ?? null, 'music', $song['id']) ? 'active' : '' ?>"
                data-type="music" data-id="<?= $song['id'] ?>" data-fav title="Favorite">
                <i class="bi bi-heart-fill"></i>
              </button>
              <a href="<?= SITE_URL ?>/download.php?type=music&id=<?= $song['id'] ?>" class="btn-icon" title="Download">
                <i class="bi bi-download"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="card-body">
          <a href="<?= SITE_URL ?>/music-detail.php?id=<?= $song['id'] ?>" class="text-decoration-none">
            <div class="card-title"><?= e($song['title']) ?></div>
          </a>
          <div class="card-subtitle"><?= e($song['artist_name']) ?> <?php if ($song['year']): ?>· <?= e($song['year']) ?><?php endif; ?></div>
          <div class="card-meta mt-2">
            <?php if ($song['genre_name']): ?><span class="badge-genre"><?= e($song['genre_name']) ?></span><?php endif; ?>
            <?php if ($song['language_name']): ?><span class="badge-lang"><?= e($song['language_name']) ?></span><?php endif; ?>
          </div>
          <div class="d-flex justify-content-between mt-2">
            <span class="stat-chip"><i class="bi bi-headphones"></i> <?= formatCount($song['play_count']) ?></span>
            <span class="stat-chip"><i class="bi bi-download"></i> <?= formatCount($song['download_count']) ?></span>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Pagination -->
  <div class="mt-5">
    <?php
    $qParams = $_GET; unset($qParams['page']);
    $baseUrl = '?' . http_build_query($qParams);
    echo getPagination($total, $page, $perPage, $baseUrl);
    ?>
  </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
