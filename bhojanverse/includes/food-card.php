<?php
/**
 * includes/food-card.php
 * Reusable food card. Expects $f (a row from `foods`, optionally joined with state_name) in scope.
 */
$isFav = false;
if (is_logged_in() && !empty($f['food_id'])) {
    static $favCache = null;
    if ($favCache === null) {
        $favStmt = $pdo->prepare("SELECT food_id FROM favorites WHERE user_id = ?");
        $favStmt->execute([current_user_id()]);
        $favCache = array_column($favStmt->fetchAll(), 'food_id');
    }
    $isFav = in_array($f['food_id'], $favCache);
}
?>
<article class="card food-card">
  <div class="thumb">
    <a href="<?= BASE_URL ?>pages/food-detail.php?slug=<?= e($f['slug']) ?>" aria-label="<?= e($f['name']) ?>">
      <img src="<?= food_image_url($f['image']) ?>" alt="<?= e($f['name']) ?>" loading="lazy" onerror="this.src='<?= BASE_URL ?>assets/images/food-placeholder.svg'">
    </a>
    <button class="save-btn <?= $isFav ? 'saved' : '' ?>" data-food-id="<?= (int)$f['food_id'] ?>" aria-label="Save to favorites">
      <i class="fa-<?= $isFav ? 'solid' : 'regular' ?> fa-heart"></i>
    </button>
  </div>
  <div class="body">
    <div class="flex-between">
      <h4><a href="<?= BASE_URL ?>pages/food-detail.php?slug=<?= e($f['slug']) ?>"><?= e($f['name']) ?></a></h4>
    </div>
    <?= food_type_badge($f['food_type']) ?>
    <p style="font-size:0.85rem;margin:0;-webkit-line-clamp:2;display:-webkit-box;-webkit-box-orient:vertical;overflow:hidden;"><?= e($f['short_description']) ?></p>
    <div class="meta-row">
      <span class="loc"><i class="fa-solid fa-location-dot"></i> <?= e($f['state_name'] ?? 'India') ?></span>
      <span><?= star_rating_html($f['avg_rating'], '0.85em') ?> <?= number_format($f['avg_rating'], 1) ?></span>
    </div>
  </div>
</article>
