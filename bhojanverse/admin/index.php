<?php
$admin_page_title = 'Dashboard';
$admin_active = 'dashboard';
require_once __DIR__ . '/includes/admin-header.php';

$counts = [
    'foods' => $pdo->query("SELECT COUNT(*) FROM foods")->fetchColumn(),
    'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'reviews' => $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn(),
    'articles' => $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn(),
];

$recentReviews = $pdo->query("
    SELECT r.*, u.full_name, f.name AS food_name, f.slug AS food_slug FROM reviews r
    JOIN users u ON u.user_id = r.user_id
    JOIN foods f ON f.food_id = r.food_id
    ORDER BY r.created_at DESC LIMIT 6
")->fetchAll();

$recentUsers = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 6")->fetchAll();

$topFoods = $pdo->query("SELECT * FROM foods ORDER BY ranking_score DESC LIMIT 5")->fetchAll();
?>

<div class="adm-stats">
  <div class="stat-card">
    <div class="icon" style="background:rgba(166,61,46,0.12);color:#A63D2E;"><i class="fa-solid fa-bowl-rice"></i></div>
    <div><strong><?= (int)$counts['foods'] ?></strong><span>Total Foods</span></div>
  </div>
  <div class="stat-card">
    <div class="icon" style="background:rgba(217,119,6,0.12);color:#D97706;"><i class="fa-solid fa-users"></i></div>
    <div><strong><?= (int)$counts['users'] ?></strong><span>Registered Users</span></div>
  </div>
  <div class="stat-card">
    <div class="icon" style="background:rgba(79,121,66,0.12);color:#4F7942;"><i class="fa-solid fa-star"></i></div>
    <div><strong><?= (int)$counts['reviews'] ?></strong><span>Total Reviews</span></div>
  </div>
  <div class="stat-card">
    <div class="icon" style="background:rgba(244,201,93,0.25);color:#A66A00;"><i class="fa-solid fa-newspaper"></i></div>
    <div><strong><?= (int)$counts['articles'] ?></strong><span>Culture Articles</span></div>
  </div>
</div>

<div class="grid-2" style="display:grid;grid-template-columns:1.4fr 1fr;gap:1.5rem;">
  <div class="adm-card">
    <h3>Recent Reviews</h3>
    <table class="adm-table">
      <thead><tr><th>User</th><th>Dish</th><th>Rating</th><th>When</th></tr></thead>
      <tbody>
        <?php foreach ($recentReviews as $r): ?>
        <tr>
          <td><?= e($r['full_name']) ?></td>
          <td><a href="<?= BASE_URL ?>pages/food-detail.php?slug=<?= e($r['food_slug']) ?>" target="_blank"><?= e($r['food_name']) ?></a></td>
          <td><?= str_repeat('★', $r['rating']) ?><?= str_repeat('☆', 5-$r['rating']) ?></td>
          <td><?= time_ago($r['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$recentReviews): ?><tr><td colspan="4" class="muted" style="text-align:center;">No reviews yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="adm-card">
    <h3>Top Ranked Foods</h3>
    <table class="adm-table">
      <thead><tr><th>Dish</th><th>Score</th></tr></thead>
      <tbody>
        <?php foreach ($topFoods as $f): ?>
        <tr>
          <td><?= e($f['name']) ?></td>
          <td><?= number_format($f['ranking_score'],1) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="adm-card">
  <h3>Recently Joined Users</h3>
  <table class="adm-table">
    <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
    <tbody>
      <?php foreach ($recentUsers as $u): ?>
      <tr>
        <td><?= e($u['full_name']) ?></td>
        <td>@<?= e($u['username']) ?></td>
        <td><?= e($u['email']) ?></td>
        <td><span class="adm-badge badge-<?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
        <td><?= time_ago($u['created_at']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
