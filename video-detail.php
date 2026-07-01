<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$id    = (int)($_GET['id'] ?? 0);
$video = getVideoById($pdo, $id);
if (!$video) { header('Location: ' . SITE_URL . '/videos.php'); exit; }

$pdo->prepare("UPDATE videos SET view_count = view_count + 1 WHERE id = ?")->execute([$id]);

$pageTitle  = $video['title'];
$ratingData = getAverageRating($pdo, 'video', $id);
$userRating = getUserRating($pdo, $_SESSION['user_id'] ?? null, 'video', $id);
$reviews    = getReviews($pdo, 'video', $id);
$isFav      = isFavorite($pdo, $_SESSION['user_id'] ?? null, 'video', $id);

$relStmt = $pdo->prepare("SELECT v.*, a.name as artist_name FROM videos v LEFT JOIN artists a ON v.artist_id=a.id WHERE v.artist_id=? AND v.id!=? AND v.status=1 ORDER BY RAND() LIMIT 5");
$relStmt->execute([$video['artist_id'], $id]);
$related = $relStmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb" style="background:none;font-size:.85rem">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/" style="color:#8B5CF6">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/videos.php" style="color:#8B5CF6">Videos</a></li>
      <li class="breadcrumb-item active" style="color:#64748B"><?= e($video['title']) ?></li>
    </ol>
  </nav>

  <div class="row g-5">
    <div class="col-lg-8">
      <!-- Video Player -->
      <div class="custom-player">
        <?php
        $videoFile = UPLOAD_PATH . 'videos/' . $video['file_path'];
        if (file_exists($videoFile)): ?>
        <video controls preload="metadata" style="width:100%;border-radius:12px;max-height:480px;background:#000;margin-bottom:20px">
          <source src="<?= UPLOAD_URL ?>videos/<?= e($video['file_path']) ?>" type="video/mp4">
          Your browser does not support the video element.
        </video>
        <?php else: ?>
        <div style="background:rgba(236,72,153,.08);border:1px solid rgba(236,72,153,.3);border-radius:12px;padding:60px 20px;text-align:center;color:#EC4899;margin-bottom:20px">
          <i class="bi bi-camera-video" style="font-size:3rem;display:block;margin-bottom:12px"></i>
          Video will appear here once uploaded.<br>
          <small style="color:#64748B">Upload: uploads/videos/<?= e($video['file_path']) ?></small>
        </div>
        <?php endif; ?>

        <div class="d-flex flex-wrap gap-2 mb-3">
          <?php if ($video['is_latest']): ?><span class="badge-new" style="position:relative;top:0;right:0">NEW</span><?php endif; ?>
          <?php if ($video['genre_name']): ?><span class="badge-genre"><?= e($video['genre_name']) ?></span><?php endif; ?>
          <?php if ($video['language_name']): ?><span class="badge-lang"><?= e($video['language_flag']) ?> <?= e($video['language_name']) ?></span><?php endif; ?>
        </div>
        <h1 style="font-size:1.6rem;font-weight:700;margin-bottom:8px"><?= e($video['title']) ?></h1>
        <p style="color:#8B5CF6;margin-bottom:16px">
          <a href="<?= SITE_URL ?>/artist-detail.php?id=<?= $video['artist_id'] ?>" style="color:#8B5CF6;text-decoration:none;font-weight:600"><?= e($video['artist_name']) ?></a>
          <?php if ($video['year']): ?> · <span style="color:#64748B"><?= e($video['year']) ?></span><?php endif; ?>
        </p>

        <div class="d-flex align-items-center gap-3 mb-4">
          <?= renderStars($ratingData['avg'] ?? 0, $userRating, 'video', $id) ?>
          <span style="color:#94A3B8;font-size:.9rem">
            <span id="avg-rating"><?= number_format($ratingData['avg'] ?? 0, 1) ?></span>/5
            (<span id="rating-count"><?= $ratingData['cnt'] ?? 0 ?></span>)
          </span>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4 download-section">
          <button class="btn-favorite <?= $isFav ? 'active' : '' ?>" data-type="video" data-id="<?= $id ?>" data-fav>
            <i class="bi bi-heart<?= $isFav ? '-fill' : '' ?>"></i> <?= $isFav ? 'In Favorites' : 'Add to Favorites' ?>
          </button>
          <a href="<?= SITE_URL ?>/download.php?type=video&id=<?= $id ?>" class="btn-download" data-type="video" data-id="<?= $id ?>">
            <i class="bi bi-download"></i> Download <span class="download-count">(<?= formatCount($video['download_count']) ?>)</span>
          </a>
        </div>

        <div class="d-flex gap-3 mb-4" style="flex-wrap:wrap">
          <span class="stat-chip"><i class="bi bi-eye"></i> <?= formatCount($video['view_count']) ?> views</span>
          <span class="stat-chip"><i class="bi bi-download"></i> <?= formatCount($video['download_count']) ?> downloads</span>
          <?php if ($video['duration']): ?><span class="stat-chip"><i class="bi bi-clock"></i> <?= e($video['duration']) ?></span><?php endif; ?>
        </div>

        <?php if ($video['description']): ?>
        <p style="color:#94A3B8;line-height:1.7;font-size:.95rem"><?= nl2br(e($video['description'])) ?></p>
        <?php endif; ?>
      </div>

      <!-- Reviews -->
      <div class="mt-5">
        <h3 style="font-family:'Orbitron',sans-serif;font-size:1.2rem;margin-bottom:24px">
          <i class="bi bi-chat-quote me-2" style="color:#EC4899"></i>Reviews (<?= count($reviews) ?>)
        </h3>
        <?php if (isLoggedIn()): ?>
        <div class="glass-card p-4 mb-4">
          <form id="review-form">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="media_type" value="video">
            <input type="hidden" name="media_id" value="<?= $id ?>">
            <textarea name="review_text" class="form-control mb-3" rows="3" placeholder="Share your thoughts..." required></textarea>
            <button type="submit" class="btn-neon"><span><i class="bi bi-send me-2"></i>Post Review</span></button>
          </form>
        </div>
        <?php else: ?>
        <div class="alert-neon mb-4"><a href="<?= SITE_URL ?>/login.php" style="color:#8B5CF6">Login</a> to write a review.</div>
        <?php endif; ?>
        <div id="reviews-list">
          <?php if (empty($reviews)): ?><div style="color:#475569;text-align:center;padding:32px">No reviews yet.</div><?php endif; ?>
          <?php foreach ($reviews as $rev): ?>
          <div class="review-card">
            <div class="d-flex align-items-start gap-3">
              <div class="reviewer-avatar"><?= strtoupper(substr($rev['full_name'],0,1)) ?></div>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                  <strong><?= e($rev['username']) ?></strong>
                  <small style="color:#475569"><?= date('M d, Y', strtotime($rev['created_at'])) ?></small>
                </div>
                <p class="mt-2 mb-1" style="color:#CBD5E1;line-height:1.6"><?= e($rev['review_text']) ?></p>
                <?php if (isLoggedIn() && $_SESSION['user_id'] == $rev['user_id']): ?>
                <button class="btn-delete-review" data-id="<?= $rev['id'] ?>" style="background:none;border:none;color:#EF4444;font-size:.8rem;cursor:pointer;padding:0">
                  <i class="bi bi-trash"></i> Delete
                </button>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
      <div class="glass-card p-4 mb-4">
        <h5 style="font-family:'Orbitron',sans-serif;font-size:.9rem;color:#EC4899;margin-bottom:16px">ARTIST</h5>
        <div class="d-flex align-items-center gap-3 mb-3">
          <img src="<?= getMediaThumbnail($video['artist_photo'], 'artists') ?>" alt="<?= e($video['artist_name']) ?>"
            style="width:56px;height:56px;border-radius:50%;object-fit:cover;border:2px solid rgba(236,72,153,.4)" onerror="this.src='<?= SITE_URL ?>/assets/images/default-artist.jpg'">
          <div><a href="<?= SITE_URL ?>/artist-detail.php?id=<?= $video['artist_id'] ?>" style="color:#F8FAFC;font-weight:700;text-decoration:none"><?= e($video['artist_name']) ?></a></div>
        </div>
        <a href="<?= SITE_URL ?>/artist-detail.php?id=<?= $video['artist_id'] ?>" class="btn-neon-outline w-100 text-center" style="padding:8px;font-size:.85rem;text-decoration:none;display:block">View Artist</a>
      </div>
      <div class="glass-card p-4 mb-4">
        <h5 style="font-family:'Orbitron',sans-serif;font-size:.9rem;color:#EC4899;margin-bottom:16px">DETAILS</h5>
        <table style="width:100%;font-size:.85rem">
          <?php foreach ([['Album',$video['album_title']??'—'],['Genre',$video['genre_name']??'—'],['Language',($video['language_flag']??'').' '.($video['language_name']??'—')],['Year',$video['year']??'—'],['Duration',$video['duration']??'—']] as [$l,$v]): ?>
          <tr><td style="color:#475569;padding:6px 0"><?= $l ?></td><td style="color:#F8FAFC;text-align:right;padding:6px 0"><?= e($v) ?></td></tr>
          <?php endforeach; ?>
        </table>
      </div>
      <?php if ($related): ?>
      <div class="glass-card p-4">
        <h5 style="font-family:'Orbitron',sans-serif;font-size:.9rem;color:#EC4899;margin-bottom:16px">MORE VIDEOS</h5>
        <?php foreach ($related as $r): ?>
        <a href="<?= SITE_URL ?>/video-detail.php?id=<?= $r['id'] ?>" class="d-flex align-items-center gap-3 mb-3 text-decoration-none">
          <img src="<?= getMediaThumbnail($r['thumbnail']) ?>" alt="<?= e($r['title']) ?>"
            style="width:64px;height:40px;border-radius:6px;object-fit:cover;flex-shrink:0" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
          <div style="min-width:0">
            <div style="color:#F8FAFC;font-weight:600;font-size:.88rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($r['title']) ?></div>
            <div style="color:#64748B;font-size:.78rem"><?= e($r['artist_name']) ?></div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
