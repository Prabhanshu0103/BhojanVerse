<?php
/**
 * includes/header.php
 * Expects (optional) $page_title, $page_description, $active_nav to be set
 * by the including page before requiring this file.
 */
if (!isset($pdo)) { require_once __DIR__ . '/config.php'; }

$page_title = $page_title ?? SITE_NAME . ' — India\'s Food Discovery Platform';
$page_description = $page_description ?? 'Discover Indian dishes, nutrition facts, mood-based recommendations, rankings and food culture stories on BhojanVerse.';
$active_nav = $active_nav ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_description) ?>">
<meta name="theme-color" content="#A63D2E">
<meta name="bv-base-url" content="<?= BASE_URL ?>">
<link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>assets/images/favicon.svg">

<!-- Open Graph / SEO -->
<meta property="og:title" content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_description) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="BhojanVerse">
<meta property="og:image" content="<?= BASE_URL ?>assets/images/logo.svg">
<meta name="twitter:card" content="summary_large_image">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/components.css">
</head>
<body>

<header class="site-header">
  <div class="nav-wrap">
    <a href="<?= BASE_URL ?>index.php" class="brand">
      <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="BhojanVerse logo" class="brand-mark">
      <span class="brand-name">Bhojan<span>Verse</span></span>
    </a>

    <nav class="nav-links">
      <a href="<?= BASE_URL ?>index.php" class="<?= $active_nav==='home'?'active':'' ?>">Home</a>
      <a href="<?= BASE_URL ?>pages/foods.php" class="<?= $active_nav==='foods'?'active':'' ?>">Explore Foods</a>
      <a href="<?= BASE_URL ?>pages/moods.php" class="<?= $active_nav==='moods'?'active':'' ?>">Moods</a>
      <a href="<?= BASE_URL ?>pages/rankings.php" class="<?= $active_nav==='rankings'?'active':'' ?>">Rankings</a>
      <a href="<?= BASE_URL ?>pages/culture.php" class="<?= $active_nav==='culture'?'active':'' ?>">Food Culture</a>
    </nav>

    <div class="nav-actions">
      <button class="nav-search-trigger" onclick="location.href='<?= BASE_URL ?>pages/foods.php'">
        <i class="fa-solid fa-magnifying-glass"></i> Search dishes…
      </button>

      <?php if (is_logged_in()): ?>
        <div class="user-menu">
          <button class="user-avatar-btn" id="userMenuBtn">
            <img src="<?= e($_SESSION['avatar'] ?? BASE_URL.'assets/images/default-avatar.svg') ?>" alt="Your avatar">
          </button>
          <div class="user-dropdown" id="userDropdown">
            <a href="<?= BASE_URL ?>pages/profile.php"><i class="fa-solid fa-user"></i> My Profile</a>
            <a href="<?= BASE_URL ?>pages/profile.php?tab=favorites"><i class="fa-solid fa-heart"></i> Saved Foods</a>
            <?php if (is_admin()): ?>
              <a href="<?= BASE_URL ?>admin/index.php"><i class="fa-solid fa-gauge"></i> Admin Dashboard</a>
            <?php endif; ?>
            <hr>
            <a href="<?= BASE_URL ?>includes/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
          </div>
        </div>
      <?php else: ?>
        <a href="<?= BASE_URL ?>pages/login.php" class="btn btn-ghost">Log In</a>
        <a href="<?= BASE_URL ?>pages/register.php" class="btn btn-primary btn-sm">Sign Up</a>
      <?php endif; ?>

      <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
        <span class="hamburger"><span></span><span></span><span></span></span>
      </button>
    </div>
  </div>

  <div class="mobile-nav" id="mobileNav">
    <a href="<?= BASE_URL ?>index.php">Home</a>
    <a href="<?= BASE_URL ?>pages/foods.php">Explore Foods</a>
    <a href="<?= BASE_URL ?>pages/moods.php">Moods</a>
    <a href="<?= BASE_URL ?>pages/rankings.php">Rankings</a>
    <a href="<?= BASE_URL ?>pages/culture.php">Food Culture</a>
    <?php if (is_logged_in()): ?>
      <a href="<?= BASE_URL ?>pages/profile.php">My Profile</a>
      <?php if (is_admin()): ?><a href="<?= BASE_URL ?>admin/index.php">Admin Dashboard</a><?php endif; ?>
      <a href="<?= BASE_URL ?>includes/logout.php">Logout</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>pages/login.php" class="btn btn-secondary btn-block">Log In</a>
      <a href="<?= BASE_URL ?>pages/register.php" class="btn btn-primary btn-block">Sign Up</a>
    <?php endif; ?>
  </div>
</header>

<div id="toast-container"></div>
<?php $flash_success = flash_get('success'); $flash_error = flash_get('error'); ?>
<?php if ($flash_success): ?><script>window.addEventListener('DOMContentLoaded',()=>showToast(<?= json_encode($flash_success) ?>,'success'));</script><?php endif; ?>
<?php if ($flash_error): ?><script>window.addEventListener('DOMContentLoaded',()=>showToast(<?= json_encode($flash_error) ?>,'error'));</script><?php endif; ?>
