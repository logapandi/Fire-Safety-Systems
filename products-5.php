<?php
$PAGE_TITLE = "About";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<section class="py-5" style="background-color: #f8f9fa;">
  <div class="container">

    <!-- Heading with background image and SVG line -->
    <div class="training-header text-center d-flex align-items-center justify-content-center" style="
     background: url('assets/img/training-bg.webp') center center/cover no-repeat fixed;
     color: white;
     border-radius: 8px;
     height: 300px;
     margin: 0;
     position: relative;">
  
  <div>
    <h2 class="fw-bold text-danger d-inline-block px-4 py-2" style="background: rgba(0,0,0,0.5); border-radius: 8px;">
      Choose Your Training
    </h2>

    <!-- SVG Decorative Line -->
    <div class="mt-3 d-flex justify-content-center">
      <svg width="150" height="10" viewBox="0 0 150 10" xmlns="http://www.w3.org/2000/svg">
        <line x1="0" y1="5" x2="150" y2="5" stroke="#dc3545" stroke-width="3" stroke-linecap="round"/>
        <circle cx="75" cy="5" r="5" fill="#dc3545"/>
      </svg>
    </div>
  </div>
  
</div>


    <!-- Training Cards -->
    <div class="row g-4 justify-content-center">

      <!-- Training Card 1: Basic Fire Safety -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
          <div class="card-body text-center p-4">
            <div class="icon bg-danger text-white rounded-circle mb-3" style="width:60px; height:60px; display:flex; align-items:center; justify-content:center; margin:auto;">
              <i class="bi bi-fire fs-3"></i>
            </div>
            <h5 class="fw-bold mb-3">Basic Fire Safety</h5>
            <p class="text-muted mb-4">Learn essential fire prevention, extinguisher use, and evacuation procedures to stay safe.</p>
            <a href="basic-fire-safety.html" class="btn btn-danger">Know more</a>
          </div>
        </div>
      </div>

      <!-- Training Card 2: Basic Life Support -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
          <div class="card-body text-center p-4">
            <div class="icon bg-danger text-white rounded-circle mb-3" style="width:60px; height:60px; display:flex; align-items:center; justify-content:center; margin:auto;">
              <i class="bi bi-heart-pulse fs-3"></i>
            </div>
            <h5 class="fw-bold mb-3">Basic Life Support</h5>
            <p class="text-muted mb-4">Hands-on training for CPR, first aid, and emergency response to save lives in critical situations.</p>
            <a href="basic-life-support.html" class="btn btn-danger">Know more</a>
          </div>
        </div>
      </div>

      <!-- Training Card 3: Road Safety Training -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
          <div class="card-body text-center p-4">
            <div class="icon bg-danger text-white rounded-circle mb-3" style="width:60px; height:60px; display:flex; align-items:center; justify-content:center; margin:auto;">
              <i class="bi bi-car-front-fill fs-3"></i>
            </div>
            <h5 class="fw-bold mb-3">Road Safety Training</h5>
            <p class="text-muted mb-4">Learn road safety rules, defensive driving techniques, and accident prevention measures.</p>
            <a href="road-safety-training.html" class="btn btn-danger">Know more</a>
          </div>
        </div>
      </div>

      <!-- Training Card 4: AR / VR Safety -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
          <div class="card-body text-center p-4">
            <div class="icon bg-danger text-white rounded-circle mb-3" style="width:60px; height:60px; display:flex; align-items:center; justify-content:center; margin:auto;">
              <i class="bi bi-vr fs-3"></i>
            </div>
            <h5 class="fw-bold mb-3">AR / VR Safety</h5>
            <p class="text-muted mb-4">Explore immersive training simulations to understand hazards and practice safety protocols in virtual environments.</p>
            <a href="ar-vr-safety.html" class="btn btn-danger">Know more</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
