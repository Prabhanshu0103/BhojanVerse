<?php
/**
 * api/favorite.php
 * POST food_id, action=add|remove
 */
require_once __DIR__ . '/../includes/config.php';
header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['status' => 'unauthenticated']);
    exit;
}

$foodId = (int)($_POST['food_id'] ?? 0);
$action = $_POST['action'] ?? 'add';
$userId = current_user_id();

if ($foodId <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid food.']);
    exit;
}

try {
    $check = $pdo->prepare("SELECT food_id FROM foods WHERE food_id = ?");
    $check->execute([$foodId]);
    if (!$check->fetch()) {
        echo json_encode(['status' => 'error', 'message' => 'Food not found.']);
        exit;
    }

    if ($action === 'remove') {
        $stmt = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND food_id = ?");
        $stmt->execute([$userId, $foodId]);
        echo json_encode(['status' => 'success', 'saved' => false]);
    } else {
        $stmt = $pdo->prepare("INSERT IGNORE INTO favorites (user_id, food_id) VALUES (?, ?)");
        $stmt->execute([$userId, $foodId]);
        echo json_encode(['status' => 'success', 'saved' => true]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Could not update favorites.']);
}
