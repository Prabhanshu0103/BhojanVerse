<?php
require_once __DIR__ . '/includes/config.php';

$page_title = 'BhojanVerse — Discover the Soul of Indian Food';
$page_description = "Explore India's regional dishes, nutrition facts, mood-based recommendations, rankings and food culture stories — all in one place.";
$active_nav = 'home';

// --- Trending foods ---
$trending = $pdo->query("
    SELECT f.*, s.name AS state_name FROM foods f
    LEFT JOIN states s ON f.state_id = s.state_id
    WHERE f.is_trending = 1 ORDER BY f.view_count DESC LIMIT 8
")->fetchAll();

// --- Top rated foods ---
$topRated = $pdo->query("
    SELECT f.*, s.name AS state_name FROM foods f
    LEFT JOIN states s ON f.state_id = s.state_id
    ORDER BY f.avg_rating DESC, f.review_count DESC LIMIT 8
")->fetchAll();

// --- Moods ---
$moods = $pdo->query("SELECT * FROM moods ORDER BY mood_id LIMIT 7")->fetchAll();

// --- States with food counts ---
$states = $pdo->query("
    SELECT s.*, COUNT(f.food_id) AS food_count FROM states s
    LEFT JOIN foods f ON f.state_id = s.state_id
    GROUP BY s.state_id ORDER BY food_count DESC LIMIT 8
")->fetchAll();

// --- Rankings preview (top 5 by ranking score) ---
$rankings = $pdo->query("
    SELECT f.*, s.name AS state_name FROM foods f
    LEFT JOIN states s ON f.state_id = s.state_id
    ORDER BY f.ranking_score DESC LIMIT 5
")->fetchAll();

// --- Stats for hero ---
$stats = [
  'foods' => $pdo->query("SELECT COUNT(*) FROM foods")->fetchColumn(),
  'states' => $pdo->query("SELECT COUNT(*) FROM states")->fetchColumn(),
  'reviews' => $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn(),
];

require_once __DIR__ . '/includes/header.php';
?>

<main>
  <!-- ============ HERO ============ -->
  <section class="hero">
    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="eyebrow"><i class="fa-solid fa-utensils"></i> India's Food Discovery Platform</span>
        <h1>Every dish tells <em>a story.</em><br>Find yours.</h1>
        <p class="lead">From street-side chaat to royal Wazwan feasts — discover the dishes, nutrition, history and culture behind India's most loved foods.</p>

        <div class="hero-search">
          <i class="fa-solid fa-magnifying-glass" style="color:var(--color-text-muted);"></i>
          <input type="text" id="heroSearchInput" placeholder="Search 'butter chicken', 'Kerala', 'spicy'…" autocomplete="off">
          <button class="btn btn-primary btn-sm" onclick="document.getElementById('heroSearchInput').dispatchEvent(new Event('search-submit'))">Search</button>
        </div>
        <div id="hero-search-results"><div class="search-dropdown" id="heroSearchDropdown"></div></div>

        <div class="hero-actions" style="margin-top:1.5rem;">
          <a href="<?= BASE_URL ?>pages/moods.php" class="btn btn-gold"><i class="fa-solid fa-wand-magic-sparkles"></i> Find by Mood</a>
          <a href="<?= BASE_URL ?>pages/rankings.php" class="btn btn-secondary"><i class="fa-solid fa-trophy"></i> See Rankings</a>
        </div>

        <div class="hero-stats">
          <div class="stat"><strong><?= (int)$stats['foods'] ?>+</strong><span>Dishes Documented</span></div>
          <div class="stat"><strong><?= (int)$stats['states'] ?></strong><span>States Covered</span></div>
          <div class="stat"><strong><?= (int)$stats['reviews'] ?>+</strong><span>Community Reviews</span></div>
        </div>
      </div>

      <div class="hero-visual">
        <div class="hero-plate p1"><img src="https://images.unsplash.com/photo-1631452180519-c014fe946bc7?w=600&q=80" alt="Indian thali"></div>
        <div class="hero-plate p2"><img src="https://images.unsplash.com/photo-1567188040759-fb8a883dc6d8?w=400&q=80" alt="Biryani"></div>
        <div class="hero-plate p3"><img src="https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=300&q=80" alt="Street food"></div>
      </div>
    </div>
  </section>

  <!-- ============ MOOD RECOMMENDATIONS ============ -->
  <section class="section section--tight">
    <div class="container">
      <div class="section-head fade-up">
        <div class="copy">
          <span class="eyebrow">How are you feeling?</span>
          <h2>Eat by mood, not just menu</h2>
          <p>Tell us your mood, we'll tell you what to eat. Indian food has a dish for every feeling.</p>
        </div>
        <a href="<?= BASE_URL ?>pages/moods.php" class="btn btn-secondary">All Moods <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="mood-rail fade-up">
        <?php foreach ($moods as $m): ?>
          <a href="<?= BASE_URL ?>pages/moods.php?mood=<?= e($m['slug']) ?>" class="mood-chip" style="border-color: <?= e($m['color_hex']) ?>33;">
            <span class="emoji"><?= e($m['emoji']) ?></span>
            <span class="label"><?= e($m['name']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ TRENDING FOODS ============ -->
  <section class="section section--tight section--alt">
    <div class="container">
      <div class="section-head fade-up">
        <div class="copy">
          <span class="eyebrow"><i class="fa-solid fa-fire"></i> Hot Right Now</span>
          <h2>Trending across India</h2>
          <p>The dishes everyone's talking about this season.</p>
        </div>
        <a href="<?= BASE_URL ?>pages/foods.php?sort=trending" class="btn btn-secondary">View All <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="rail fade-up">
        <?php foreach ($trending as $f): include __DIR__ . '/includes/food-card.php'; endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ TOP RATED ============ -->
  <section class="section section--tight">
    <div class="container">
      <div class="section-head fade-up">
        <div class="copy">
          <span class="eyebrow"><i class="fa-solid fa-star"></i> Community Favorites</span>
          <h2>Top-rated dishes</h2>
          <p>Ranked by real reviews from India's foodie community.</p>
        </div>
        <a href="<?= BASE_URL ?>pages/rankings.php" class="btn btn-secondary">Full Rankings <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="rail fade-up">
        <?php foreach ($topRated as $f): include __DIR__ . '/includes/food-card.php'; endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ EXPLORE BY STATE ============ -->
  <section class="section section--tight section--alt">
    <div class="container">
      <div class="section-head fade-up">
        <div class="copy">
          <span class="eyebrow"><i class="fa-solid fa-map-location-dot"></i> 18 States & Counting</span>
          <h2>Explore by region</h2>
          <p>India's cuisine changes every few hundred kilometers. Start exploring.</p>
        </div>
        <a href="<?= BASE_URL ?>pages/foods.php" class="btn btn-secondary">Browse All <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="grid grid-4 fade-up">
        <?php foreach ($states as $s): ?>
          <a href="<?= BASE_URL ?>pages/foods.php?state=<?= e($s['slug']) ?>" class="state-card">
            <img src="https://source.unsplash.com/400x400/?india,<?= urlencode($s['name']) ?>,food" alt="<?= e($s['name']) ?> cuisine" loading="lazy" onerror="this.src='<?= BASE_URL ?>assets/images/food-placeholder.svg'">
            <div class="overlay">
              <h4><?= e($s['name']) ?></h4>
              <span><?= (int)$s['food_count'] ?> dishes · <?= e($s['region']) ?> India</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ RANKINGS PREVIEW ============ -->
  <section class="section section--tight">
    <div class="container">
      <div class="section-head fade-up">
        <div class="copy">
          <span class="eyebrow"><i class="fa-solid fa-trophy"></i> The Leaderboard</span>
          <h2>India's highest ranked foods</h2>
          <p>Calculated from average rating × review count, updated live.</p>
        </div>
        <a href="<?= BASE_URL ?>pages/rankings.php" class="btn btn-secondary">See Full Rankings <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="fade-up">
        <?php foreach ($rankings as $i => $f): ?>
          <a href="<?= BASE_URL ?>pages/food-detail.php?slug=<?= e($f['slug']) ?>" class="rank-row">
            <span class="rank-num">#<?= $i + 1 ?></span>
            <img src="<?= food_image_url($f['image']) ?>" alt="<?= e($f['name']) ?>" loading="lazy">
            <div class="rank-info">
              <h4><?= e($f['name']) ?></h4>
              <span class="muted" style="font-size:0.82rem;"><?= e($f['state_name'] ?? 'India') ?> · <?= star_rating_html($f['avg_rating'],'0.85em') ?> <?= number_format($f['avg_rating'],1) ?> (<?= (int)$f['review_count'] ?> reviews)</span>
            </div>
            <i class="fa-solid fa-chevron-right muted"></i>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ FOOD CULTURE HIGHLIGHTS ============ -->
  <section class="section section--tight">
    <div class="container">
      <div class="culture-band fade-up">
        <span class="eyebrow"><i class="fa-solid fa-book-open"></i> Food Culture</span>
        <h2>More than a meal — it's memory, ritual, and identity</h2>
        <p style="max-width:560px;">From Ayurvedic principles to festival feasts, Indian food carries centuries of history in every bite.</p>
        <div class="culture-grid">
          <div class="culture-item">
            <div class="icon">📜</div>
            <h4>3000 Years of History</h4>
            <p>Trace Indian cuisine from Vedic-era grains to Mughal kitchens and colonial-era fusion.</p>
          </div>
          <div class="culture-item">
            <div class="icon">🌿</div>
            <h4>Ayurveda & Food</h4>
            <p>Six tastes, three doshas — how ancient food science still shapes Indian kitchens today.</p>
          </div>
          <div class="culture-item">
            <div class="icon">🎊</div>
            <h4>Festival Foods</h4>
            <p>Every festival has its own dish — modak for Ganesh Chaturthi, til laddu for Sankranti.</p>
          </div>
        </div>
        <a href="<?= BASE_URL ?>pages/culture.php" class="btn btn-gold" style="margin-top:2rem;">Explore Food Culture <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </section>

  <!-- ============ CTA ============ -->
  <section class="section">
    <div class="container">
      <div class="cta-band fade-up">
        <h2>Got a dish that deserves the spotlight?</h2>
        <p>Join the BhojanVerse community to rate dishes, write reviews, and save your favorites.</p>
        <?php if (!is_logged_in()): ?>
          <a href="<?= BASE_URL ?>pages/register.php" class="btn" style="background:#fff;color:var(--color-primary);">Join BhojanVerse Free</a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>pages/foods.php" class="btn" style="background:#fff;color:var(--color-primary);">Start Exploring</a>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<script src="<?= BASE_URL ?>assets/js/search.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
