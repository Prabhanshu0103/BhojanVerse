<?php
$admin_page_title = 'Manage Articles';
$admin_active = 'articles';
require_once __DIR__ . '/includes/admin-header.php';

if (isset($_GET['delete']) && verify_csrf($_GET['csrf'] ?? '')) {
    $pdo->prepare("DELETE FROM articles WHERE article_id = ?")->execute([(int)$_GET['delete']]);
    flash_set('success', 'Article deleted.');
    redirect(BASE_URL . 'admin/articles.php');
}

$articles = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC")->fetchAll();
?>

<div class="adm-toolbar">
  <span></span>
  <a href="<?= BASE_URL ?>admin/article-form.php" class="adm-btn adm-btn-primary"><i class="fa-solid fa-plus"></i> Add New Article</a>
</div>

<div class="adm-card">
  <table class="adm-table">
    <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Views</th><th>Published</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($articles as $a): ?>
      <tr>
        <td><strong><?= e($a['title']) ?></strong></td>
        <td><?= e($a['category']) ?></td>
        <td><span class="adm-badge badge-<?= e($a['status']) ?>"><?= e($a['status']) ?></span></td>
        <td><?= (int)$a['views'] ?></td>
        <td><?= time_ago($a['created_at']) ?></td>
        <td>
          <a href="<?= BASE_URL ?>admin/article-form.php?id=<?= (int)$a['article_id'] ?>" class="adm-btn adm-btn-secondary adm-btn-sm"><i class="fa-solid fa-pen"></i></a>
          <a href="?delete=<?= (int)$a['article_id'] ?>&csrf=<?= e(csrf_token()) ?>" class="adm-btn adm-btn-danger adm-btn-sm" onclick="return confirm('Delete this article?');"><i class="fa-solid fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$articles): ?><tr><td colspan="6" class="muted" style="text-align:center;">No articles yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
