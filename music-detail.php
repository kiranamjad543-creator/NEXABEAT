<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$id   = (int)($_GET['id'] ?? 0);
$song = getMusicById($pdo, $id);
if (!$song) { header('Location: ' . SITE_URL . '/music.php'); exit; }

// Increment play count
$pdo->prepare("UPDATE music SET play_count = play_count + 1 WHERE id = ?")->execute([$id]);

$pageTitle   = $song['title'] . ' by ' . $song['artist'];
$ratingData  = getAverageRating($pdo, 'music', $id);
$userRating  = getUserRating($pdo, $_SESSION['user_id'] ?? null, 'music', $id);
$reviews     = getReviews($pdo, 'music', $id);
$isFav       = isFavorite($pdo, $_SESSION['user_id'] ?? null, 'music', $id);
$csrf        = generateCsrfToken();

// Related songs (same artist)
$relStmt = $pdo->prepare("SELECT m.*, a.name as artist_name FROM music m LEFT JOIN artists a ON m.artist_id=a.id WHERE m.artist_id=? AND m.id!=? AND m.status=1 ORDER BY RAND() LIMIT 6");
$relStmt->execute([$song['artist_id'], $id]);
$related = $relStmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb" style="background:none;font-size:.85rem">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/" style="color:#8B5CF6">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/music.php" style="color:#8B5CF6">Music</a></li>
      <li class="breadcrumb-item active" style="color:#64748B"><?= e($song['title']) ?></li>
    </ol>
  </nav>

  <div class="row g-5">
    <!-- Player Column -->
    <div class="col-lg-8">
      <div class="custom-player">
        <div class="row g-4 align-items-center mb-4">
          <div class="col-sm-4">
            <img src="<?= getMediaThumbnail($song['thumbnail']) ?>" alt="<?= e($song['title']) ?>" class="player-cover" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
          </div>
          <div class="col-sm-8">
            <div class="d-flex align-items-center gap-2 mb-2">
              <?php if ($song['is_latest']): ?><span class="badge-new" style="position:relative;top:0;right:0">NEW</span><?php endif; ?>
              <?php if ($song['genre_name']): ?><span class="badge-genre"><?= e($song['genre_name']) ?></span><?php endif; ?>
              <?php if ($song['language_name']): ?><span class="badge-lang"><?= e($song['language_flag']) ?> <?= e($song['language_name']) ?></span><?php endif; ?>
            </div>
            <h1 class="player-title"><?= e($song['title']) ?></h1>
            <p class="player-artist">
              <a href="<?= SITE_URL ?>/artist-detail.php?id=<?= $song['artist_id'] ?>" style="color:#8B5CF6;text-decoration:none">
                <?= e($song['artist_name']) ?>
              </a>
              <?php if ($song['album_title']): ?>
              · <a href="<?= SITE_URL ?>/album-detail.php?id=<?= $song['album_id'] ?>" style="color:#64748B;text-decoration:none"><?= e($song['album_title']) ?></a>
              <?php endif; ?>
              <?php if ($song['year']): ?> · <span style="color:#475569"><?= e($song['year']) ?></span><?php endif; ?>
            </p>

            <!-- Rating -->
            <div class="d-flex align-items-center gap-3 mb-3">
              <?= renderStars($ratingData['avg'] ?? 0, $userRating, 'music', $id) ?>
              <span style="color:#94A3B8;font-size:.9rem">
                <span id="avg-rating"><?= number_format($ratingData['avg'] ?? 0, 1) ?></span>/5
                (<span id="rating-count"><?= $ratingData['cnt'] ?? 0 ?></span> ratings)
              </span>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex flex-wrap gap-2 download-section">
              <button class="btn-favorite <?= $isFav ? 'active' : '' ?>" data-type="music" data-id="<?= $id ?>" data-fav>
                <i class="bi bi-heart<?= $isFav ? '-fill' : '' ?>"></i>
                <?= $isFav ? 'In Favorites' : 'Add to Favorites' ?>
              </button>
              <a href="<?= SITE_URL ?>/download.php?type=music&id=<?= $id ?>" class="btn-download" data-type="music" data-id="<?= $id ?>">
                <i class="bi bi-download"></i> Download
                <span class="download-count">(<?= formatCount($song['download_count']) ?>)</span>
              </a>
            </div>

            <!-- Stats -->
            <div class="d-flex gap-3 mt-3" style="flex-wrap:wrap">
              <span class="stat-chip"><i class="bi bi-headphones"></i> <?= formatCount($song['play_count']) ?> plays</span>
              <span class="stat-chip"><i class="bi bi-download"></i> <?= formatCount($song['download_count']) ?> downloads</span>
              <?php if ($song['duration']): ?><span class="stat-chip"><i class="bi bi-clock"></i> <?= e($song['duration']) ?></span><?php endif; ?>
            </div>
          </div>
        </div>

        <!-- Audio Player -->
        <?php
        $audioFile = UPLOAD_PATH . 'music/' . $song['file_path'];
        if (file_exists($audioFile)): ?>
        <audio controls preload="metadata" style="width:100%;border-radius:12px;margin-bottom:16px">
          <source src="<?= UPLOAD_URL ?>music/<?= e($song['file_path']) ?>" type="audio/mpeg">
          Your browser does not support the audio element.
        </audio>
        <?php else: ?>
        <div style="background:rgba(139,92,246,.1);border:1px solid rgba(139,92,246,.3);border-radius:12px;padding:20px;text-align:center;color:#8B5CF6;margin-bottom:16px">
          <i class="bi bi-music-note-beamed me-2"></i>Audio file will appear here once uploaded.
          <br><small style="color:#64748B">Upload file: uploads/music/<?= e($song['file_path']) ?></small>
        </div>
        <?php endif; ?>

        <!-- Description -->
        <?php if ($song['description']): ?>
        <p style="color:#94A3B8;font-size:.95rem;line-height:1.7"><?= nl2br(e($song['description'])) ?></p>
        <?php endif; ?>
      </div>

      <!-- Lyrics -->
      <?php if ($song['lyrics']): ?>
      <div class="glass-card p-4 mt-4">
        <h4 style="font-family:'Orbitron',sans-serif;font-size:1rem;color:#8B5CF6;margin-bottom:16px">
          <i class="bi bi-file-text me-2"></i>Lyrics
        </h4>
        <pre style="color:#CBD5E1;font-family:'Outfit',sans-serif;white-space:pre-wrap;line-height:1.8;font-size:.95rem"><?= e($song['lyrics']) ?></pre>
      </div>
      <?php endif; ?>

      <!-- Reviews Section -->
      <div class="mt-5">
        <h3 style="font-family:'Orbitron',sans-serif;font-size:1.2rem;margin-bottom:24px">
          <i class="bi bi-chat-quote me-2" style="color:#8B5CF6"></i>Reviews
          <span style="color:#64748B;font-size:.8rem;font-family:'Outfit',sans-serif">(<?= count($reviews) ?>)</span>
        </h3>

        <?php if (isLoggedIn()): ?>
        <div class="glass-card p-4 mb-4">
          <h5 style="font-size:.95rem;color:#94A3B8;margin-bottom:16px">Write a Review</h5>
          <form id="review-form">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="media_type" value="music">
            <input type="hidden" name="media_id" value="<?= $id ?>">
            <textarea name="review_text" class="form-control mb-3" rows="3" placeholder="Share your thoughts about this song..." required></textarea>
            <button type="submit" class="btn-neon"><span><i class="bi bi-send me-2"></i>Post Review</span></button>
          </form>
        </div>
        <?php else: ?>
        <div class="alert-neon mb-4">
          <a href="<?= SITE_URL ?>/login.php" style="color:#8B5CF6">Login</a> to write a review and rate this song.
        </div>
        <?php endif; ?>

        <div id="reviews-list">
          <?php if (empty($reviews)): ?>
            <div style="color:#475569;text-align:center;padding:32px">No reviews yet. Be the first!</div>
          <?php endif; ?>
          <?php foreach ($reviews as $rev): ?>
          <div class="review-card">
            <div class="d-flex align-items-start gap-3">
              <div class="reviewer-avatar"><?= strtoupper(substr($rev['full_name'], 0, 1)) ?></div>
              <div class="flex-grow-1">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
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
      <!-- Artist Card -->
      <div class="glass-card p-4 mb-4">
        <h5 style="font-family:'Orbitron',sans-serif;font-size:.9rem;color:#8B5CF6;margin-bottom:16px">ARTIST</h5>
        <div class="d-flex align-items-center gap-3 mb-3">
          <img src="<?= getMediaThumbnail($song['artist_photo'], 'artists') ?>" alt="<?= e($song['artist_name']) ?>"
            style="width:56px;height:56px;border-radius:50%;object-fit:cover;border:2px solid rgba(139,92,246,.4)" onerror="this.src='<?= SITE_URL ?>/assets/images/default-artist.jpg'">
          <div>
            <a href="<?= SITE_URL ?>/artist-detail.php?id=<?= $song['artist_id'] ?>" style="color:#F8FAFC;font-weight:700;text-decoration:none"><?= e($song['artist_name']) ?></a>
          </div>
        </div>
        <?php if ($song['artist_bio']): ?>
        <p style="color:#64748B;font-size:.85rem;line-height:1.6"><?= e(substr($song['artist_bio'], 0, 120)) ?>...</p>
        <?php endif; ?>
        <a href="<?= SITE_URL ?>/artist-detail.php?id=<?= $song['artist_id'] ?>" class="btn-neon-outline w-100 text-center mt-2" style="padding:8px;font-size:.85rem;text-decoration:none;display:block">
          View Artist
        </a>
      </div>

      <!-- Song Details -->
      <div class="glass-card p-4 mb-4">
        <h5 style="font-family:'Orbitron',sans-serif;font-size:.9rem;color:#8B5CF6;margin-bottom:16px">DETAILS</h5>
        <table style="width:100%;font-size:.85rem">
          <?php
          $details = [
            ['Album', $song['album_title'] ?? '—'],
            ['Genre', $song['genre_name'] ?? '—'],
            ['Language', ($song['language_flag'] ?? '') . ' ' . ($song['language_name'] ?? '—')],
            ['Year', $song['year'] ?? '—'],
            ['Duration', $song['duration'] ?? '—'],
          ];
          foreach ($details as [$label, $val]): ?>
          <tr>
            <td style="color:#475569;padding:6px 0"><?= $label ?></td>
            <td style="color:#F8FAFC;text-align:right;padding:6px 0"><?= e($val) ?></td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>

      <!-- Related -->
      <?php if ($related): ?>
      <div class="glass-card p-4">
        <h5 style="font-family:'Orbitron',sans-serif;font-size:.9rem;color:#8B5CF6;margin-bottom:16px">MORE FROM ARTIST</h5>
        <?php foreach ($related as $r): ?>
        <a href="<?= SITE_URL ?>/music-detail.php?id=<?= $r['id'] ?>" class="d-flex align-items-center gap-3 mb-3 text-decoration-none" style="transition:.3s">
          <img src="<?= getMediaThumbnail($r['thumbnail']) ?>" alt="<?= e($r['title']) ?>"
            style="width:44px;height:44px;border-radius:8px;object-fit:cover;flex-shrink:0" onerror="this.src='<?= SITE_URL ?>/assets/images/default-thumb.jpg'">
          <div style="min-width:0">
            <div style="color:#F8FAFC;font-weight:600;font-size:.88rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($r['title']) ?></div>
            <div style="color:#64748B;font-size:.78rem"><?= e($r['artist_name']) ?></div>
          </div>
          <i class="bi bi-play-fill ms-auto" style="color:#8B5CF6;flex-shrink:0"></i>
        </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
