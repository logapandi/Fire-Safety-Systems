<?php
$PAGE_TITLE = "Contact";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<section class="py-5" style="background-color: #fff5f5;">
  <div class="container">
    <div class="row g-4">

      <!-- Contact Info -->
      <div class="col-lg-6">
        <h1 class="fw-bold text-danger">Contact Us</h1>
        <p class="text-muted">For emergency support, service requests, or safety advice, reach out anytime.</p>
        
        <ul class="list-unstyled">
          <li class="mb-3 d-flex align-items-center">
            <i class="bi bi-geo-alt-fill text-danger me-3 fs-4"></i>
            <span><?= htmlspecialchars($SITE['address']) ?></span>
          </li>
          <li class="mb-3 d-flex align-items-center">
            <i class="bi bi-telephone-fill text-danger me-3 fs-4"></i>
            <a href="tel:<?= htmlspecialchars($SITE['phone']) ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($SITE['phone']) ?></a>
          </li>
          <li class="mb-3 d-flex align-items-center">
            <i class="bi bi-envelope-fill text-danger me-3 fs-4"></i>
            <a href="mailto:<?= htmlspecialchars($SITE['email']) ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($SITE['email']) ?></a>
          </li>
        </ul>

        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow mt-3">
          <iframe src="https://maps.google.com/maps?q=Coimbatore&t=&z=13&ie=UTF8&iwloc=&output=embed" title="Map"></iframe>
        </div>
      </div>

      <!-- Enquiry Form -->
      <div class="col-lg-6" id="enquire">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            <h5 class="mb-4 text-danger"><i class="bi bi-fire me-2"></i>Service Enquiry</h5>

            <?php if(isset($_GET['sent']) && $_GET['sent']==='1'): ?>
              <div class="alert alert-success">Thank you! We’ve received your enquiry.</div>
            <?php endif; ?>

            <form action="/send_mail.php" method="post" class="needs-validation" novalidate>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Name</label>
                  <input type="text" class="form-control" name="name" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Phone</label>
                  <input type="tel" class="form-control" name="phone" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email</label>
                  <input type="email" class="form-control" name="email">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Subject</label>
                  <input type="text" class="form-control" name="subject">
                </div>
                <div class="col-12">
                  <label class="form-label">Message</label>
                  <textarea class="form-control" rows="4" name="message" required></textarea>
                </div>
                <div class="col-12">
                  <button class="btn btn-danger w-100" type="submit"><i class="bi bi-send me-1"></i> Send</button>
                </div>
              </div>
            </form>

          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
