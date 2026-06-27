<?php
/**
 * BhojanVerse — Core Bootstrap
 * Starts session, loads DB, defines global helper functions.
 * Every page should require_once this file (directly or via header.php).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

error_reporting(E_ALL);
ini_set('display_errors', '0'); // Never show raw PHP errors in production output

/* ---------------------------------------------------------
   Security helpers
--------------------------------------------------------- */
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function verify_csrf($token) {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

/* ---------------------------------------------------------
   Auth helpers
--------------------------------------------------------- */
function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function is_admin() {
    return is_logged_in() && ($_SESSION['role'] ?? '') === 'admin';
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function require_login($redirectTo = null) {
    if (!is_logged_in()) {
        $back = $redirectTo ?? $_SERVER['REQUEST_URI'];
        header('Location: ' . BASE_URL . 'pages/login.php?redirect=' . urlencode($back));
        exit;
    }
}

function require_admin() {
    if (!is_admin()) {
        header('Location: ' . BASE_URL . 'pages/login.php');
        exit;
    }
}

/* ---------------------------------------------------------
   Misc helpers
--------------------------------------------------------- */
function redirect($path) {
    header('Location: ' . $path);
    exit;
}

function flash_set($key, $msg) {
    $_SESSION['flash'][$key] = $msg;
}

function flash_get($key) {
    if (!empty($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function slugify($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

function time_ago($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    if ($diff < 2592000) return floor($diff / 86400) . 'd ago';
    return date('d M Y', strtotime($datetime));
}

function star_rating_html($rating, $size = '1em') {
    $rating = round($rating * 2) / 2; // nearest 0.5
    $html = '<span class="stars" style="font-size:' . $size . '" aria-label="' . $rating . ' out of 5 stars">';
    for ($i = 1; $i <= 5; $i++) {
        if ($rating >= $i) {
            $html .= '<i class="star full">★</i>';
        } elseif ($rating >= $i - 0.5) {
            $html .= '<i class="star half">★</i>';
        } else {
            $html .= '<i class="star empty">★</i>';
        }
    }
    $html .= '</span>';
    return $html;
}

function spice_level_label($level) {
    $map = [
        'mild' => '🌱 Mild',
        'medium' => '🌶️ Medium',
        'spicy' => '🌶️🌶️ Spicy',
        'extra-spicy' => '🌶️🌶️🌶️ Extra Spicy',
    ];
    return $map[$level] ?? e($level);
}

function food_type_badge($type) {
    $map = [
        'veg' => ['Veg', 'badge-veg'],
        'non-veg' => ['Non-Veg', 'badge-nonveg'],
        'egg' => ['Egg', 'badge-egg'],
        'vegan' => ['Vegan', 'badge-vegan'],
    ];
    [$label, $class] = $map[$type] ?? [e($type), 'badge-veg'];
    return '<span class="food-badge ' . $class . '"><i class="dot"></i>' . $label . '</span>';
}

function food_image_url($image) {
    if (!empty($image)) {
        return BASE_URL . $image;
    }
    return BASE_URL . 'assets/images/food-placeholder.svg';
}

/**
 * Ranking Engine: ranking_score = avg_rating * review_count
 * Recalculates and persists avg_rating, review_count, ranking_score for a food.
 * Call this any time a review is added, edited, deleted, or hidden/moderated.
 */
function recalculate_food_ranking(PDO $pdo, int $foodId) {
    $stmt = $pdo->prepare("SELECT COALESCE(AVG(rating),0) AS avg_r, COUNT(*) AS cnt FROM reviews WHERE food_id = ? AND status = 'visible'");
    $stmt->execute([$foodId]);
    $row = $stmt->fetch();
    $avg = round((float)$row['avg_r'], 2);
    $cnt = (int)$row['cnt'];
    $score = round($avg * $cnt, 4);

    $update = $pdo->prepare("UPDATE foods SET avg_rating = ?, review_count = ?, ranking_score = ? WHERE food_id = ?");
    $update->execute([$avg, $cnt, $score, $foodId]);
    return ['avg_rating' => $avg, 'review_count' => $cnt, 'ranking_score' => $score];
}
