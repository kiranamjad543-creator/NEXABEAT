<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle  = 'Latest';
$latestMusic= getLatestMusic($pdo, 20);
$latestVideos= getLatestVideos($pdo, 20);

include __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="text-center mb-5">
    <h1 class="hero-title" style="font-size:2.5rem">
      <span class="neon-text">Latest</span> Releases
    </h1>
    <p style="color:#64748B">Freshly added music and videos, marked with our animated NEW badge</p>
  </div>

  <!-- Latest Music -->
  <div class="mb-6">
    <div class="d-flex align-items-center gap-3 mb-4">
      <div class="equalizer"><span></span><span></span><span></span><span></span><span></span></div>
      <h2 class="section-title mb-0"><span class="neon-text">Latest</span> Music</h2>
    </div>
    <div class="section-line"></div>
    <div class="row g-4">
      <?php if (empty($latestMusic)): ?>
        <div class="col-12 text-center py-5" style="color:#64748B">No latest music added yet.</div>
      <?php endif; ?>
      <?php foreach ($latestMusic as $song): ?>
      <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="glass-card media-card h-100">
          <div class="badge-new">NEW</div>
          <div class="card-img-wrap">
            <img src="<?= getMediaThumbnail($song['thumbnail']) ?>" alt="<?= e($song['title']) ?>" loading="lazy" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
            <a href="<?= SITE_URL ?>/music-detail.php?id=<?= $song['id'] ?>" class="card-play-btn" style="text-decoration:none">
              <i class="bi bi-play-fill" style="margin-left:3px"></i>
            </a>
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
            <div class="d-flex gap-2 mt-2">
              <button class="btn-icon btn-favorite <?= isFavorite($pdo, $_SESSION['user_id'] ?? null, 'music', $song['id']) ? 'active' : '' ?>"
                data-type="music" data-id="<?= $song['id'] ?>" data-fav title="Favorite" style="width:32px;height:32px">
                <i class="bi bi-heart-fill" style="font-size:.8rem"></i>
              </button>
              <a href="<?= SITE_URL ?>/download.php?type=music&id=<?= $song['id'] ?>" class="btn-icon" title="Download" style="width:32px;height:32px;text-decoration:none">
                <i class="bi bi-download" style="font-size:.8rem"></i>
              </a>
              <span class="stat-chip ms-auto"><i class="bi bi-headphones"></i> <?= formatCount($song['play_count']) ?></span>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <hr class="neon-divider my-5">

  <!-- Latest Videos -->
  <div>
    <div class="d-flex align-items-center gap-3 mb-4">
      <i class="bi bi-camera-video-fill" style="color:#EC4899;font-size:1.4rem"></i>
      <h2 class="section-title mb-0">Latest <span style="background:linear-gradient(135deg,#EC4899,#8B5CF6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Videos</span></h2>
    </div>
    <div class="section-line" style="background:linear-gradient(135deg,#EC4899,#8B5CF6)"></div>
    <div class="row g-4">
      <?php if (empty($latestVideos)): ?>
        <div class="col-12 text-center py-5" style="color:#64748B">No latest videos added yet.</div>
      <?php endif; ?>
      <?php foreach ($latestVideos as $v): ?>
      <div class="col-lg-4 col-md-6">
        <div class="glass-card media-card video-card h-100">
          <div class="badge-new">NEW</div>
          <div class="card-img-wrap">
            <img src="<?= getMediaThumbnail($v['thumbnail']) ?>" alt="<?= e($v['title']) ?>" loading="lazy" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
            <a href="<?= SITE_URL ?>/video-detail.php?id=<?= $v['id'] ?>" class="card-play-btn" style="text-decoration:none">
              <i class="bi bi-play-fill" style="margin-left:3px"></i>
            </a>
            <?php if ($v['duration']): ?>
            <span style="position:absolute;bottom:8px;right:8px;background:rgba(0,0,0,.8);color:#fff;font-size:.75rem;padding:2px 8px;border-radius:4px"><?= e($v['duration']) ?></span>
            <?php endif; ?>
          </div>
          <div class="card-body">
            <a href="<?= SITE_URL ?>/video-detail.php?id=<?= $v['id'] ?>" class="text-decoration-none">
              <div class="card-title"><?= e($v['title']) ?></div>
            </a>
            <div class="card-subtitle"><?= e($v['artist_name']) ?> <?php if ($v['year']): ?>· <?= e($v['year']) ?><?php endif; ?></div>
            <div class="card-meta mt-2">
              <?php if ($v['genre_name']): ?><span class="badge-genre"><?= e($v['genre_name']) ?></span><?php endif; ?>
              <?php if ($v['language_name']): ?><span class="badge-lang"><?= e($v['language_name']) ?></span><?php endif; ?>
              <span class="stat-chip ms-auto"><i class="bi bi-eye"></i> <?= formatCount($v['view_count']) ?></span>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
