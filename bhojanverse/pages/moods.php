<?php
require_once __DIR__ . '/../includes/config.php';

$page_title = 'Mood-Based Food Recommendations — BhojanVerse';
$page_description = 'Find the perfect Indian dish for your mood — happy, comfort food, energetic, healthy, rainy day, festive, or late-night cravings.';
$active_nav = 'moods';

$moods = $pdo->query("SELECT * FROM moods ORDER BY mood_id")->fetchAll();
$selectedMoodSlug = trim($_GET['mood'] ?? ($moods[0]['slug'] ?? ''));

$selectedMood = null;
foreach ($moods as $m) {
    if ($m['slug'] === $selectedMoodSlug) { $selectedMood = $m; break; }
}
if (!$selectedMood && $moods) { $selectedMood = $moods[0]; $selectedMoodSlug = $moods[0]['slug']; }

$foods = [];
if ($selectedMood) {
    $stmt = $pdo->prepare("
        SELECT f.*, s.name AS state_name FROM foods f
        LEFT JOIN states s ON f.state_id = s.state_id
        JOIN food_moods fm ON fm.food_id = f.food_id
        WHERE fm.mood_id = ?
        ORDER BY f.avg_rating DESC
    ");
    $stmt->execute([$selectedMood['mood_id']]);
    $foods = $stmt->fetchAll();
}

require_once __DIR__ . '/../includes/header.php';
?>

<main class="section--tight">
  <div class="container">
    <div class="section-head fade-up">
      <div class="copy">
        <span class="eyebrow"><i class="fa-solid fa-wand-magic-sparkles"></i> Mood Recommendations</span>
        <h2>What's your mood today?</h2>
        <p>Indian cuisine has an answer for every feeling — pick a mood and let us recommend the dish.</p>
      </div>
    </div>

    <div class="mood-rail fade-up" style="margin-bottom:2.5rem;">
      <?php foreach ($moods as $m): ?>
        <a href="?mood=<?= e($m['slug']) ?>" class="mood-chip" style="<?= $m['slug']===$selectedMoodSlug ? 'border-color:'.e($m['color_hex']).';background:'.e($m['color_hex']).'14;' : '' ?>">
          <span class="emoji"><?= e($m['emoji']) ?></span>
          <span class="label"><?= e($m['name']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if ($selectedMood): ?>
      <div class="culture-band fade-up" style="background: linear-gradient(135deg, <?= e($selectedMood['color_hex']) ?>, var(--color-dark)); margin-bottom:2.5rem;">
        <span class="eyebrow"><?= e($selectedMood['emoji']) ?> <?= e($selectedMood['name']) ?></span>
        <h2><?= e($selectedMood['description']) ?></h2>
        <p>Showing <?= count($foods) ?> dish<?= count($foods)===1?'':'es' ?> that match this mood.</p>
      </div>
    <?php endif; ?>

    <div class="grid grid-4 fade-up">
      <?php if (!$foods): ?>
        <p class="muted" style="grid-column:1/-1;text-align:center;padding:2rem;">No dishes tagged for this mood yet. Check back soon!</p>
      <?php endif; ?>
      <?php foreach ($foods as $f): include __DIR__ . '/../includes/food-card.php'; endforeach; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
