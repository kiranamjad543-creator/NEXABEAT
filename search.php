<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$q      = clean($_GET['q'] ?? '');
$filter = clean($_GET['filter'] ?? 'all');

$musicResults = [];
$videoResults = [];

if ($q || !empty($_GET['artist']) || !empty($_GET['genre']) || !empty($_GET['lang']) || !empty($_GET['year'])) {
    $artistId = (int)($_GET['artist'] ?? 0);
    $genreId  = (int)($_GET['genre'] ?? 0);
    $langId   = (int)($_GET['lang'] ?? 0);
    $yearId   = (int)($_GET['year'] ?? 0);

    // Build WHERE for music
    $mWhere  = ["m.status = 1"];
    $mParams = [];
    if ($q)         { $mWhere[] = "(m.title LIKE ? OR a.name LIKE ? OR al.title LIKE ?)"; $mParams = array_merge($mParams, ["%$q%","%$q%","%$q%"]); }
    if ($artistId)  { $mWhere[] = "m.artist_id = ?"; $mParams[] = $artistId; }
    if ($genreId)   { $mWhere[] = "m.genre_id = ?";  $mParams[] = $genreId; }
    if ($langId)    { $mWhere[] = "m.language_id = ?"; $mParams[] = $langId; }
    if ($yearId)    { $mWhere[] = "m.year_id = ?";   $mParams[] = $yearId; }

    if ($filter === 'all' || $filter === 'music') {
        $mStmt = $pdo->prepare("
            SELECT m.*, a.name as artist_name, g.name as genre_name, l.name as language_name, y.year
            FROM music m
            LEFT JOIN artists a ON m.artist_id=a.id
            LEFT JOIN albums al ON m.album_id=al.id
            LEFT JOIN genres g ON m.genre_id=g.id
            LEFT JOIN languages l ON m.language_id=l.id
            LEFT JOIN years y ON m.year_id=y.id
            WHERE " . implode(' AND ', $mWhere) . " ORDER BY m.created_at DESC LIMIT 24
        ");
        $mStmt->execute($mParams);
        $musicResults = $mStmt->fetchAll();
    }

    // Videos
    $vWhere  = ["v.status = 1"];
    $vParams = [];
    if ($q)         { $vWhere[] = "(v.title LIKE ? OR a.name LIKE ?)"; $vParams = array_merge($vParams, ["%$q%","%$q%"]); }
    if ($artistId)  { $vWhere[] = "v.artist_id = ?"; $vParams[] = $artistId; }
    if ($genreId)   { $vWhere[] = "v.genre_id = ?";  $vParams[] = $genreId; }
    if ($langId)    { $vWhere[] = "v.language_id = ?"; $vParams[] = $langId; }
    if ($yearId)    { $vWhere[] = "v.year_id = ?";   $vParams[] = $yearId; }

    if ($filter === 'all' || $filter === 'video') {
        $vStmt = $pdo->prepare("
            SELECT v.*, a.name as artist_name, g.name as genre_name, l.name as language_name, y.year
            FROM videos v
            LEFT JOIN artists a ON v.artist_id=a.id
            LEFT JOIN genres g ON v.genre_id=g.id
            LEFT JOIN languages l ON v.language_id=l.id
            LEFT JOIN years y ON v.year_id=y.id
            WHERE " . implode(' AND ', $vWhere) . " ORDER BY v.created_at DESC LIMIT 12
        ");
        $vStmt->execute($vParams);
        $videoResults = $vStmt->fetchAll();
    }
}

$pageTitle   = $q ? 'Search: ' . $q : 'Search';
$artists     = $pdo->query("SELECT id,name FROM artists ORDER BY name")->fetchAll();
$genres      = $pdo->query("SELECT id,name FROM genres ORDER BY name")->fetchAll();
$languages   = $pdo->query("SELECT id,name FROM languages ORDER BY name")->fetchAll();
$years       = $pdo->query("SELECT id,year FROM years ORDER BY year DESC")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <h1 class="section-title">
    <?php if ($q): ?><span class="neon-text">Results for "<?= e($q) ?>"</span>
    <?php else: ?><span class="neon-text">Search</span> Everything
    <?php endif; ?>
  </h1>
  <div class="section-line"></div>

  <!-- Advanced Search -->
  <div class="glass-card p-4 mb-5">
    <form method="GET" class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Search Term</label>
        <input type="text" class="form-control" name="q" placeholder="Song, artist, album..." value="<?= e($q) ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Type</label>
        <select name="filter" class="form-select">
          <option value="all" <?= $filter==='all'?'selected':'' ?>>All</option>
          <option value="music" <?= $filter==='music'?'selected':'' ?>>Music</option>
          <option value="video" <?= $filter==='video'?'selected':'' ?>>Video</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Artist</label>
        <select name="artist" class="form-select"><option value="">Any</option>
          <?php foreach ($artists as $a): ?><option value="<?= $a['id'] ?>" <?= (($_GET['artist']??'')== $a['id'])?'selected':'' ?>><?= e($a['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Genre</label>
        <select name="genre" class="form-select"><option value="">Any</option>
          <?php foreach ($genres as $g): ?><option value="<?= $g['id'] ?>" <?= (($_GET['genre']??'')== $g['id'])?'selected':'' ?>><?= e($g['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-1">
        <label class="form-label">Lang</label>
        <select name="lang" class="form-select"><option value="">Any</option>
          <?php foreach ($languages as $l): ?><option value="<?= $l['id'] ?>" <?= (($_GET['lang']??'')== $l['id'])?'selected':'' ?>><?= e($l['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-1">
        <button type="submit" class="btn-neon w-100"><span><i class="bi bi-search"></i></span></button>
      </div>
    </form>
  </div>

  <?php $total = count($musicResults) + count($videoResults); ?>
  <?php if ($total > 0): ?>
    <p style="color:#64748B;margin-bottom:32px"><?= $total ?> results found</p>

    <?php if ($musicResults): ?>
    <h3 style="font-family:'Orbitron',sans-serif;font-size:1rem;color:#8B5CF6;margin-bottom:20px"><i class="bi bi-music-note me-2"></i>Music (<?= count($musicResults) ?>)</h3>
    <div class="row g-4 mb-5">
      <?php foreach ($musicResults as $s): ?>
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
            <div class="card-meta mt-2">
              <?php if ($s['genre_name']): ?><span class="badge-genre"><?= e($s['genre_name']) ?></span><?php endif; ?>
              <?php if ($s['language_name']): ?><span class="badge-lang"><?= e($s['language_name']) ?></span><?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($videoResults): ?>
    <h3 style="font-family:'Orbitron',sans-serif;font-size:1rem;color:#EC4899;margin-bottom:20px"><i class="bi bi-play-circle me-2"></i>Videos (<?= count($videoResults) ?>)</h3>
    <div class="row g-4">
      <?php foreach ($videoResults as $v): ?>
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

  <?php elseif ($q || isset($_GET['artist'])): ?>
    <div class="text-center py-5" style="color:#64748B">
      <i class="bi bi-search" style="font-size:3rem;opacity:.3"></i>
      <p class="mt-3">No results found for your search. Try different keywords.</p>
    </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
