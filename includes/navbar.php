<?php
// includes/navbar.php
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark py-4 sticky-top shadow-sm" style="background: linear-gradient(135deg, #ff0000ff, #ff0000ff);">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="/index.php">
      <img src="assets/img/sslogo-og.png" alt="Logo" width="150" height="119" class="me-2" style="margin: -100px; margin-left:-10px; padding:10px;">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse mt-lg-0 mt-5" id="navMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <?php
          function active($file){ global $current; return $current === $file ? 'active' : ''; }
        ?>

        <li class="nav-item">
          <a class="nav-link px-3 <?= active('index.php') ?>" href="index.php" style="font-family:roboto; font-weight: bolder; font-size: 18px;">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link px-3 <?= active('about.php') ?>" href="about.php" style="font-family:roboto; font-weight: bolder; font-size: 18px; color:white;">About</a>
        </li>

        <!-- Services Dropdown -->
        <li class="nav-item dropdown px-3">
          <a class="nav-link dropdown-toggle <?= active('services.php') ?>" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-family:roboto; font-weight: bolder; font-size: 18px; color:white;">
            Services
          </a>
          <ul class="dropdown-menu dropdown-menu-center" aria-labelledby="servicesDropdown">
            <li><a class="dropdown-item" href="services.php#fire-extinguishers">AMC</a></li>
            <li><a class="dropdown-item" href="services.php#hydrant-sprinkler">TRAINING</a></li>
            <li><a class="dropdown-item" href="services.php#fire-alarm">AUDIT</a></li>
          </ul>
        </li>

        <!-- Products Dropdown -->
        <li class="nav-item dropdown px-3">
          <a class="nav-link dropdown-toggle <?= active('products.php') ?>" href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-family:roboto; font-weight: bolder; font-size: 18px; color:white;">
            Products
          </a>
          <ul class="dropdown-menu dropdown-menu-center" aria-labelledby="productsDropdown">
            <li><a class="dropdown-item" href="products-1.php#extinguisher">FIRE EXTINGUISHER-IS-15683</a></li>
            <li><a class="dropdown-item" href="products-2.php#hydrant">FIRE HYDRANT/FIRE</a></li>
            <li><a class="dropdown-item" href="products-3.php#alarm">FIRE ALARM SYSTEM</a></li>
            <li><a class="dropdown-item" href="products-4.php#safety">OCCUPATIONAL HEALTH</a></li>
            <li><a class="dropdown-item" href="products-5.php#training">FIRE SAFETY TRAINING</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link px-3 <?= active('projects.php') ?>" href="projects.php" style="font-family:roboto; font-weight: bolder; font-size: 18px; color:white;">Projects</a>
        </li>

        <li class="nav-item">
          <a class="nav-link px-3 <?= active('contact.php') ?>" href="contact.php" style="font-family:roboto; font-weight: bolder; font-size: 18px; color:white;">Contact</a>
        </li>
      </ul>

      <a href="#" class="btn btn-warning ms-lg-3 fw-semibold mt-lg-0 mt-3" data-bs-toggle="modal" data-bs-target="#quoteModal">
        <i class="bi bi-fire me-1"></i> Get a Quote
      </a>
    </div>
  </div>
</nav>


<!-- Modal -->
<div class="modal fade" id="quoteModal" tabindex="-1" aria-labelledby="quoteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning  text-dark">
        <h5 class="modal-title" id="quoteModalLabel"><i class="bi bi-fire me-1"></i> Get a Quote</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="submit_quote.php" method="POST">
          <div class="mb-3">
            <label for="name" class="form-label">Your Name</label>
            <input type="text" name="name" class="form-control" id="name" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Your Email</label>
            <input type="email" name="email" class="form-control" id="email" required>
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea name="message" id="message" rows="4" class="form-control" required></textarea>
          </div>
          <button type="submit" class="btn btn-warning w-100">Send Quote Request</button>
        </form>
      </div>
    </div>
  </div>
</div>

