<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle   = 'Home';
$latestMusic = getLatestMusic($pdo, 5);
$latestVideos= getLatestVideos($pdo, 5);

// Featured music & stats
$totalMusic  = $pdo->query("SELECT COUNT(*) FROM music WHERE status=1")->fetchColumn();
$totalVideos = $pdo->query("SELECT COUNT(*) FROM videos WHERE status=1")->fetchColumn();
$totalArtists= $pdo->query("SELECT COUNT(*) FROM artists")->fetchColumn();
$totalAlbums = $pdo->query("SELECT COUNT(*) FROM albums")->fetchColumn();

include __DIR__ . '/includes/header.php';
?>

<!-- ── Hero ──────────────────────────────────────────────────── -->
<section class="hero-section">
  <div class="hero-bg-glow glow-1"></div>
  <div class="hero-bg-glow glow-2"></div>
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="d-flex align-items-center gap-3 mb-4">
          <div class="equalizer">
            <span></span><span></span><span></span><span></span><span></span>
          </div>
          <span style="color:#8B5CF6;font-size:.85rem;font-weight:600;letter-spacing:2px;text-transform:uppercase">Now Streaming</span>
        </div>
        <h1 class="hero-title">
          <span class="neon-text">Feel The Beat.</span><br>
          <span style="color:#F8FAFC">Own The Night.</span>
        </h1>
        <p class="hero-subtitle">
          Discover thousands of songs and videos across every genre and language. Your ultimate entertainment hub — music that moves you.
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= SITE_URL ?>/music.php" class="btn-neon">
            <span><i class="bi bi-music-note-beamed me-2"></i>Browse Music</span>
          </a>
          <a href="<?= SITE_URL ?>/videos.php" class="btn-neon-outline">
            <i class="bi bi-play-circle me-2"></i>Watch Videos
          </a>
        </div>

        <!-- Stats Row -->
        <div class="d-flex flex-wrap gap-4 mt-5">
          <?php
          $stats = [
            ['num'=>formatCount($totalMusic), 'label'=>'Songs', 'icon'=>'bi-music-note', 'color'=>'#8B5CF6'],
            ['num'=>formatCount($totalVideos),'label'=>'Videos','icon'=>'bi-play-circle','color'=>'#EC4899'],
            ['num'=>formatCount($totalArtists),'label'=>'Artists','icon'=>'bi-people','color'=>'#06B6D4'],
            ['num'=>formatCount($totalAlbums),'label'=>'Albums','icon'=>'bi-collection','color'=>'#10B981'],
          ];
          foreach ($stats as $s): ?>
          <div class="text-center">
            <div style="font-family:'Orbitron',sans-serif;font-size:1.5rem;font-weight:700;color:<?= $s['color'] ?>"><?= $s['num'] ?>+</div>
            <div style="color:#64748B;font-size:.78rem;letter-spacing:1px"><?= $s['label'] ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Hero Visual -->
      <div class="col-lg-6 d-none d-lg-flex justify-content-center">
        <div style="position:relative;width:400px;height:400px">
          <!-- Spinning Rings -->
          <div style="position:absolute;inset:0;border-radius:50%;border:2px solid rgba(139,92,246,.3);animation:spin 20s linear infinite"></div>
          <div style="position:absolute;inset:20px;border-radius:50%;border:2px solid rgba(236,72,153,.2);animation:spin 15s linear infinite reverse"></div>
          <div style="position:absolute;inset:40px;border-radius:50%;border:1px solid rgba(139,92,246,.15);animation:spin 10s linear infinite"></div>
          <!-- Center -->
          <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:180px;height:180px;border-radius:50%;background:linear-gradient(135deg,#8B5CF6,#EC4899);display:flex;align-items:center;justify-content:center;font-size:4rem;box-shadow:0 0 60px rgba(139,92,246,.5),0 0 120px rgba(236,72,153,.3)">
            🎵
          </div>
          <!-- Orbiting dots -->
          <?php
          $dots = [['#8B5CF6','0s','top:20px;left:50%'],['#EC4899','2s','top:50%;right:20px'],['#06B6D4','4s','bottom:20px;left:50%'],['#10B981','6s','top:50%;left:20px']];
          foreach ($dots as $d): ?>
          <div style="position:absolute;<?= $d[2] ?>;transform:translate(-50%,-50%);width:14px;height:14px;border-radius:50%;background:<?= $d[0] ?>;box-shadow:0 0 20px <?= $d[0] ?>;animation:slowPulse 3s ease-in-out infinite;animation-delay:<?= $d[1] ?>"></div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<hr class="neon-divider mx-4">

<!-- ── Latest Music ───────────────────────────────────────────── -->
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        <h2 class="section-title"><span class="neon-text">Latest</span> Music</h2>
        <div class="section-line"></div>
      </div>
      <a href="<?= SITE_URL ?>/latest.php" class="btn-neon-outline">View All</a>
    </div>
    <div class="row g-4">
      <?php if (empty($latestMusic)): ?>
        <div class="col-12 text-center py-5" style="color:#64748B">No music found. Add some from the admin panel.</div>
      <?php endif; ?>
      <?php foreach ($latestMusic as $song): ?>
      <div class="col-xl-2-4 col-lg-3 col-md-4 col-6">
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
            <div class="card-subtitle"><?= e($song['artist_name']) ?></div>
            <div class="card-meta mt-2">
              <?php if ($song['genre_name']): ?><span class="badge-genre"><?= e($song['genre_name']) ?></span><?php endif; ?>
              <?php if ($song['language_name']): ?><span class="badge-lang"><?= e($song['language_name']) ?></span><?php endif; ?>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-2">
              <span class="stat-chip"><i class="bi bi-download"></i> <?= formatCount($song['download_count']) ?></span>
              <?php if ($song['year']): ?><span style="color:#475569;font-size:.75rem"><?= e($song['year']) ?></span><?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Latest Videos ──────────────────────────────────────────── -->
<section class="py-5" style="background:rgba(139,92,246,.03)">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        <h2 class="section-title"><span class="neon-text">Latest</span> Videos</h2>
        <div class="section-line" style="background:linear-gradient(135deg,#EC4899,#8B5CF6)"></div>
      </div>
      <a href="<?= SITE_URL ?>/videos.php" class="btn-neon-outline">View All</a>
    </div>
    <div class="row g-4">
      <?php foreach ($latestVideos as $video): ?>
      <div class="col-xl-4 col-md-6">
        <div class="glass-card media-card video-card h-100">
          <?php if ($video['is_latest']): ?><div class="badge-new">NEW</div><?php endif; ?>
          <div class="card-img-wrap">
            <img src="<?= getMediaThumbnail($video['thumbnail']) ?>" alt="<?= e($video['title']) ?>" loading="lazy" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
            <a href="<?= SITE_URL ?>/video-detail.php?id=<?= $video['id'] ?>" class="card-play-btn" style="text-decoration:none">
              <i class="bi bi-play-fill" style="margin-left:3px"></i>
            </a>
          </div>
          <div class="card-body">
            <a href="<?= SITE_URL ?>/video-detail.php?id=<?= $video['id'] ?>" class="text-decoration-none">
              <div class="card-title"><?= e($video['title']) ?></div>
            </a>
            <div class="card-subtitle"><?= e($video['artist_name']) ?></div>
            <div class="card-meta mt-2">
              <?php if ($video['genre_name']): ?><span class="badge-genre"><?= e($video['genre_name']) ?></span><?php endif; ?>
              <?php if ($video['language_name']): ?><span class="badge-lang"><?= e($video['language_name']) ?></span><?php endif; ?>
              <span class="stat-chip ms-auto"><i class="bi bi-eye"></i> <?= formatCount($video['view_count']) ?></span>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Genre Pills ────────────────────────────────────────────── -->
<section class="py-5">
  <div class="container">
    <h2 class="section-title text-center mb-2">Browse by <span class="neon-text">Genre</span></h2>
    <div class="section-line mx-auto mb-4"></div>
    <div class="d-flex flex-wrap justify-content-center gap-3">
      <?php
      $genres = $pdo->query("SELECT g.*, (SELECT COUNT(*) FROM music WHERE genre_id=g.id AND status=1) + (SELECT COUNT(*) FROM videos WHERE genre_id=g.id AND status=1) as cnt FROM genres g")->fetchAll();
      foreach ($genres as $g): ?>
      <a href="<?= SITE_URL ?>/genre-detail.php?id=<?= $g['id'] ?>" class="category-pill" style="border-color:<?= e($g['color']) ?>40;color:<?= e($g['color']) ?>">
        🎵 <?= e($g['name']) ?> <span style="opacity:.5;font-size:.8em">(<?= $g['cnt'] ?>)</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
<style>
.col-xl-2-4 { flex: 0 0 auto; width: 20%; }
@media(max-width:1200px){.col-xl-2-4{width:25%;}}
@media(max-width:768px){.col-xl-2-4{width:50%;}}
@media(max-width:480px){.col-xl-2-4{width:100%;}}
</style>
