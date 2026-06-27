<?php
require_once __DIR__ . '/../includes/config.php';

$page_title = 'Indian Food Culture — History, Spices, Ayurveda & Festivals | BhojanVerse';
$page_description = "Explore the history of Indian cuisine, regional food diversity, Indian spices, Ayurveda, festival foods and street food culture.";
$active_nav = 'culture';

$categoryMeta = [
    'history' => ['icon' => '📜', 'label' => 'History of Indian Cuisine'],
    'regional' => ['icon' => '🗺️', 'label' => 'Regional Food Diversity'],
    'spices' => ['icon' => '🌶️', 'label' => 'Indian Spices'],
    'ayurveda' => ['icon' => '🌿', 'label' => 'Ayurveda & Food'],
    'festival' => ['icon' => '🎊', 'label' => 'Festival Foods'],
    'street-food' => ['icon' => '🛒', 'label' => 'Street Food Culture'],
];

$articles = $pdo->query("SELECT * FROM articles WHERE status = 'published' ORDER BY article_id")->fetchAll();
$byCategory = [];
foreach ($articles as $a) { $byCategory[$a['category']][] = $a; }

require_once __DIR__ . '/../includes/header.php';
?>

<main class="section--tight">
  <div class="container">
    <div class="section-head fade-up" id="history">
      <div class="copy">
        <span class="eyebrow"><i class="fa-solid fa-book-open"></i> Food Culture</span>
        <h2>The story behind every bite</h2>
        <p>Indian food carries history, science, and ritual in equal measure. Explore the stories that shape what ends up on the plate.</p>
      </div>
    </div>

    <div class="grid grid-3 fade-up" style="margin-bottom:3rem;">
      <?php foreach ($categoryMeta as $slug => $meta): ?>
        <a href="#cat-<?= e($slug) ?>" class="culture-item" style="background:var(--color-white);border:1px solid var(--color-border);">
          <div class="icon"><?= $meta['icon'] ?></div>
          <h4 style="color:var(--color-dark);"><?= e($meta['label']) ?></h4>
          <p style="color:var(--color-text-muted);"><?= isset($byCategory[$slug]) ? count($byCategory[$slug]) : 0 ?> stor<?= (isset($byCategory[$slug]) && count($byCategory[$slug])===1) ? 'y' : 'ies' ?></p>
        </a>
      <?php endforeach; ?>
    </div>

    <?php foreach ($categoryMeta as $slug => $meta): ?>
      <?php if (empty($byCategory[$slug])) continue; ?>
      <div id="cat-<?= e($slug) ?>" style="margin-bottom:2rem;scroll-margin-top:90px;">
        <h3 style="margin-bottom:1rem;"><?= $meta['icon'] ?> <?= e($meta['label']) ?></h3>
        <?php foreach ($byCategory[$slug] as $a): ?>
          <div class="accordion-item">
            <button class="accordion-head" type="button">
              <span><?= e($a['title']) ?></span>
              <i class="fa-solid fa-chevron-down chev"></i>
            </button>
            <div class="accordion-body">
              <p style="font-weight:600;color:var(--color-dark);margin-bottom:0.8rem;"><?= e($a['excerpt']) ?></p>
              <?php foreach (explode("\n\n", $a['content']) as $para): if (!trim($para)) continue; ?>
                <p style="margin-bottom:1rem;"><?= e(trim($para)) ?></p>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
</main>

<script>
document.querySelectorAll('.accordion-head').forEach(head => {
  head.addEventListener('click', () => {
    const item = head.closest('.accordion-item');
    const body = item.querySelector('.accordion-body');
    const isOpen = item.classList.contains('open');

    // Close all in the same group for an accordion feel (optional: comment out for multi-open)
    item.classList.toggle('open');
    body.style.maxHeight = isOpen ? '0px' : body.scrollHeight + 'px';
  });
});

// Auto-open the first article on load
const firstItem = document.querySelector('.accordion-item');
if (firstItem) {
  firstItem.classList.add('open');
  firstItem.querySelector('.accordion-body').style.maxHeight = firstItem.querySelector('.accordion-body').scrollHeight + 'px';
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
