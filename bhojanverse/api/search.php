<?php
/**
 * api/search.php
 * AJAX live-search endpoint used by hero search and listing page.
 * GET ?q=keyword&limit=8
 */
require_once __DIR__ . '/../includes/config.php';
header('Content-Type: application/json');

$q = trim($_GET['q'] ?? '');
$limit = min((int)($_GET['limit'] ?? 8), 20);

if ($q === '' || mb_strlen($q) < 2) {
    echo json_encode(['status' => 'success', 'results' => []]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT f.food_id, f.name, f.slug, f.image, f.food_type, f.avg_rating,
               s.name AS state_name, c.name AS category_name
        FROM foods f
        LEFT JOIN states s ON f.state_id = s.state_id
        LEFT JOIN categories c ON f.category_id = c.category_id
        WHERE f.name LIKE ? OR f.short_description LIKE ? OR f.ingredients LIKE ?
        ORDER BY f.avg_rating DESC, f.review_count DESC
        LIMIT ?
    ");
    $like = '%' . $q . '%';
    $stmt->bindValue(1, $like, PDO::PARAM_STR);
    $stmt->bindValue(2, $like, PDO::PARAM_STR);
    $stmt->bindValue(3, $like, PDO::PARAM_STR);
    $stmt->bindValue(4, $limit, PDO::PARAM_INT);
    $stmt->execute();
    $results = $stmt->fetchAll();

    foreach ($results as &$r) {
        $r['image_url'] = food_image_url($r['image']);
        $r['detail_url'] = BASE_URL . 'pages/food-detail.php?slug=' . $r['slug'];
    }

    echo json_encode(['status' => 'success', 'results' => $results]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Search failed. Please try again.']);
}
