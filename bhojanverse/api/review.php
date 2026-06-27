<?php
/**
 * api/review.php
 * POST food_id, rating (1-5), comment
 * Inserts a review, then recalculates avg_rating / review_count / ranking_score for that food.
 */
require_once __DIR__ . '/../includes/config.php';
header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['status' => 'unauthenticated']);
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    echo json_encode(['status' => 'error', 'message' => 'Security token expired. Refresh and try again.']);
    exit;
}

$foodId  = (int)($_POST['food_id'] ?? 0);
$rating  = (int)($_POST['rating'] ?? 0);
$comment = trim($_POST['comment'] ?? '');
$userId  = current_user_id();

if ($foodId <= 0 || $rating < 1 || $rating > 5) {
    echo json_encode(['status' => 'error', 'message' => 'Please provide a valid rating.']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO reviews (food_id, user_id, rating, comment)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment), updated_at = NOW()
    ");
    $stmt->execute([$foodId, $userId, $rating, $comment ?: null]);

    recalculate_food_ranking($pdo, $foodId);

    $stmt = $pdo->prepare("SELECT avg_rating, review_count FROM foods WHERE food_id = ?");
    $stmt->execute([$foodId]);
    $food = $stmt->fetch();

    echo json_encode([
        'status' => 'success',
        'avg_rating' => $food['avg_rating'],
        'review_count' => $food['review_count'],
        'message' => 'Thanks for your review!'
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Could not submit review.']);
}
