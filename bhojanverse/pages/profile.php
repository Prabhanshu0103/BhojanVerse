<?php
require_once __DIR__ . '/../includes/config.php';
require_login();

$userId = current_user_id();
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) { redirect(BASE_URL . 'includes/logout.php'); }

$activeTab = $_GET['tab'] ?? 'favorites';

// Favorites
$favStmt = $pdo->prepare("
    SELECT f.*, s.name AS state_name FROM favorites fav
    JOIN foods f ON f.food_id = fav.food_id
    LEFT JOIN states s ON f.state_id = s.state_id
    WHERE fav.user_id = ? ORDER BY fav.created_at DESC
");
$favStmt->execute([$userId]);
$favorites = $favStmt->fetchAll();

// Reviews
$reviewStmt = $pdo->prepare("
    SELECT r.*, f.name AS food_name, f.slug AS food_slug, f.image AS food_image FROM reviews r
    JOIN foods f ON f.food_id = r.food_id
    WHERE r.user_id = ? ORDER BY r.created_at DESC
");
$reviewStmt->execute([$userId]);
$myReviews = $reviewStmt->fetchAll();

$stats = [
    'favorites' => count($favorites),
    'reviews' => count($myReviews),
    'member_since' => date('M Y', strtotime($user['created_at'])),
];

$page_title = $user['full_name'] . "'s Profile — BhojanVerse";
require_once __DIR__ . '/../includes/header.php';
?>

<main class="section--tight">
  <div class="container">
    <div class="card fade-up" style="padding:2rem;margin-bottom:2rem;">
      <div class="profile-header">
        <img src="<?= e($user['avatar'] ? BASE_URL.$user['avatar'] : BASE_URL.'assets/images/default-avatar.svg') ?>" class="avatar" alt="<?= e($user['full_name']) ?>">
        <div>
          <h2 style="margin-bottom:0.2rem;"><?= e($user['full_name']) ?></h2>
          <p class="muted">@<?= e($user['username']) ?> · <?= e($user['email']) ?></p>
          <?php if ($user['bio']): ?><p style="margin-top:0.5rem;"><?= e($user['bio']) ?></p><?php endif; ?>
          <div class="profile-stats">
            <div><strong><?= $stats['favorites'] ?></strong><span>Saved Dishes</span></div>
            <div><strong><?= $stats['reviews'] ?></strong><span>Reviews Written</span></div>
            <div><strong><?= e($stats['member_since']) ?></strong><span>Member Since</span></div>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-bar" id="profileTabs">
      <button class="tab-btn <?= $activeTab==='favorites'?'active':'' ?>" data-tab="favorites">Saved Foods</button>
      <button class="tab-btn <?= $activeTab==='reviews'?'active':'' ?>" data-tab="reviews">My Reviews</button>
    </div>

    <div class="tab-panel <?= $activeTab==='favorites'?'active':'' ?>" data-panel="favorites">
      <div class="grid grid-4 fade-up">
        <?php if (!$favorites): ?>
          <p class="muted" style="grid-column:1/-1;text-align:center;padding:2rem;">You haven't saved any dishes yet. <a href="<?= BASE_URL ?>pages/foods.php" style="color:var(--color-primary);font-weight:700;">Explore foods</a> to start your collection.</p>
        <?php endif; ?>
        <?php foreach ($favorites as $f): include __DIR__ . '/../includes/food-card.php'; endforeach; ?>
      </div>
    </div>

    <div class="tab-panel <?= $activeTab==='reviews'?'active':'' ?>" data-panel="reviews">
      <?php if (!$myReviews): ?>
        <p class="muted" style="text-align:center;padding:2rem;">You haven't written any reviews yet. <a href="<?= BASE_URL ?>pages/foods.php" style="color:var(--color-primary);font-weight:700;">Find a dish</a> to review.</p>
      <?php endif; ?>
      <?php foreach ($myReviews as $r): ?>
        <a href="<?= BASE_URL ?>pages/food-detail.php?slug=<?= e($r['food_slug']) ?>" class="rank-row">
          <img src="<?= food_image_url($r['food_image']) ?>" alt="<?= e($r['food_name']) ?>">
          <div class="rank-info">
            <h4><?= e($r['food_name']) ?></h4>
            <?= star_rating_html($r['rating'], '0.85em') ?>
            <?php if ($r['comment']): ?><p class="muted" style="font-size:0.85rem;margin-top:0.3rem;"><?= e($r['comment']) ?></p><?php endif; ?>
            <span class="muted" style="font-size:0.75rem;"><?= time_ago($r['created_at']) ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<script>
document.querySelectorAll('#profileTabs .tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('#profileTabs .tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.querySelector(`.tab-panel[data-panel="${btn.dataset.tab}"]`).classList.add('active');
  });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
