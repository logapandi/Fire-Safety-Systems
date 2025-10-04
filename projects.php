<?php
$PAGE_TITLE = "Projects";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<section class="py-5">
  <div class="container">
    <h1 class="fw-bold mb-4">Projects</h1>
    <div class="row g-4">
      <?php for($i=1;$i<=9;$i++): ?>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
          <img src="/assets/img/placeholder.svg" class="card-img-top" alt="Project <?= $i ?>">
          <div class="card-body">
            <h6 class="card-title">Project <?= $i ?></h6>
            <p class="card-text small text-muted mb-2">Sector / City</p>
            <span class="badge text-bg-secondary">Hydrant</span>
            <span class="badge text-bg-secondary">Alarm</span>
          </div>
        </div>
      </div>
      <?php endfor; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
