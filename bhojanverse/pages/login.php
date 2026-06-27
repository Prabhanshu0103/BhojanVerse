<?php
require_once __DIR__ . '/../includes/config.php';

if (is_logged_in()) {
    redirect(BASE_URL . 'index.php');
}

$errors = [];
$old_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token expired. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $old_email = $email;

        if ($email === '' || $password === '') {
            $errors[] = 'Please enter both email and password.';
        } else {
            $stmt = $pdo->prepare("SELECT user_id, full_name, username, email, password_hash, avatar, role, status FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors[] = 'Incorrect email or password.';
            } elseif ($user['status'] === 'banned') {
                $errors[] = 'Your account has been suspended. Contact support for help.';
            } else {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['avatar'] = $user['avatar'] ? BASE_URL . $user['avatar'] : null;

                $redirect = $_GET['redirect'] ?? ($_POST['redirect'] ?? null);
                flash_set('success', 'Welcome back, ' . $user['full_name'] . '!');
                redirect($redirect ?: BASE_URL . 'index.php');
            }
        }
    }
}

$page_title = 'Log In — BhojanVerse';
$page_description = 'Log in to your BhojanVerse account to save favorite dishes, write reviews, and explore India\'s food culture.';
require_once __DIR__ . '/../includes/header.php';
?>

<main class="auth-wrap">
  <div class="auth-card">
    <a href="<?= BASE_URL ?>index.php" class="brand">
      <img src="<?= BASE_URL ?>assets/images/logo.svg" alt="BhojanVerse" class="brand-mark">
      <span class="brand-name">Bhojan<span>Verse</span></span>
    </a>
    <h1>Welcome back</h1>
    <p class="sub muted">Log in to continue your food journey</p>

    <?php foreach ($errors as $err): ?>
      <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($err) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="">
      <?= csrf_field() ?>
      <input type="hidden" name="redirect" value="<?= e($_GET['redirect'] ?? '') ?>">
      <div class="field">
        <label for="email">Email address</label>
        <div class="input-with-icon">
          <i class="fa-solid fa-envelope icon"></i>
          <input type="email" id="email" name="email" required value="<?= e($old_email) ?>" placeholder="you@example.com">
        </div>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <div class="input-with-icon">
          <i class="fa-solid fa-lock icon"></i>
          <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Log In</button>
    </form>

    <p class="auth-foot">New to BhojanVerse? <a href="<?= BASE_URL ?>pages/register.php" style="color:var(--color-primary);font-weight:700;">Create an account</a></p>
    <p class="auth-foot muted" style="font-size:0.78rem;">Admin demo: admin@bhojanverse.com / Admin@123</p>
  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
