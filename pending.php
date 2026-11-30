<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Account Pending';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section"><div class="container" style="max-width:640px;text-align:center;">
  <h1>Account Pending Approval</h1>
  <p>Your registration is received. An administrator must approve your account before you can sign in.</p>
  <p>Check back later, or <a href="<?= e(base_url('contact.php')) ?>">contact us</a>.</p>
  <a href="<?= e(base_url('index.php')) ?>" class="btn btn-primary">Return Home</a>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>