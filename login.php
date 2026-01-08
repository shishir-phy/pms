<?php
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/auth.php";

if (is_logged_in()) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    if ($email === "" || $password === "") {
        $error = "Email and password are required.";
    } else {
        $stmt = $pdo->prepare("
            SELECT u.id, u.name, u.email, u.password_hash, u.role_id, r.name AS role_name, u.is_active
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE u.email = ?
            LIMIT 1
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || (int)$user['is_active'] !== 1) {
            $error = "Invalid login or inactive account.";
        } elseif (!password_verify($password, $user['password_hash'])) {
            $error = "Invalid login.";
        } else {
            login_user($user);
            header("Location: dashboard.php");
            exit;
        }
    }
}
?>

<?php require_once __DIR__ . "/includes/header.php"; ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h4 class="mb-3">Login</h4>

          <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form method="POST" novalidate>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input class="form-control" type="email" name="email" placeholder="example@pms.com" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input class="form-control" type="password" name="password" placeholder="Your password" required>
            </div>

            <button class="btn btn-primary w-100" type="submit">Login</button>

            <div class="small text-muted mt-3">
              Sample accounts (after seeding):<br>
              Admin: admin@pms.com / admin123<br>
              Manager: manager@pms.com / manager123<br>
              Employee: employee@pms.com / employee123
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
