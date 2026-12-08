<?php /* backend/nav-user.php: login / logout links inside the navbar (included by index.php and viewItem.php) */ ?>
<div class="d-flex align-items-center gap-2 ms-3">
  <?php if (is_logged_in()): ?>
    <span class="text-white small d-none d-lg-inline">Hi, <?= e($_SESSION['name'] ?? '') ?></span>
    <?php if (is_admin()): ?><a href="admin.php" class="btn btn-sm mk-btn">Admin</a>
    <?php else: ?><a href="register.php" class="btn btn-sm btn-outline-light">Register shop</a><?php endif; ?>
    <a href="backend/logout.php" class="btn btn-sm btn-outline-light">Logout</a>
  <?php else: ?>
    <a href="login.php" class="btn btn-sm btn-outline-light">Login</a>
    <a href="signup.php" class="btn btn-sm mk-btn">Sign up</a>
  <?php endif; ?>
</div>
