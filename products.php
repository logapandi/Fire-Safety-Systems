<?php
$PAGE_TITLE = "Products";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<section class="py-5">
  <div class="container">
    <h1 class="fw-bold mb-4">Products</h1>
    <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
      <?php
      $tabs = ['Extinguishers','Hydrant System','Sprinklers','Alarm & Detection','Emergency Lighting'];
      foreach($tabs as $i => $tab): $id = 'tab'.($i+1); ?>
        <li class="nav-item" role="presentation">
          <button class="nav-link <?= $i===0?'active':'' ?>" id="<?= $id ?>-tab" data-bs-toggle="pill" data-bs-target="#<?= $id ?>" type="button" role="tab">
            <?= htmlspecialchars($tab) ?>
          </button>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="tab-content">
      <?php for($i=1;$i<=5;$i++): $id='tab'.$i; ?>
      <div class="tab-pane fade <?= $i===1?'show active':'' ?>" id="<?= $id ?>" role="tabpanel">
        <div class="row g-4">
          <?php for($k=1;$k<=6;$k++): ?>
          <div class="col-md-4">
            <div class="card h-100 product-card border-0 shadow-sm">
              <img src="/assets/img/placeholder.svg" class="card-img-top" alt="Product <?= $k ?>">
              <div class="card-body">
                <h6 class="card-title">Product <?= $k ?></h6>
                <p class="card-text small text-muted">Short specification and highlights for Product <?= $k ?>.</p>
                <a href="#" class="btn btn-outline-primary btn-sm">Enquire</a>
              </div>
            </div>
          </div>
          <?php endfor; ?>
        </div>
      </div>
      <?php endfor; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
