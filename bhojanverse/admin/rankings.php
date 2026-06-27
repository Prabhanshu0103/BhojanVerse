<?php
$admin_page_title = 'Rankings Engine';
$admin_active = 'rankings';
require_once __DIR__ . '/includes/admin-header.php';

if (isset($_GET['recalculate']) && verify_csrf($_GET['csrf'] ?? '')) {
    $ids = $pdo->query("SELECT food_id FROM foods")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($ids as $id) { recalculate_food_ranking($pdo, (int)$id); }
    flash_set('success', 'Rankings recalculated for all ' . count($ids) . ' foods.');
    redirect(BASE_URL . 'admin/rankings.php');
}

$foods = $pdo->query("
    SELECT f.*, s.name AS state_name FROM foods f
    LEFT JOIN states s ON f.state_id = s.state_id
    ORDER BY f.ranking_score DESC
")->fetchAll();
?>

<div class="adm-card">
  <h3>How the Ranking Engine Works</h3>
  <p class="muted">Each food's <code>ranking_score</code> is calculated as <strong>average rating × number of visible reviews</strong>. This score determines placement on the public Rankings page (Top Rated tab) and the homepage leaderboard. Scores update automatically whenever a review is submitted or moderated — use the button below only if you need to force a full recalculation (e.g. after bulk database changes).</p>
  <a href="?recalculate=1&csrf=<?= e(csrf_token()) ?>" class="adm-btn adm-btn-primary" onclick="return confirm('Recalculate ranking scores for every food?');"><i class="fa-solid fa-rotate"></i> Recalculate All Rankings</a>
</div>

<div class="adm-card">
  <table class="adm-table">
    <thead><tr><th>#</th><th>Dish</th><th>State</th><th>Avg Rating</th><th>Review Count</th><th>Ranking Score</th><th>Trending</th></tr></thead>
    <tbody>
      <?php foreach ($foods as $i => $f): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><strong><?= e($f['name']) ?></strong></td>
        <td><?= e($f['state_name'] ?? '—') ?></td>
        <td>⭐ <?= number_format($f['avg_rating'],2) ?></td>
        <td><?= (int)$f['review_count'] ?></td>
        <td><strong><?= number_format($f['ranking_score'],2) ?></strong></td>
        <td><?= $f['is_trending'] ? '🔥' : '—' ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
