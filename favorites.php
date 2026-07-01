<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$user      = getCurrentUser($pdo);
$pageTitle = 'My Favorites';

// Favorite Music
$favMusicStmt = $pdo->prepare("
    SELECT m.*, a.name as artist_name, g.name as genre_name, l.name as language_name
    FROM favorites f
    JOIN music m ON f.media_id = m.id AND f.media_type = 'music'
    LEFT JOIN artists a ON m.artist_id = a.id
    LEFT JOIN genres g ON m.genre_id = g.id
    LEFT JOIN languages l ON m.language_id = l.id
    WHERE f.user_id = ? AND m.status = 1
    ORDER BY f.created_at DESC
");
$favMusicStmt->execute([$user['id']]);
$favMusic = $favMusicStmt->fetchAll();

// Favorite Videos
$favVideoStmt = $pdo->prepare("
    SELECT v.*, a.name as artist_name, g.name as genre_name, l.name as language_name
    FROM favorites f
    JOIN videos v ON f.media_id = v.id AND f.media_type = 'video'
    LEFT JOIN artists a ON v.artist_id = a.id
    LEFT JOIN genres g ON v.genre_id = g.id
    LEFT JOIN languages l ON v.language_id = l.id
    WHERE f.user_id = ? AND v.status = 1
    ORDER BY f.created_at DESC
");
$favVideoStmt->execute([$user['id']]);
$favVideos = $favVideoStmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="d-flex align-items-center gap-3 mb-2">
    <i class="bi bi-heart-fill" style="color:#EC4899;font-size:2rem"></i>
    <h1 class="section-title mb-0">My <span class="neon-text">Favorites</span></h1>
  </div>
  <div class="section-line" style="background:linear-gradient(135deg,#EC4899,#8B5CF6)"></div>
  <p style="color:#64748B;margin-bottom:40px"><?= count($favMusic) + count($favVideos) ?> items saved</p>

  <!-- Tabs -->
  <ul class="nav nav-tabs mb-4" style="border-bottom:1px solid rgba(139,92,246,.2)">
    <li class="nav-item">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#fav-music"
        style="background:none;color:#F8FAFC;border:none;border-bottom:2px solid #8B5CF6;padding:10px 20px;font-weight:600">
        <i class="bi bi-music-note me-2"></i>Music (<?= count($favMusic) ?>)
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#fav-videos"
        style="background:none;color:#64748B;border:none;padding:10px 20px;font-weight:600">
        <i class="bi bi-play-circle me-2"></i>Videos (<?= count($favVideos) ?>)
      </button>
    </li>
  </ul>

  <div class="tab-content">
    <!-- Favorite Music -->
    <div class="tab-pane fade show active" id="fav-music">
      <?php if (empty($favMusic)): ?>
        <div class="text-center py-5">
          <i class="bi bi-music-note-list" style="font-size:3rem;color:#8B5CF6;opacity:.3"></i>
          <p class="mt-3" style="color:#64748B">No favorite music yet. Browse and add some!</p>
          <a href="<?= SITE_URL ?>/music.php" class="btn-neon mt-2"><span>Browse Music</span></a>
        </div>
      <?php else: ?>
      <div class="row g-4">
        <?php foreach ($favMusic as $song): ?>
        <div class="col-xl-3 col-lg-4 col-md-6 fav-item">
          <div class="glass-card media-card h-100">
            <div class="card-img-wrap">
              <img src="<?= getMediaThumbnail($song['thumbnail']) ?>" alt="<?= e($song['title']) ?>" loading="lazy" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
              <a href="<?= SITE_URL ?>/music-detail.php?id=<?= $song['id'] ?>" class="card-play-btn" style="text-decoration:none">
                <i class="bi bi-play-fill" style="margin-left:3px"></i>
              </a>
              <div class="card-overlay">
                <div class="d-flex gap-2">
                  <button class="btn-icon btn-favorite active" data-type="music" data-id="<?= $song['id'] ?>" data-fav title="Remove from Favorites">
                    <i class="bi bi-heart-fill"></i>
                  </button>
                  <a href="<?= SITE_URL ?>/download.php?type=music&id=<?= $song['id'] ?>" class="btn-icon"><i class="bi bi-download"></i></a>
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
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Favorite Videos -->
    <div class="tab-pane fade" id="fav-videos">
      <?php if (empty($favVideos)): ?>
        <div class="text-center py-5">
          <i class="bi bi-camera-video" style="font-size:3rem;color:#EC4899;opacity:.3"></i>
          <p class="mt-3" style="color:#64748B">No favorite videos yet.</p>
          <a href="<?= SITE_URL ?>/videos.php" class="btn-neon mt-2"><span>Browse Videos</span></a>
        </div>
      <?php else: ?>
      <div class="row g-4">
        <?php foreach ($favVideos as $v): ?>
        <div class="col-lg-4 col-md-6 fav-item">
          <div class="glass-card media-card video-card h-100">
            <div class="card-img-wrap">
              <img src="<?= getMediaThumbnail($v['thumbnail']) ?>" alt="<?= e($v['title']) ?>" loading="lazy" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
              <a href="<?= SITE_URL ?>/video-detail.php?id=<?= $v['id'] ?>" class="card-play-btn" style="text-decoration:none">
                <i class="bi bi-play-fill" style="margin-left:3px"></i>
              </a>
              <div class="card-overlay">
                <div class="d-flex gap-2">
                  <button class="btn-icon btn-favorite active" data-type="video" data-id="<?= $v['id'] ?>" data-fav title="Remove from Favorites">
                    <i class="bi bi-heart-fill"></i>
                  </button>
                  <a href="<?= SITE_URL ?>/download.php?type=video&id=<?= $v['id'] ?>" class="btn-icon"><i class="bi bi-download"></i></a>
                </div>
              </div>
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
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
