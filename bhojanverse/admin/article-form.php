<?php
$admin_page_title = 'Add / Edit Article';
$admin_active = 'articles';
require_once __DIR__ . '/includes/admin-header.php';

$articleId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = ['title'=>'','category'=>'general','excerpt'=>'','content'=>'','status'=>'published','cover_image'=>''];

if ($articleId) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE article_id = ?");
    $stmt->execute([$articleId]);
    $existing = $stmt->fetch();
    if ($existing) { $article = array_merge($article, $existing); }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token expired. Please try again.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $slug = slugify($title);
        $category = $_POST['category'] ?? 'general';
        $excerpt = trim($_POST['excerpt'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $status = $_POST['status'] ?? 'published';

        if ($title === '' || $content === '') {
            $errors[] = 'Title and content are required.';
        }

        $coverImage = $article['cover_image'];
        if (!empty($_FILES['cover_image']['name'])) {
            $ext = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                $filename = $slug . '-' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], __DIR__ . '/../assets/uploads/articles/' . $filename)) {
                    $coverImage = 'assets/uploads/articles/' . $filename;
                }
            }
        }

        if (empty($errors)) {
            if ($articleId) {
                $stmt = $pdo->prepare("UPDATE articles SET title=?, slug=?, category=?, excerpt=?, content=?, cover_image=?, status=? WHERE article_id=?");
                $stmt->execute([$title,$slug,$category,$excerpt,$content,$coverImage,$status,$articleId]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO articles (title, slug, category, excerpt, content, cover_image, status, author_id) VALUES (?,?,?,?,?,?,?,?)");
                $stmt->execute([$title,$slug,$category,$excerpt,$content,$coverImage,$status,current_user_id()]);
            }
            flash_set('success', 'Article saved successfully.');
            redirect(BASE_URL . 'admin/articles.php');
        }
    }
}
?>

<form method="POST" enctype="multipart/form-data" class="adm-form adm-card">
  <?= csrf_field() ?>
  <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>

  <div class="field">
    <label>Title *</label>
    <input type="text" name="title" required value="<?= e($article['title']) ?>">
  </div>

  <div class="grid-2">
    <div class="field">
      <label>Category</label>
      <select name="category">
        <?php foreach (['history'=>'History','regional'=>'Regional Diversity','spices'=>'Indian Spices','ayurveda'=>'Ayurveda & Food','festival'=>'Festival Foods','street-food'=>'Street Food Culture','general'=>'General'] as $val=>$lbl): ?>
          <option value="<?= $val ?>" <?= $article['category']==$val?'selected':'' ?>><?= $lbl ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label>Status</label>
      <select name="status">
        <option value="published" <?= $article['status']=='published'?'selected':'' ?>>Published</option>
        <option value="draft" <?= $article['status']=='draft'?'selected':'' ?>>Draft</option>
      </select>
    </div>
  </div>

  <div class="field">
    <label>Excerpt</label>
    <input type="text" name="excerpt" maxlength="300" value="<?= e($article['excerpt']) ?>">
  </div>

  <div class="field">
    <label>Cover Image</label>
    <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp">
  </div>

  <div class="field">
    <label>Content *</label>
    <textarea name="content" style="min-height:280px;" required><?= e($article['content']) ?></textarea>
  </div>

  <div style="margin-top:1rem;display:flex;gap:0.8rem;">
    <button type="submit" class="adm-btn adm-btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Article</button>
    <a href="<?= BASE_URL ?>admin/articles.php" class="adm-btn adm-btn-secondary">Cancel</a>
  </div>
</form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
