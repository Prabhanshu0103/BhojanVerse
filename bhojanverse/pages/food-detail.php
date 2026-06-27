<?php
require_once __DIR__ . '/../includes/config.php';

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') { redirect(BASE_URL . 'pages/foods.php'); }

$stmt = $pdo->prepare("
    SELECT f.*, s.name AS state_name, s.slug AS state_slug, s.region, c.name AS category_name, c.slug AS category_slug
    FROM foods f
    LEFT JOIN states s ON f.state_id = s.state_id
    LEFT JOIN categories c ON f.category_id = c.category_id
    WHERE f.slug = ?
    LIMIT 1
");
$stmt->execute([$slug]);
$food = $stmt->fetch();

if (!$food) {
    http_response_code(404);
    $page_title = 'Dish Not Found — BhojanVerse';
    require_once __DIR__ . '/../includes/header.php';
    echo '<main class="section text-center"><div class="container"><h2>This dish wandered off the menu.</h2><p class="muted">We couldn\'t find what you were looking for.</p><a href="' . BASE_URL . 'pages/foods.php" class="btn btn-primary">Browse All Foods</a></div></main>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

// Track a view
$pdo->prepare("UPDATE foods SET view_count = view_count + 1 WHERE food_id = ?")->execute([$food['food_id']]);

// Moods tagged to this food
$moodStmt = $pdo->prepare("
    SELECT m.* FROM moods m
    JOIN food_moods fm ON fm.mood_id = m.mood_id
    WHERE fm.food_id = ?
");
$moodStmt->execute([$food['food_id']]);
$foodMoods = $moodStmt->fetchAll();

// Reviews
$reviewStmt = $pdo->prepare("
    SELECT r.*, u.full_name, u.username, u.avatar FROM reviews r
    JOIN users u ON u.user_id = r.user_id
    WHERE r.food_id = ? AND r.status = 'visible'
    ORDER BY r.created_at DESC LIMIT 20
");
$reviewStmt->execute([$food['food_id']]);
$reviews = $reviewStmt->fetchAll();

// Has the current user already reviewed?
$userReview = null;
if (is_logged_in()) {
    $ur = $pdo->prepare("SELECT * FROM reviews WHERE food_id = ? AND user_id = ?");
    $ur->execute([$food['food_id'], current_user_id()]);
    $userReview = $ur->fetch();
}

// Similar foods (same category or state, excluding self)
$similarStmt = $pdo->prepare("
    SELECT f.*, s.name AS state_name FROM foods f
    LEFT JOIN states s ON f.state_id = s.state_id
    WHERE f.food_id != ? AND (f.category_id = ? OR f.state_id = ?)
    ORDER BY f.avg_rating DESC LIMIT 4
");
$similarStmt->execute([$food['food_id'], $food['category_id'], $food['state_id']]);
$similar = $similarStmt->fetchAll();

$ingredientsList = array_map('trim', explode(',', $food['ingredients'] ?? ''));

// Has the current user favorited this dish?
$isFavNow = false;
if (is_logged_in()) {
    $favCheck = $pdo->prepare("SELECT 1 FROM favorites WHERE user_id = ? AND food_id = ?");
    $favCheck->execute([current_user_id(), $food['food_id']]);
    $isFavNow = (bool)$favCheck->fetchColumn();
}

$page_title = $food['name'] . ' — Nutrition, History & Reviews | BhojanVerse';
$page_description = $food['short_description'] ?: ('Discover ' . $food['name'] . ', a dish from ' . ($food['state_name'] ?? 'India') . '. Nutrition facts, ingredients, history and reviews.');
require_once __DIR__ . '/../includes/header.php';
?>

<main class="section--tight">
  <div class="container">
    <nav class="muted" style="font-size:0.82rem;margin-bottom:1.2rem;">
      <a href="<?= BASE_URL ?>index.php">Home</a> /
      <a href="<?= BASE_URL ?>pages/foods.php">Foods</a> /
      <span><?= e($food['name']) ?></span>
    </nav>

    <div class="detail-hero">
      <div class="img-wrap">
        <img src="<?= food_image_url($food['image']) ?>" alt="<?= e($food['name']) ?>" onerror="this.src='<?= BASE_URL ?>assets/images/food-placeholder.svg'">
      </div>
      <div>
        <span class="eyebrow"><?= e($food['category_name'] ?? 'Indian Dish') ?></span>
        <h1><?= e($food['name']) ?></h1>
        <p class="lead"><?= e($food['short_description']) ?></p>

        <div class="detail-tags">
          <?= food_type_badge($food['food_type']) ?>
          <span class="pill"><?= spice_level_label($food['spice_level']) ?></span>
          <?php if ($food['state_name']): ?>
            <span class="pill"><i class="fa-solid fa-location-dot"></i> <?= e($food['state_name']) ?></span>
          <?php endif; ?>
          <?php if ($food['is_street_food']): ?><span class="pill">🛒 Street Food</span><?php endif; ?>
        </div>

        <div class="flex gap-md" style="align-items:center;margin:1.2rem 0;">
          <?= star_rating_html($food['avg_rating'], '1.3em') ?>
          <strong style="font-size:1.1rem;"><?= number_format($food['avg_rating'], 1) ?></strong>
          <span class="muted">(<?= (int)$food['review_count'] ?> reviews)</span>
        </div>

        <div class="flex gap-sm">
          <button class="btn <?= $isFavNow ? 'btn-primary' : 'btn-secondary' ?> save-btn" id="detailSaveBtn" data-food-id="<?= (int)$food['food_id'] ?>">
            <i class="fa-<?= $isFavNow ? 'solid' : 'regular' ?> fa-heart"></i> <span id="detailSaveLabel"><?= $isFavNow ? 'Saved' : 'Save Dish' ?></span>
          </button>
          <button class="btn btn-secondary" onclick="document.getElementById('reviewsTab').scrollIntoView({behavior:'smooth'})">
            <i class="fa-solid fa-comment"></i> Write a Review
          </button>
        </div>

        <?php if ($food['prep_time_minutes']): ?>
          <p class="muted" style="margin-top:1rem;font-size:0.85rem;"><i class="fa-regular fa-clock"></i> Typical prep time: <?= (int)$food['prep_time_minutes'] ?> minutes</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Nutrition -->
    <h3 style="margin-top:2.5rem;">Nutrition Facts <span class="muted" style="font-size:0.8rem;font-weight:400;">(per serving)</span></h3>
    <div class="nutrition-grid">
      <div class="nutri-box"><strong><?= $food['calories'] ? number_format($food['calories']) : '—' ?></strong><span>Calories (kcal)</span></div>
      <div class="nutri-box"><strong><?= $food['protein_g'] ? number_format($food['protein_g'],1) : '—' ?>g</strong><span>Protein</span></div>
      <div class="nutri-box"><strong><?= $food['carbs_g'] ? number_format($food['carbs_g'],1) : '—' ?>g</strong><span>Carbohydrates</span></div>
      <div class="nutri-box"><strong><?= $food['fat_g'] ? number_format($food['fat_g'],1) : '—' ?>g</strong><span>Fat</span></div>
    </div>

    <!-- Tabs -->
    <div class="tab-bar" id="detailTabs">
      <button class="tab-btn active" data-tab="overview">Overview</button>
      <button class="tab-btn" data-tab="ingredients">Ingredients</button>
      <button class="tab-btn" data-tab="history">History & Culture</button>
      <button class="tab-btn" data-tab="reviews" id="reviewsTab">Reviews (<?= (int)$food['review_count'] ?>)</button>
      <?php if ($similar): ?><button class="tab-btn" data-tab="similar">Similar Foods</button><?php endif; ?>
    </div>

    <div class="tab-panel active" data-panel="overview">
      <p><?= nl2br(e($food['description'])) ?></p>
      <?php if ($foodMoods): ?>
        <h4 style="margin-top:1.5rem;">Perfect for these moods</h4>
        <div class="flex gap-sm" style="flex-wrap:wrap;margin-top:0.6rem;">
          <?php foreach ($foodMoods as $m): ?>
            <a href="<?= BASE_URL ?>pages/moods.php?mood=<?= e($m['slug']) ?>" class="pill"><?= e($m['emoji']) ?> <?= e($m['name']) ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="tab-panel" data-panel="ingredients">
      <div class="grid grid-3">
        <?php foreach ($ingredientsList as $ing): if (!$ing) continue; ?>
          <div class="card" style="padding:0.9rem 1.1rem;display:flex;align-items:center;gap:0.6rem;box-shadow:none;">
            <i class="fa-solid fa-check-circle" style="color:var(--color-success);"></i> <?= e($ing) ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="tab-panel" data-panel="history">
      <h4>Origins & History</h4>
      <p><?= nl2br(e($food['history'])) ?></p>
      <?php if ($food['festival_association']): ?>
        <h4 style="margin-top:1.3rem;">Festival Association</h4>
        <p><i class="fa-solid fa-star" style="color:var(--color-accent-gold);"></i> <?= e($food['festival_association']) ?></p>
      <?php endif; ?>
    </div>

    <div class="tab-panel" data-panel="reviews">
      <?php if (is_logged_in()): ?>
        <div class="card" style="padding:1.5rem;margin-bottom:1.5rem;box-shadow:none;border:1.5px solid var(--color-border);">
          <h4><?= $userReview ? 'Update your review' : 'Write a review' ?></h4>
          <form id="reviewForm">
            <?= csrf_field() ?>
            <input type="hidden" name="food_id" value="<?= (int)$food['food_id'] ?>">
            <div class="field">
              <label>Your rating</label>
              <div id="starInput" style="font-size:1.6rem;color:#E0D8C8;cursor:pointer;">
                <?php for ($i=1;$i<=5;$i++): ?><i class="fa-solid fa-star star-pick" data-value="<?= $i ?>" style="<?= ($userReview && $userReview['rating']>=$i) ? 'color:var(--color-accent-gold)' : '' ?>"></i><?php endfor; ?>
              </div>
              <input type="hidden" name="rating" id="ratingInput" value="<?= $userReview['rating'] ?? '' ?>">
            </div>
            <div class="field">
              <label for="comment">Your review</label>
              <textarea name="comment" id="comment" placeholder="What did you think of this dish?"><?= e($userReview['comment'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><?= $userReview ? 'Update Review' : 'Submit Review' ?></button>
            <span id="reviewFormMsg" class="field-error"></span>
          </form>
        </div>
      <?php else: ?>
        <div class="alert alert-info"><i class="fa-solid fa-circle-info"></i> <a href="<?= BASE_URL ?>pages/login.php" style="font-weight:700;">Log in</a> to write a review.</div>
      <?php endif; ?>

      <div id="reviewsList">
        <?php if (!$reviews): ?>
          <p class="muted">No reviews yet. Be the first to share your experience!</p>
        <?php endif; ?>
        <?php foreach ($reviews as $r): ?>
          <div class="review-item">
            <img src="<?= e($r['avatar'] ? BASE_URL.$r['avatar'] : BASE_URL.'assets/images/default-avatar.svg') ?>" class="avatar" alt="<?= e($r['full_name']) ?>">
            <div>
              <div class="flex-between" style="gap:1rem;">
                <span class="rname"><?= e($r['full_name']) ?></span>
                <span class="rdate"><?= time_ago($r['created_at']) ?></span>
              </div>
              <?= star_rating_html($r['rating'], '0.85em') ?>
              <?php if ($r['comment']): ?><p class="rcomment"><?= e($r['comment']) ?></p><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ($similar): ?>
    <div class="tab-panel" data-panel="similar">
      <div class="grid grid-4">
        <?php foreach ($similar as $f): include __DIR__ . '/../includes/food-card.php'; endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</main>

<script>
// Detail page save button: sync label + button style with the generic heart toggle
const detailSaveBtn = document.getElementById('detailSaveBtn');
if (detailSaveBtn) {
  detailSaveBtn.addEventListener('click', () => {
    // initFavoriteButtons() (main.js) already handles the actual API call + icon swap.
    // We just sync this button's extra label/classes shortly after, once the toggle resolves.
    setTimeout(() => {
      const saved = detailSaveBtn.classList.contains('saved');
      detailSaveBtn.classList.toggle('btn-primary', saved);
      detailSaveBtn.classList.toggle('btn-secondary', !saved);
      document.getElementById('detailSaveLabel').textContent = saved ? 'Saved' : 'Save Dish';
    }, 250);
  });
}

// Tab switching
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.querySelector(`.tab-panel[data-panel="${btn.dataset.tab}"]`).classList.add('active');
  });
});

// Star rating picker
const starPicks = document.querySelectorAll('.star-pick');
const ratingInput = document.getElementById('ratingInput');
starPicks.forEach(star => {
  star.addEventListener('click', () => {
    const val = parseInt(star.dataset.value);
    ratingInput.value = val;
    starPicks.forEach(s => s.style.color = parseInt(s.dataset.value) <= val ? 'var(--color-accent-gold)' : '#E0D8C8');
  });
});

// Review form submission
const reviewForm = document.getElementById('reviewForm');
if (reviewForm) {
  reviewForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const msgEl = document.getElementById('reviewFormMsg');
    if (!ratingInput.value) { msgEl.textContent = 'Please select a star rating.'; return; }
    msgEl.textContent = '';
    const formData = new FormData(reviewForm);
    try {
      const res = await fetch('<?= BASE_URL ?>api/review.php', { method: 'POST', body: formData });
      const data = await res.json();
      if (data.status === 'unauthenticated') {
        showToast('Please log in to submit a review.', 'error');
        return;
      }
      if (data.status === 'success') {
        showToast(data.message, 'success');
        setTimeout(() => window.location.reload(), 900);
      } else {
        msgEl.textContent = data.message || 'Could not submit review.';
      }
    } catch (err) {
      msgEl.textContent = 'Network error. Please try again.';
    }
  });
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
