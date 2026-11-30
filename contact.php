<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact | Coast Digital Learning Centre';
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$user = current_user();
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><h1>Contact Us</h1><p>We reply within one business day.</p></div></section>
<section class="section"><div class="container two-col">
  <div>
    <h2>Get in Touch</h2>
    <ul cla ss="contact-details">
      <li><strong>Location:</strong> Mombasa County, Kenya</li>
      <li><strong>Email:</strong> <a href="mailto:info@coastlearning.ac.ke">info@coastlearning.ac.ke</a></li>
      <li><strong>Phone:</strong> <a href="tel:+254700123456">+254 700 123 456</a></li>
      <li><strong>Hours:</strong> Mon-Sat, 8:00 AM - 6:00 PM</li>
    </ul>
  </div>
  <div>
    <h2>Send a Message</h2>
    <?php if ($status==='success'): ?><div class="alert alert-success">Message sent.</div><?php elseif ($status==='invalid'): ?><div class="alert alert-error">Please check all fields.</div><?php elseif ($status==='error'): ?><div class="alert alert-error">Could not send. Try again.</div><?php endif; ?>
    <form action="<?= e(base_url('process/contact-submit.php')) ?>" method="post" class="form-card">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="form-group"><label>Full name *</label><input type="text" name="full_name" value="<?= e($user['full_name'] ?? '') ?>" required maxlength="120"></div>
      <div class="form-group"><label>Email *</label><input type="email" name="email" value="<?= e($user['email'] ?? '') ?>" required maxlength="190"></div>
      <div class="form-group"><label>Subject *</label><input type="text" name="subject" required maxlength="160"></div>
      <div class="form-group"><label>Message *</label><textarea name="message" rows="6" required maxlength="10000"></textarea></div>
      <div class="form-actions"><button class="btn btn-primary">Send</button><button type="reset" class="btn btn-outline">Clear</button></div>
    </form>
  </div>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>