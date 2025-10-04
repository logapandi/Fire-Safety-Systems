<?php
$PAGE_TITLE = "Services";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<section class="services-section py-5 bg-light">
  <div class="container text-center">
    <h2 class="fw-bold mb-5" data-aos="fade-down" style="font-family: 'Poppins', sans-serif; color:#e60000;">Our Services</h2>
    
    <div class="row g-4 justify-content-center">

      <!-- Service 1 -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="card border-0 shadow-sm p-4 h-100 service-card">
          <img src="assets/icons/fire-extinguisher.svg" alt="Fire Extinguishers" class="mb-3 mx-auto" style="width:60px;">
          <h5 class="fw-bold text-danger">Fire Extinguishers Supply & Maintenance</h5>
          <p>Providing top-quality fire extinguishers for homes, offices, and industries with regular maintenance and AMC options.</p>
          <a href="services.php#fire-extinguishers" class="btn btn-outline-danger mt-2">Read More</a>
        </div>
      </div>

      <!-- Service 2 -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="card border-0 shadow-sm p-4 h-100 service-card">
          <img src="assets/icons/fire-hydrant.svg" alt="Fire Hydrants" class="mb-3 mx-auto" style="width:60px;">
          <h5 class="fw-bold text-danger">Fire Hydrant & Sprinkler Systems</h5>
          <p>Installation, inspection, and maintenance of fire hydrant and sprinkler systems to ensure rapid fire control.</p>
          <a href="services.php#hydrant-sprinkler" class="btn btn-outline-danger mt-2">Read More</a>
        </div>
      </div>

      <!-- Service 3 -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="card border-0 shadow-sm p-4 h-100 service-card">
          <img src="assets/icons/fire-alarm.svg" alt="Fire Alarm Systems" class="mb-3 mx-auto" style="width:60px;">
          <h5 class="fw-bold text-danger">Fire Alarm Systems</h5>
          <p>Advanced conventional & addressable fire alarm systems for early detection and safety compliance.</p>
          <a href="services.php#fire-alarm" class="btn btn-outline-danger mt-2">Read More</a>
        </div>
      </div>

      <!-- Service 4 -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
        <div class="card border-0 shadow-sm p-4 h-100 service-card">
          <img src="assets/icons/safety-training.svg" alt="Fire Safety Training" class="mb-3 mx-auto" style="width:60px;">
          <h5 class="fw-bold text-danger">Fire Safety Training</h5>
          <p>Comprehensive training programs for teams and individuals to enhance preparedness and emergency response.</p>
          <a href="services.php#training" class="btn btn-outline-danger mt-2">Read More</a>
        </div>
      </div>

      <!-- Service 5 -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="500">
        <div class="card border-0 shadow-sm p-4 h-100 service-card">
          <img src="assets/icons/ohes.svg" alt="OHES Products" class="mb-3 mx-auto" style="width:60px;">
          <h5 class="fw-bold text-danger">Occupational Health & Safety</h5>
          <p>Providing OHES products including PPE and 3M safety equipment for industrial and workplace protection.</p>
          <a href="services.php#ohes" class="btn btn-outline-danger mt-2">Read More</a>
        </div>
      </div>

      <!-- Service 6 -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="600">
        <div class="card border-0 shadow-sm p-4 h-100 service-card">
          <img src="assets/icons/maintenance.svg" alt="AMC Services" class="mb-3 mx-auto" style="width:60px;">
          <h5 class="fw-bold text-danger">AMC & Maintenance Services</h5>
          <p>Annual maintenance contracts and on-demand servicing for all fire safety equipment to ensure continuous protection.</p>
          <a href="services.php#amc" class="btn btn-outline-danger mt-2">Read More</a>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
