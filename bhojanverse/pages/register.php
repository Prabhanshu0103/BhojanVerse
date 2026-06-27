<?php
require_once __DIR__ . '/../includes/config.php';

if (is_logged_in()) {
    redirect(BASE_URL . 'index.php');
}

$errors = [];
$old = ['full_name' => '', 'username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token expired. Please try again.';
    } else {
        $full_name = trim($_POST['full_name'] ?? '');
        $username  = trim($_POST['username'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $password  = $_POST['password'] ?? '';
        $confirm   = $_POST['confirm_password'] ?? '';
        $old = compact('full_name', 'username', 'email');

        if ($full_name === '' || $username === '' || $email === '' || $password === '') {
            $errors[] = 'Please fill in all fields.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
            $errors[] = 'Username must be 3-30 characters: letters, numbers, underscore only.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? OR username = ? LIMIT 1");
            $stmt->execute([$email, $username]);
            if ($stmt->fetch()) {
                $errors[] = 'An account with this email or username already exists.';
            }
        }

        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, username, email, password_hash, role, status) VALUES (?, ?, ?, ?, 'user', 'active')");
            $stmt->execute([$full_name, $username, $email, $hash]);
            $userId = $pdo->lastInsertId();

            $_SESSION['user_id'] = $userId;
            $_SESSION['full_name'] = $full_name;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'user';
            $_SESSION['avatar'] = null;

            flash_set('success', 'Welcome to BhojanVerse, ' . $full_name . '! Your account is ready.');
            redirect(BASE_URL . 'index.php');
        }
    }
}

$page_title = 'Sign Up — BhojanVerse';
$page_description = 'Join BhojanVerse to save favorite dishes, write reviews, and connect with India\'s foodie community.';
require_once __DIR__ . '/../includes/header.php';
?>

<main class="auth-wrap">
  <div class="auth-card">
    <a href="<?= BASE_URL ?>index.php" class="brand">
      <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="BhojanVerse" class="brand-mark">
      <span class="brand-name">Bhojan<span>Verse</span></span>
    </a>
    <h1>Join BhojanVerse</h1>
    <p class="sub muted">Create your account and start exploring</p>

    <?php foreach ($errors as $err): ?>
      <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($err) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="">
      <?= csrf_field() ?>
      <div class="field">
        <label for="full_name">Full name</label>
        <input type="text" id="full_name" name="full_name" required value="<?= e($old['full_name']) ?>" placeholder="Priya Sharma">
      </div>
      <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required value="<?= e($old['username']) ?>" placeholder="priya_foodie">
      </div>
      <div class="field">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" required value="<?= e($old['email']) ?>" placeholder="you@example.com">
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="At least 6 characters">
      </div>
      <div class="field">
        <label for="confirm_password">Confirm password</label>
        <input type="password" id="confirm_password" name="confirm_password" required placeholder="Re-enter your password">
      </div>
      <button type="submit" class="btn btn-primary btn-block">Create Account</button>
    </form>

    <p class="auth-foot">Already have an account? <a href="<?= BASE_URL ?>pages/login.php" style="color:var(--color-primary);font-weight:700;">Log in</a></p>
  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
