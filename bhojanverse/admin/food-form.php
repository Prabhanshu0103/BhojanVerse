<?php
$admin_page_title = 'Add / Edit Food';
$admin_active = 'foods';
require_once __DIR__ . '/includes/admin-header.php';

$foodId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$food = [
    'name'=>'','category_id'=>'','state_id'=>'','food_type'=>'veg','spice_level'=>'medium',
    'short_description'=>'','description'=>'','history'=>'','festival_association'=>'','ingredients'=>'',
    'calories'=>'','protein_g'=>'','carbs_g'=>'','fat_g'=>'','prep_time_minutes'=>'',
    'is_trending'=>0,'is_street_food'=>0,'image'=>''
];
$selectedMoods = [];

if ($foodId) {
    $stmt = $pdo->prepare("SELECT * FROM foods WHERE food_id = ?");
    $stmt->execute([$foodId]);
    $existing = $stmt->fetch();
    if ($existing) {
        $food = array_merge($food, $existing);
        $moodStmt = $pdo->prepare("SELECT mood_id FROM food_moods WHERE food_id = ?");
        $moodStmt->execute([$foodId]);
        $selectedMoods = array_column($moodStmt->fetchAll(), 'mood_id');
    }
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token expired. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $slug = slugify($name);
        $categoryId = $_POST['category_id'] ?: null;
        $stateId = $_POST['state_id'] ?: null;
        $foodType = $_POST['food_type'] ?? 'veg';
        $spiceLevel = $_POST['spice_level'] ?? 'medium';
        $shortDesc = trim($_POST['short_description'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $history = trim($_POST['history'] ?? '');
        $festival = trim($_POST['festival_association'] ?? '');
        $ingredients = trim($_POST['ingredients'] ?? '');
        $calories = $_POST['calories'] !== '' ? (float)$_POST['calories'] : null;
        $protein = $_POST['protein_g'] !== '' ? (float)$_POST['protein_g'] : null;
        $carbs = $_POST['carbs_g'] !== '' ? (float)$_POST['carbs_g'] : null;
        $fat = $_POST['fat_g'] !== '' ? (float)$_POST['fat_g'] : null;
        $prepTime = $_POST['prep_time_minutes'] !== '' ? (int)$_POST['prep_time_minutes'] : null;
        $isTrending = isset($_POST['is_trending']) ? 1 : 0;
        $isStreetFood = isset($_POST['is_street_food']) ? 1 : 0;
        $moodIds = array_map('intval', $_POST['moods'] ?? []);

        if ($name === '') $errors[] = 'Food name is required.';

        // Image upload
        $imagePath = $food['image'];
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['jpg','jpeg','png','webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $errors[] = 'Image must be JPG, PNG, or WEBP.';
            } elseif ($_FILES['image']['size'] > 4 * 1024 * 1024) {
                $errors[] = 'Image must be under 4MB.';
            } else {
                $filename = $slug . '-' . time() . '.' . $ext;
                $dest = UPLOAD_DIR_FOODS . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                    $imagePath = 'assets/uploads/foods/' . $filename;
                } else {
                    $errors[] = 'Could not upload image. Check folder permissions.';
                }
            }
        }

        if (empty($errors)) {
            if ($foodId) {
                $stmt = $pdo->prepare("
                    UPDATE foods SET name=?, slug=?, category_id=?, state_id=?, food_type=?, spice_level=?,
                    short_description=?, description=?, history=?, festival_association=?, ingredients=?,
                    calories=?, protein_g=?, carbs_g=?, fat_g=?, prep_time_minutes=?, image=?, is_trending=?, is_street_food=?
                    WHERE food_id=?
                ");
                $stmt->execute([$name,$slug,$categoryId,$stateId,$foodType,$spiceLevel,$shortDesc,$desc,$history,$festival,$ingredients,$calories,$protein,$carbs,$fat,$prepTime,$imagePath,$isTrending,$isStreetFood,$foodId]);
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO foods (name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
                ");
                $stmt->execute([$name,$slug,$categoryId,$stateId,$foodType,$spiceLevel,$shortDesc,$desc,$history,$festival,$ingredients,$calories,$protein,$carbs,$fat,$prepTime,$imagePath,$isTrending,$isStreetFood,current_user_id()]);
                $foodId = $pdo->lastInsertId();
            }

            // Sync moods
            $pdo->prepare("DELETE FROM food_moods WHERE food_id = ?")->execute([$foodId]);
            if ($moodIds) {
                $moodStmt = $pdo->prepare("INSERT INTO food_moods (food_id, mood_id) VALUES (?, ?)");
                foreach ($moodIds as $mid) { $moodStmt->execute([$foodId, $mid]); }
            }

            flash_set('success', 'Food saved successfully.');
            redirect(BASE_URL . 'admin/foods.php');
        }
    }
}

$states = $pdo->query("SELECT * FROM states ORDER BY name")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$moods = $pdo->query("SELECT * FROM moods ORDER BY mood_id")->fetchAll();
?>

<form method="POST" enctype="multipart/form-data" class="adm-form adm-card">
  <?= csrf_field() ?>
  <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>

  <div class="grid-2">
    <div class="field">
      <label>Food Name *</label>
      <input type="text" name="name" required value="<?= e($food['name']) ?>" placeholder="e.g. Butter Chicken">
    </div>
    <div class="field">
      <label>Dish Image</label>
      <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
      <?php if ($food['image']): ?><img src="<?= food_image_url($food['image']) ?>" style="width:60px;height:60px;border-radius:8px;object-fit:cover;margin-top:0.5rem;"><?php endif; ?>
    </div>
  </div>

  <div class="grid-3">
    <div class="field">
      <label>State / Region</label>
      <select name="state_id">
        <option value="">— Select —</option>
        <?php foreach ($states as $s): ?>
          <option value="<?= $s['state_id'] ?>" <?= $food['state_id']==$s['state_id']?'selected':'' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label>Category</label>
      <select name="category_id">
        <option value="">— Select —</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= $c['category_id'] ?>" <?= $food['category_id']==$c['category_id']?'selected':'' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label>Food Type</label>
      <select name="food_type">
        <?php foreach (['veg'=>'Vegetarian','non-veg'=>'Non-Vegetarian','egg'=>'Egg','vegan'=>'Vegan'] as $val=>$lbl): ?>
          <option value="<?= $val ?>" <?= $food['food_type']==$val?'selected':'' ?>><?= $lbl ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="grid-2">
    <div class="field">
      <label>Spice Level</label>
      <select name="spice_level">
        <?php foreach (['mild'=>'Mild','medium'=>'Medium','spicy'=>'Spicy','extra-spicy'=>'Extra Spicy'] as $val=>$lbl): ?>
          <option value="<?= $val ?>" <?= $food['spice_level']==$val?'selected':'' ?>><?= $lbl ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label>Prep Time (minutes)</label>
      <input type="number" name="prep_time_minutes" value="<?= e($food['prep_time_minutes']) ?>" min="0">
    </div>
  </div>

  <div class="field">
    <label>Short Description (used in cards & SEO)</label>
    <input type="text" name="short_description" maxlength="255" value="<?= e($food['short_description']) ?>" placeholder="One-line hook for this dish">
  </div>

  <div class="field">
    <label>Full Description</label>
    <textarea name="description"><?= e($food['description']) ?></textarea>
  </div>

  <div class="field">
    <label>History & Origin</label>
    <textarea name="history"><?= e($food['history']) ?></textarea>
  </div>

  <div class="grid-2">
    <div class="field">
      <label>Festival Association</label>
      <input type="text" name="festival_association" value="<?= e($food['festival_association']) ?>" placeholder="e.g. Diwali, Eid">
    </div>
    <div class="field">
      <label>Ingredients (comma separated)</label>
      <input type="text" name="ingredients" value="<?= e($food['ingredients']) ?>" placeholder="Chicken, tomato, butter, cream...">
    </div>
  </div>

  <h3 style="margin-top:0.5rem;">Nutrition Facts (per serving)</h3>
  <div class="grid-4">
    <div class="field"><label>Calories (kcal)</label><input type="number" step="0.1" name="calories" value="<?= e($food['calories']) ?>"></div>
    <div class="field"><label>Protein (g)</label><input type="number" step="0.1" name="protein_g" value="<?= e($food['protein_g']) ?>"></div>
    <div class="field"><label>Carbs (g)</label><input type="number" step="0.1" name="carbs_g" value="<?= e($food['carbs_g']) ?>"></div>
    <div class="field"><label>Fat (g)</label><input type="number" step="0.1" name="fat_g" value="<?= e($food['fat_g']) ?>"></div>
  </div>

  <div class="field">
    <label>Mood Tags</label>
    <div style="display:flex;flex-wrap:wrap;gap:0.8rem;">
      <?php foreach ($moods as $m): ?>
        <label class="checkbox-row" style="background:#f7f0e2;padding:0.4em 0.8em;border-radius:999px;">
          <input type="checkbox" name="moods[]" value="<?= $m['mood_id'] ?>" <?= in_array($m['mood_id'],$selectedMoods)?'checked':'' ?>>
          <?= e($m['emoji']) ?> <?= e($m['name']) ?>
        </label>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="grid-2">
    <label class="checkbox-row"><input type="checkbox" name="is_trending" <?= $food['is_trending']?'checked':'' ?>> Mark as Trending</label>
    <label class="checkbox-row"><input type="checkbox" name="is_street_food" <?= $food['is_street_food']?'checked':'' ?>> Mark as Street Food</label>
  </div>

  <div style="margin-top:1.5rem;display:flex;gap:0.8rem;">
    <button type="submit" class="adm-btn adm-btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Food</button>
    <a href="<?= BASE_URL ?>admin/foods.php" class="adm-btn adm-btn-secondary">Cancel</a>
  </div>
</form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
