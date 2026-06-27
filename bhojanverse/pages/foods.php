<?php
require_once __DIR__ . '/../includes/config.php';

$page_title = 'Explore Indian Foods — BhojanVerse';
$page_description = 'Search and filter hundreds of Indian dishes by state, category, dietary type, and rating.';
$active_nav = 'foods';

$states = $pdo->query("SELECT state_id, name, slug FROM states ORDER BY name")->fetchAll();
$categories = $pdo->query("SELECT category_id, name, slug FROM categories ORDER BY name")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<main class="section--tight">
  <div class="container">
    <div class="section-head fade-up">
      <div class="copy">
        <span class="eyebrow"><i class="fa-solid fa-compass"></i> Explore</span>
        <h2>Find your next favorite dish</h2>
        <p>Filter by region, category, dietary preference, or just search what you're craving.</p>
      </div>
    </div>

    <div class="filter-bar">
      <div class="filter-search input-with-icon">
        <i class="fa-solid fa-magnifying-glass icon"></i>
        <input type="text" id="filterSearch" placeholder="Search dishes, ingredients…">
      </div>
      <select id="filterState">
        <option value="">All States</option>
        <?php foreach ($states as $s): ?>
          <option value="<?= e($s['slug']) ?>"><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <select id="filterCategory">
        <option value="">All Categories</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= e($c['slug']) ?>"><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <select id="filterType">
        <option value="">Veg & Non-Veg</option>
        <option value="veg">Vegetarian</option>
        <option value="non-veg">Non-Vegetarian</option>
        <option value="egg">Egg</option>
        <option value="vegan">Vegan</option>
      </select>
      <select id="filterSort">
        <option value="rating">Sort: Top Rated</option>
        <option value="trending">Sort: Trending</option>
        <option value="reviews">Sort: Most Reviewed</option>
        <option value="name">Sort: A–Z</option>
      </select>
    </div>

    <p class="results-meta" id="resultsMeta">Loading dishes…</p>
    <div class="grid grid-4" id="foodGrid"></div>
    <div class="text-center" style="margin-top:2rem;">
      <button class="btn btn-secondary" id="loadMoreBtn" style="display:none;">Load More Dishes</button>
    </div>
  </div>
</main>

<script src="<?= BASE_URL ?>assets/js/listing.js"></script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
