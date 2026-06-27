<?php
$admin_page_title = 'Moderate Reviews';
$admin_active = 'reviews';
require_once __DIR__ . '/includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    $reviewId = (int)($_POST['review_id'] ?? 0);

    $stmt = $pdo->prepare("SELECT food_id FROM reviews WHERE review_id = ?");
    $stmt->execute([$reviewId]);
    $row = $stmt->fetch();

    if ($row) {
        if ($action === 'hide') {
            $pdo->prepare("UPDATE reviews SET status='hidden' WHERE review_id=?")->execute([$reviewId]);
        } elseif ($action === 'show') {
            $pdo->prepare("UPDATE reviews SET status='visible' WHERE review_id=?")->execute([$reviewId]);
        } elseif ($action === 'flag') {
            $pdo->prepare("UPDATE reviews SET status='flagged' WHERE review_id=?")->execute([$reviewId]);
        } elseif ($action === 'delete') {
            $pdo->prepare("DELETE FROM reviews WHERE review_id=?")->execute([$reviewId]);
        }
        recalculate_food_ranking($pdo, $row['food_id']);
        flash_set('success', 'Review updated.');
    }
    redirect(BASE_URL . 'admin/reviews.php');
}

$filter = $_GET['status'] ?? 'all';
$where = $filter !== 'all' ? "WHERE r.status = " . $pdo->quote($filter) : '';

$reviews = $pdo->query("
    SELECT r.*, u.full_name, u.username, f.name AS food_name, f.slug AS food_slug FROM reviews r
    JOIN users u ON u.user_id = r.user_id
    JOIN foods f ON f.food_id = r.food_id
    $where
    ORDER BY r.created_at DESC
")->fetchAll();
?>

<div class="adm-toolbar">
  <div style="display:flex;gap:0.5rem;">
    <?php foreach (['all'=>'All','visible'=>'Visible','hidden'=>'Hidden','flagged'=>'Flagged'] as $val=>$lbl): ?>
      <a href="?status=<?= $val ?>" class="adm-btn <?= $filter===$val?'adm-btn-primary':'adm-btn-secondary' ?> adm-btn-sm"><?= $lbl ?></a>
    <?php endforeach; ?>
  </div>
</div>

<div class="adm-card">
  <table class="adm-table">
    <thead><tr><th>User</th><th>Dish</th><th>Rating</th><th>Comment</th><th>Status</th><th>When</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($reviews as $r): ?>
      <tr>
        <td><?= e($r['full_name']) ?></td>
        <td><a href="<?= BASE_URL ?>pages/food-detail.php?slug=<?= e($r['food_slug']) ?>" target="_blank"><?= e($r['food_name']) ?></a></td>
        <td><?= str_repeat('★',$r['rating']) ?></td>
        <td style="max-width:240px;"><?= e(mb_strimwidth($r['comment'] ?? '', 0, 80, '…')) ?></td>
        <td><span class="adm-badge badge-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
        <td><?= time_ago($r['created_at']) ?></td>
        <td style="white-space:nowrap;">
          <form method="POST" style="display:inline;">
            <?= csrf_field() ?>
            <input type="hidden" name="review_id" value="<?= $r['review_id'] ?>">
            <?php if ($r['status'] !== 'visible'): ?><button class="adm-btn adm-btn-secondary adm-btn-sm" name="action" value="show">Show</button><?php endif; ?>
            <?php if ($r['status'] !== 'hidden'): ?><button class="adm-btn adm-btn-secondary adm-btn-sm" name="action" value="hide">Hide</button><?php endif; ?>
            <?php if ($r['status'] !== 'flagged'): ?><button class="adm-btn adm-btn-secondary adm-btn-sm" name="action" value="flag">Flag</button><?php endif; ?>
            <button class="adm-btn adm-btn-danger adm-btn-sm" name="action" value="delete" onclick="return confirm('Delete this review permanently?');"><i class="fa-solid fa-trash"></i></button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$reviews): ?><tr><td colspan="7" class="muted" style="text-align:center;">No reviews found.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
