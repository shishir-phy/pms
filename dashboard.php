<?php
require_once __DIR__ . "/includes/auth.php";
require_login();
?>

<?php require_once __DIR__ . "/includes/header.php"; ?>

<div class="d-flex">
  <?php require_once __DIR__ . "/includes/sidebar.php"; ?>

  <div class="content flex-grow-1">
    <div class="bg-white border rounded-3 p-4 shadow-sm">
      <h3 class="mb-2">Dashboard</h3>
      <p class="text-muted mb-4">
        Welcome, <strong><?= htmlspecialchars($_SESSION['user']['name']) ?></strong>
        (<?= htmlspecialchars($_SESSION['user']['role_name']) ?>)
      </p>

      <?php if (is_admin()): ?>
        <div class="alert alert-info">
          <strong>Admin powers:</strong> create users, create projects, assign/remove users to projects, delete managers/employees.
        </div>
      <?php elseif (is_manager()): ?>
        <div class="alert alert-success">
          <strong>Manager powers:</strong> add employees to projects, assign employees to Features/Bugs.
        </div>
      <?php elseif (is_employee()): ?>
        <div class="alert alert-warning">
          <strong>Employee powers:</strong> update status and comment on assigned Features/Bugs.
        </div>
      <?php endif; ?>

      <p class="mb-0">
        Next, we’ll build real pages for Projects and Work Items and enforce the hierarchy rules in actions.
      </p>
    </div>
  </div>
</div>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
