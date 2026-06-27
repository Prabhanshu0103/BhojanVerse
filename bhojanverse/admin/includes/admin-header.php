<?php
/**
 * admin/includes/admin-header.php
 * Expects $admin_page_title and $admin_active to be set before include.
 */
require_once __DIR__ . '/../../includes/config.php';
require_admin();

$admin_page_title = $admin_page_title ?? 'Dashboard';
$admin_active = $admin_active ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($admin_page_title) ?> — BhojanVerse Admin</title>
<meta name="bv-base-url" content="<?= BASE_URL ?>">
<link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>assets/images/favicon.svg">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>admin/assets/css/admin.css">
</head>
<body>
<div class="adm-shell">
  <aside class="adm-sidebar" id="admSidebar">
    <div class="adm-brand">
      <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="BhojanVerse">
      <span>Bhojan<b>Verse</b><br><small style="font-size:0.6rem;font-weight:400;color:rgba(255,255,255,0.5);">ADMIN PANEL</small></span>
    </div>
    <nav class="adm-nav">
      <a href="<?= BASE_URL ?>admin/index.php" class="<?= $admin_active==='dashboard'?'active':'' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
      <div class="nav-label">Content</div>
      <a href="<?= BASE_URL ?>admin/foods.php" class="<?= $admin_active==='foods'?'active':'' ?>"><i class="fa-solid fa-bowl-rice"></i> Manage Foods</a>
      <a href="<?= BASE_URL ?>admin/articles.php" class="<?= $admin_active==='articles'?'active':'' ?>"><i class="fa-solid fa-newspaper"></i> Manage Articles</a>
      <a href="<?= BASE_URL ?>admin/rankings.php" class="<?= $admin_active==='rankings'?'active':'' ?>"><i class="fa-solid fa-trophy"></i> Rankings</a>
      <div class="nav-label">Community</div>
      <a href="<?= BASE_URL ?>admin/reviews.php" class="<?= $admin_active==='reviews'?'active':'' ?>"><i class="fa-solid fa-comments"></i> Moderate Reviews</a>
      <a href="<?= BASE_URL ?>admin/users.php" class="<?= $admin_active==='users'?'active':'' ?>"><i class="fa-solid fa-users"></i> Manage Users</a>
      <div class="nav-label">Site</div>
      <a href="<?= BASE_URL ?>index.php"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Site</a>
      <a href="<?= BASE_URL ?>includes/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>
  </aside>

  <div class="adm-main">
    <div class="adm-topbar">
      <div class="flex" style="display:flex;align-items:center;gap:0.8rem;">
        <button class="mobile-adm-toggle" id="admMobileToggle"><i class="fa-solid fa-bars"></i></button>
        <h1><?= e($admin_page_title) ?></h1>
      </div>
      <div class="adm-user">
        <img src="<?= e($_SESSION['avatar'] ?? BASE_URL.'assets/images/default-avatar.svg') ?>" alt="Admin">
        <span><?= e($_SESSION['full_name'] ?? 'Admin') ?></span>
      </div>
    </div>
    <div class="adm-content">
      <?php $flash_success = flash_get('success'); $flash_error = flash_get('error'); ?>
      <?php if ($flash_success): ?><div class="alert alert-success"><?= e($flash_success) ?></div><?php endif; ?>
      <?php if ($flash_error): ?><div class="alert alert-error"><?= e($flash_error) ?></div><?php endif; ?>
