<?php
$admin_page_title = 'Manage Foods';
$admin_active = 'foods';
require_once __DIR__ . '/includes/admin-header.php';

// Handle delete
if (isset($_GET['delete']) && verify_csrf($_GET['csrf'] ?? '')) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM foods WHERE food_id = ?");
    $stmt->execute([$id]);
    $food = $stmt->fetch();
    if ($food) {
        $pdo->prepare("DELETE FROM foods WHERE food_id = ?")->execute([$id]);
        if ($food['image'] && str_contains($food['image'], 'uploads/')) {
            @unlink(__DIR__ . '/../' . $food['image']);
        }
        flash_set('success', 'Food deleted successfully.');
    }
    redirect(BASE_URL . 'admin/foods.php');
}

$search = trim($_GET['q'] ?? '');
$params = [];
$where = '';
if ($search !== '') {
    $where = "WHERE f.name LIKE ?";
    $params[] = '%' . $search . '%';
}

$stmt = $pdo->prepare("
    SELECT f.*, s.name AS state_name, c.name AS category_name FROM foods f
    LEFT JOIN states s ON f.state_id = s.state_id
    LEFT JOIN categories c ON f.category_id = c.category_id
    $where
    ORDER BY f.created_at DESC
");
$stmt->execute($params);
$foods = $stmt->fetchAll();
?>

<div class="adm-toolbar">
  <form method="GET" style="display:flex;gap:0.6rem;">
    <input type="text" name="q" class="adm-search" placeholder="Search foods…" value="<?= e($search) ?>">
    <button class="adm-btn adm-btn-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
  </form>
  <a href="<?= BASE_URL ?>admin/food-form.php" class="adm-btn adm-btn-primary"><i class="fa-solid fa-plus"></i> Add New Food</a>
</div>

<div class="adm-card">
  <table class="adm-table">
    <thead>
      <tr><th>Image</th><th>Name</th><th>State</th><th>Category</th><th>Type</th><th>Rating</th><th>Trending</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($foods as $f): ?>
      <tr>
        <td><img src="<?= food_image_url($f['image']) ?>" class="thumb" alt=""></td>
        <td><strong><?= e($f['name']) ?></strong></td>
        <td><?= e($f['state_name'] ?? '—') ?></td>
        <td><?= e($f['category_name'] ?? '—') ?></td>
        <td><?= e($f['food_type']) ?></td>
        <td>⭐ <?= number_format($f['avg_rating'],1) ?> (<?= (int)$f['review_count'] ?>)</td>
        <td><?= $f['is_trending'] ? '🔥' : '—' ?></td>
        <td>
          <a href="<?= BASE_URL ?>admin/food-form.php?id=<?= (int)$f['food_id'] ?>" class="adm-btn adm-btn-secondary adm-btn-sm"><i class="fa-solid fa-pen"></i></a>
          <a href="?delete=<?= (int)$f['food_id'] ?>&csrf=<?= e(csrf_token()) ?>" class="adm-btn adm-btn-danger adm-btn-sm" onclick="return confirm('Delete this food permanently?');"><i class="fa-solid fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$foods): ?><tr><td colspan="8" class="muted" style="text-align:center;">No foods found.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
