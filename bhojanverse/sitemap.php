<?php
/**
 * sitemap.php — Dynamic XML sitemap.
 * Point search engines to /sitemap.php (or rewrite /sitemap.xml to this file via .htaccess).
 */
require_once __DIR__ . '/includes/config.php';
header('Content-Type: application/xml; charset=utf-8');

$foods = $pdo->query("SELECT slug, updated_at FROM foods")->fetchAll();
$articles = $pdo->query("SELECT slug, updated_at FROM articles WHERE status = 'published'")->fetchAll();

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

$staticPages = [
    'index.php' => 1.0,
    'pages/foods.php' => 0.9,
    'pages/moods.php' => 0.8,
    'pages/rankings.php' => 0.8,
    'pages/culture.php' => 0.8,
    'pages/login.php' => 0.3,
    'pages/register.php' => 0.3,
];

foreach ($staticPages as $path => $priority) {
    echo "  <url><loc>" . e(BASE_URL . $path) . "</loc><priority>$priority</priority></url>\n";
}

foreach ($foods as $f) {
    echo "  <url><loc>" . e(BASE_URL . 'pages/food-detail.php?slug=' . $f['slug']) . "</loc>";
    echo "<lastmod>" . date('Y-m-d', strtotime($f['updated_at'])) . "</lastmod><priority>0.7</priority></url>\n";
}

foreach ($articles as $a) {
    echo "  <url><loc>" . e(BASE_URL . 'pages/culture.php#cat-' . $a['slug']) . "</loc>";
    echo "<lastmod>" . date('Y-m-d', strtotime($a['updated_at'])) . "</lastmod><priority>0.5</priority></url>\n";
}

echo '</urlset>';
