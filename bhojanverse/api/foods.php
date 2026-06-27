<?php
/**
 * api/foods.php
 * GET: q, state, category, type, sort, page
 * Returns paginated, filtered food cards as JSON (HTML pre-rendered per card for simplicity/SEO consistency).
 */
require_once __DIR__ . '/../includes/config.php';
header('Content-Type: application/json');

$q        = trim($_GET['q'] ?? '');
$state    = trim($_GET['state'] ?? '');
$category = trim($_GET['category'] ?? '');
$type     = trim($_GET['type'] ?? '');
$sort     = trim($_GET['sort'] ?? 'rating');
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 12;
$offset   = ($page - 1) * $perPage;

$where = [];
$params = [];

if ($q !== '') {
    $where[] = "(f.name LIKE ? OR f.short_description LIKE ? OR f.ingredients LIKE ?)";
    $like = '%' . $q . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
}
if ($state !== '') {
    $where[] = "s.slug = ?";
    $params[] = $state;
}
if ($category !== '') {
    $where[] = "c.slug = ?";
    $params[] = $category;
}
if ($type !== '') {
    $where[] = "f.food_type = ?";
    $params[] = $type;
}

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$orderSql = match ($sort) {
    'trending' => 'f.is_trending DESC, f.view_count DESC',
    'reviews'  => 'f.review_count DESC',
    'name'     => 'f.name ASC',
    default    => 'f.avg_rating DESC, f.review_count DESC',
};

try {
    $countStmt = $pdo->prepare("
        SELECT COUNT(*) FROM foods f
        LEFT JOIN states s ON f.state_id = s.state_id
        LEFT JOIN categories c ON f.category_id = c.category_id
        $whereSql
    ");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    $sql = "
        SELECT f.*, s.name AS state_name, c.name AS category_name
        FROM foods f
        LEFT JOIN states s ON f.state_id = s.state_id
        LEFT JOIN categories c ON f.category_id = c.category_id
        $whereSql
        ORDER BY $orderSql
        LIMIT $perPage OFFSET $offset
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $foods = $stmt->fetchAll();

    $favIds = [];
    if (is_logged_in()) {
        $favStmt = $pdo->prepare("SELECT food_id FROM favorites WHERE user_id = ?");
        $favStmt->execute([current_user_id()]);
        $favIds = array_column($favStmt->fetchAll(), 'food_id');
    }

    $cards = [];
    foreach ($foods as $f) {
        $isFav = in_array($f['food_id'], $favIds);
        $cards[] = [
            'food_id' => $f['food_id'],
            'name' => $f['name'],
            'slug' => $f['slug'],
            'short_description' => $f['short_description'],
            'food_type' => $f['food_type'],
            'avg_rating' => $f['avg_rating'],
            'review_count' => $f['review_count'],
            'state_name' => $f['state_name'],
            'image_url' => food_image_url($f['image']),
            'detail_url' => BASE_URL . 'pages/food-detail.php?slug=' . $f['slug'],
            'is_favorite' => $isFav,
        ];
    }

    echo json_encode([
        'status' => 'success',
        'foods' => $cards,
        'total' => $total,
        'page' => $page,
        'has_more' => ($offset + $perPage) < $total,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Could not load foods.']);
}
