<?php
require_once __DIR__ . '/../includes/config.php';

$page_title = 'Food Rankings — Top Rated & Trending Indian Dishes | BhojanVerse';
$page_description = "India's food leaderboard — top rated dishes, trending foods, most reviewed, best street food, and state-wise rankings.";
$active_nav = 'rankings';

$topRated = $pdo->query("
    SELECT f.*, s.name AS state_name FROM foods f LEFT JOIN states s ON f.state_id = s.state_id
    ORDER BY f.ranking_score DESC, f.avg_rating DESC LIMIT 10
")->fetchAll();

$trending = $pdo->query("
    SELECT f.*, s.name AS state_name FROM foods f LEFT JOIN states s ON f.state_id = s.state_id
    WHERE f.is_trending = 1 ORDER BY f.view_count DESC LIMIT 10
")->fetchAll();

$mostReviewed = $pdo->query("
    SELECT f.*, s.name AS state_name FROM foods f LEFT JOIN states s ON f.state_id = s.state_id
    ORDER BY f.review_count DESC LIMIT 10
")->fetchAll();

$streetFood = $pdo->query("
    SELECT f.*, s.name AS state_name FROM foods f LEFT JOIN states s ON f.state_id = s.state_id
    WHERE f.is_street_food = 1 ORDER BY f.avg_rating DESC LIMIT 10
")->fetchAll();

$states = $pdo->query("SELECT state_id, name, slug FROM states ORDER BY name")->fetchAll();
$selectedStateSlug = trim($_GET['state'] ?? ($states[0]['slug'] ?? ''));
$stateWise = [];
if ($selectedStateSlug) {
    $stmt = $pdo->prepare("
        SELECT f.*, s.name AS state_name FROM foods f
        JOIN states s ON f.state_id = s.state_id
        WHERE s.slug = ? ORDER BY f.avg_rating DESC LIMIT 10
    ");
    $stmt->execute([$selectedStateSlug]);
    $stateWise = $stmt->fetchAll();
}

require_once __DIR__ . '/../includes/header.php';

function render_rank_list($foods) {
    if (!$foods) { echo '<p class="muted" style="padding:1rem;">No dishes found in this ranking yet.</p>'; return; }
    foreach ($foods as $i => $f) {
        echo '<a href="' . BASE_URL . 'pages/food-detail.php?slug=' . e($f['slug']) . '" class="rank-row">';
        echo '<span class="rank-num">#' . ($i+1) . '</span>';
        echo '<img src="' . food_image_url($f['image']) . '" alt="' . e($f['name']) . '" loading="lazy">';
        echo '<div class="rank-info"><h4>' . e($f['name']) . '</h4>';
        echo '<span class="muted" style="font-size:0.82rem;">' . e($f['state_name'] ?? 'India') . ' · ' . star_rating_html($f['avg_rating'],'0.85em') . ' ' . number_format($f['avg_rating'],1) . ' (' . (int)$f['review_count'] . ' reviews)</span></div>';
        echo '<i class="fa-solid fa-chevron-right muted"></i></a>';
    }
}
?>

<main class="section--tight">
  <div class="container">
    <div class="section-head fade-up">
      <div class="copy">
        <span class="eyebrow"><i class="fa-solid fa-trophy"></i> The Leaderboard</span>
        <h2>India's food rankings</h2>
        <p>Powered by our ranking engine: <strong>average rating × review count</strong>, updated live as reviews come in.</p>
      </div>
    </div>

    <div class="tab-bar" id="rankTabs">
      <button class="tab-btn active" data-tab="top-rated">Top Rated</button>
      <button class="tab-btn" data-tab="trending">Trending</button>
      <button class="tab-btn" data-tab="most-reviewed">Most Reviewed</button>
      <button class="tab-btn" data-tab="street" id="street">Best Street Food</button>
      <button class="tab-btn" data-tab="state-wise">State-wise</button>
    </div>

    <div class="tab-panel active" data-panel="top-rated"><?php render_rank_list($topRated); ?></div>
    <div class="tab-panel" data-panel="trending"><?php render_rank_list($trending); ?></div>
    <div class="tab-panel" data-panel="most-reviewed"><?php render_rank_list($mostReviewed); ?></div>
    <div class="tab-panel" data-panel="street"><?php render_rank_list($streetFood); ?></div>
    <div class="tab-panel" data-panel="state-wise">
      <div class="filter-bar" style="margin-bottom:1.5rem;">
        <select id="stateRankSelect">
          <?php foreach ($states as $s): ?>
            <option value="<?= e($s['slug']) ?>" <?= $s['slug']===$selectedStateSlug?'selected':'' ?>><?= e($s['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div id="stateWiseList"><?php render_rank_list($stateWise); ?></div>
    </div>
  </div>
</main>

<script>
document.querySelectorAll('#rankTabs .tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('#rankTabs .tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.querySelector(`.tab-panel[data-panel="${btn.dataset.tab}"]`).classList.add('active');
  });
});

// If the URL has a ?state= param, this is a reload from the state-wise selector — keep that tab active
if (new URLSearchParams(window.location.search).has('state')) {
  document.querySelectorAll('#rankTabs .tab-btn').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
  document.querySelector('#rankTabs .tab-btn[data-tab="state-wise"]').classList.add('active');
  document.querySelector('.tab-panel[data-panel="state-wise"]').classList.add('active');
}

const stateSelect = document.getElementById('stateRankSelect');
stateSelect.addEventListener('change', () => {
  const url = new URL(window.location);
  url.searchParams.set('state', stateSelect.value);
  window.location.href = url.toString();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
