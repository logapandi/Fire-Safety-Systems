<?php
$PAGE_TITLE = "Home";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!---- Carousel ---->
<div id="fireCarousel" class="carousel slide" data-bs-ride="carousel">
  
  <!-- Indicators -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#fireCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#fireCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#fireCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>

  <!-- Slides -->
  <div class="carousel-inner">
    
    <!-- Slide 1 -->
    <div class="carousel-item active">
      <img src="assets/img/carousel-1.png" class="d-block w-100" alt="Fire Extinguisher">
      <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100" style="top:0; bottom:0;">
        <h2 class="text-white fw-bold" style="background: rgba(0,0,0,0.5); padding: 10px 20px; border-radius:5px;">Fire Extinguishers</h2>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="assets/img/carousel-2.webp" class="d-block w-100" alt="Fire Safety">
      <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100" style="top:0; bottom:0;">
        <h2 class="text-white fw-bold" style="background: rgba(0,0,0,0.5); padding: 10px 20px; border-radius:5px;">Fire Safety Solutions</h2>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="assets/img/carousel-3.webp" class="d-block w-100" alt="Fire Training">
      <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100" style="top:0; bottom:0;">
        <h2 class="text-white fw-bold" style="background: rgba(0,0,0,0.5); padding: 10px 20px; border-radius:5px;">Fire Safety Training</h2>
      </div>
    </div>

  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#fireCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  
  <button class="carousel-control-next" type="button" data-bs-target="#fireCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>

</div>

<!--- Carousel End ---->

<!--- About Our Fir safty Solutions ----->

<section class="about-section py-5" style="background-color:#fff0f0;">
  <div class="container text-center">
    <h2 class="mb-5" style="color:#d32f2f; font-family: 'Roboto', sans-serif; font-weight:700;" data-aos="fade-down">About Our Fire Safety Solutions</h2>

    <div class="row g-4 justify-content-center">
      
      <!-- Image 1 -->
      <div class="col-6 col-md-3" data-aos="fade-up">
        <div class="about-card p-3 rounded shadow-sm position-relative overflow-hidden">
          <img src="assets/img/fire-extinguser.webp" alt="Safety 1" class="img-fluid rounded about-img zoom-img">
          <div class="card-overlay"></div>
          <h5 class="mt-3" style="color:#b71c1c;">Fire Extinguishers</h5>
          <p>Ensure safety with high-quality extinguishers</p>
          <a href="#" class="btn btn-danger btn-sm mt-2">Learn More</a>
        </div>
      </div>

      <!-- Image 2 -->
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
        <div class="about-card p-3 rounded shadow-sm position-relative overflow-hidden">
          <img src="assets/img/Fire Hydrants.webp" alt="Safety 2" class="img-fluid rounded about-img zoom-img">
          <div class="card-overlay"></div>
          <h5 class="mt-3" style="color:#b71c1c;">Fire Hydrants</h5>
          <p>Advanced hydrant systems designed for quick and efficient fire control.</p>
          <a href="#" class="btn btn-danger btn-sm mt-2">Learn More</a>
        </div>
      </div>

      <!-- Image 3 -->
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
        <div class="about-card p-3 rounded shadow-sm position-relative overflow-hidden">
          <img src="assets/img/firealarm.webp" alt="Safety 3" class="img-fluid rounded about-img zoom-img">
          <div class="card-overlay"></div>
          <h5 class="mt-3" style="color:#b71c1c;">Fire Alarms</h5>
          <p>Reliable alarm systems that ensure early warning and prevention.</p>
          <a href="#" class="btn btn-danger btn-sm mt-2">Learn More</a>
        </div>
      </div>

      <!-- Image 4 -->
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
        <div class="about-card p-3 rounded shadow-sm position-relative overflow-hidden">
          <img src="assets/img/Safety Training.webp" alt="Safety 4" class="img-fluid rounded about-img zoom-img">
          <div class="card-overlay"></div>
          <h5 class="mt-3" style="color:#b71c1c;">Safety Training</h5>
          <p>Comprehensive fire safety training programs for teams and individuals.</p>
          <a href="#" class="btn btn-danger btn-sm mt-2">Learn More</a>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-4 align-items-center">
      
      <!-- Text Content -->
      <div class="col-lg-6" data-aos="fade-up">
        <h2 class="fw-bold">Trusted by Leading Organizations</h2>
        <p class="text-muted">We provide world-class fire safety solutions across diverse sectors, ensuring safety, reliability, and compliance in every project we handle.</p>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <span class="badge bg-danger-subtle text-danger border rounded-pill px-3 py-2" data-aos="fade-up">Industrial Plants</span>
          <span class="badge bg-danger-subtle text-danger border rounded-pill px-3 py-2" data-aos="fade-up">IT Parks</span>
          <span class="badge bg-danger-subtle text-danger border rounded-pill px-3 py-2" data-aos="fade-up">Hospitals</span>
          <span class="badge bg-danger-subtle text-danger border rounded-pill px-3 py-2" data-aos="fade-up">Retail Malls</span>
          <span class="badge bg-danger-subtle text-danger border rounded-pill px-3 py-2" data-aos="fade-up">Educational Institutions</span>
          <span class="badge bg-danger-subtle text-danger border rounded-pill px-3 py-2" data-aos="fade-up">Residential Complexes</span>
        </div>
      </div>

      <!-- Video Content -->
      <div class="col-lg-6" data-aos="fade-up">
        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-lg">
          <iframe src="https://www.youtube.com/embed/your_video_id_here" title="Our Company Overview" allowfullscreen></iframe>
        </div>
      </div>

    </div>
  </div>
</section>


<!---- Our vision and Our mision --->
<!-- Split Mission & Vision Section -->
<section class="mission-vision-section py-5" style="background: url('assets/img/ourmission-ourvission.jpg') no-repeat center center fixed; background-size: cover; position: relative;">
  <!-- Overlay -->
  <div class="overlay"></div>

  <div class="container py-5">
    <div class="row align-items-center text-white position-relative">

      <!-- Our Mission -->
      <div class="col-md-5 text-center" data-aos="fade-right">
        <h3 class="mb-4">Our Mission</h3>
        <p>To safeguard communities through cutting-edge fire safety solutions and expert training.</p>
        <ul class="list-unstyled">
          <li>✅ Advanced fire protection equipment</li>
          <li>✅ Community awareness programs</li>
          <li>✅ Expert emergency support</li>
        </ul>
      </div>

      <!-- Center Line -->
      <div class="col-md-2 d-none d-md-flex justify-content-center">
        <div class="vertical-line"></div>
      </div>

      <!-- Our Vision -->
      <div class="col-md-5 text-centertext-md-start" data-aos="fade-left">
        <h3 class="mb-4">Our Vision</h3>
        <p>To be the global leader in fire safety, ensuring peace of mind for every home and business.</p>
        <ul class="list-unstyled">
          <li>🔥 Innovation in safety technology</li>
          <li>🔥 Empowered communities</li>
          <li>🔥 Sustainable solutions</li>
        </ul>
      </div>

    </div>
  </div>
</section>

<!--- Products Section ---->
<!-- Products Section -->
<section class="products-section py-5" style="background-color: rgba(171, 0, 0, 1);">
  <div class="container text-center">
    <h2 class="text-white mb-5" data-aos="fade-up">Our Products</h2>
    <div class="row g-4 justify-content-center">

      <!-- Product 1 -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="product-card">
          <img src="assets/img/fire-15683.webp" alt="Fire Extinguisher" class="img-fluid product-img">
          <h5 class="mt-3">FIRE EXTINGUISHER-IS-15683</h5>
          <p>High-quality extinguishers for all types of fire emergencies.</p>
          <a href="#" class="btn btn-outline-danger btn-custom">Read More</a>
        </div>
      </div>

      <!-- Product 2 -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="product-card">
          <img src="assets/img/FIRE HYDRANT.webp" alt="Fire Hydrant" class="img-fluid product-img">
          <h5 class="mt-3">FIRE HYDRANT/FIRE HOSE REEL/FIRE SPRINKLER SYSTEM</h5>
          <p>Comprehensive fire suppression solutions for</p>
          <a href="#" class="btn btn-outline-danger btn-custom">Read More</a>
        </div>
      </div>

      <!-- Product 3 -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="product-card">
          <img src="assets/img/FIRE ALARM SYSTEM.webp" alt="Fire Alarm" class="img-fluid product-img">
          <h5 class="mt-3">FIRE ALARM SYSTEM (CONVENTIONAL & ADDRESSABLE)</h5>
          <p>Advanced alarm systems ensuring early fire </p>
          <a href="#" class="btn btn-outline-danger btn-custom">Read More</a>
        </div>
      </div>

      <!-- Product 4 -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
        <div class="product-card">
          <img src="assets/img/firesafty-products.webp" alt="OHES" class="img-fluid product-img">
          <h5 class="mt-3">OCCUPATIONAL HEALTH & ENVIRONMENTAL SAFETY PRODUCTS</h5>
          <p>Solutions to ensure workplace health</p>
          <a href="#" class="btn btn-outline-danger btn-custom">Read More</a>
        </div>
      </div>

      <!-- Product 5 -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
        <div class="product-card">
          <img src="assets/img/self-safty.webp" alt="PPE" class="img-fluid product-img">
          <h5 class="mt-3">OHES/3M PERSONAL PROTECTIVE EQUIPMENTS</h5>
          <p>Protective gear to keep workers safe </p>
          <a href="#" class="btn btn-outline-danger btn-custom">Read More</a>
        </div>
      </div>

      <!-- Product 6 -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
        <div class="product-card">
          <img src="assets/img/training.webp" alt="Training" class="img-fluid product-img">
          <h5 class="mt-3">FIRE SAFETY TRAINING</h5>
          <p>Expert training programs to empower teams with fire safety knowledge.</p>
          <a href="#" class="btn btn-outline-danger btn-custom">Read More</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!--- Why choose us --->
<!-- Why Choose Us Section -->
<section class="why-choose-us py-5 bg-white">
  <div class="container text-center">
    <h2 class="fw-bold mb-5" data-aos="fade-down">Why Choose Us</h2>

    <div class="row g-4 justify-content-center">

      <!-- Item 1 -->
      <div class="col-md-3 text-center" data-aos="zoom-in" data-aos-delay="100">
        <div class="choose-card p-4 rounded shadow-sm h-100">
          <div class="icon mb-3">
            <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M32 2L12 12V32C12 47.464 20.536 60 32 60C43.464 60 52 47.464 52 32V12L32 2Z" fill="#D32F2F"/>
  <path d="M26 32L30 36L38 28" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

          </div>
          <h5>Unmatched Quality</h5>
          <p>We deliver top-grade fire safety products and solutions to ensure your protection and peace of mind.</p>
        </div>
      </div>

      <!-- Item 2 -->
      <div class="col-md-3 text-center" data-aos="zoom-in" data-aos-delay="200">
        <div class="choose-card p-4 rounded shadow-sm h-100">
          <div class="icon mb-3">
            <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Circle Head -->
  <circle cx="32" cy="18" r="8" fill="#D32F2F"/>
  
  <!-- Body -->
  <path d="M24 38C24 34 28 32 32 32C36 32 40 34 40 38V46H24V38Z" fill="#D32F2F"/>
  
  <!-- Gear -->
  <path d="M50 42C50 45.3137 47.3137 48 44 48C40.6863 48 38 45.3137 38 42C38 38.6863 40.6863 36 44 36C47.3137 36 50 38.6863 50 42Z" fill="#D32F2F"/>
  <path d="M44 40V38M44 46V44M46 42H48M40 42H42M46.2426 39.7574L47.6569 38.3431M40.3431 45.6569L41.7574 44.2426M46.2426 44.2426L47.6569 45.6569M40.3431 38.3431L41.7574 39.7574" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

          </div>
          <h5>Expert Training</h5>
          <p>Our specialized training programs prepare your team to handle fire emergencies effectively and safely.</p>
        </div>
      </div>

      <!-- Item 3 -->
      <div class="col-md-3 text-center" data-aos="zoom-in" data-aos-delay="300">
        <div class="choose-card p-4 rounded shadow-sm h-100">
          <div class="icon mb-3">
          <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Headset Arch -->
  <path d="M12 32C12 18.7452 22.7452 8 36 8C49.2548 8 60 18.7452 60 32V40C60 43.3137 57.3137 46 54 46H50V38H54V32C54 20.9543 45.0457 12 34 12C22.9543 12 14 20.9543 14 32V38H18V46H14C10.6863 46 8 43.3137 8 40V32H12Z" fill="#D32F2F"/>
  
  <!-- Microphone -->
  <path d="M36 46C36 48.2091 34.2091 50 32 50C29.7909 50 28 48.2091 28 46H36Z" fill="#D32F2F"/>
  
  <!-- Mic Stand -->
  <path d="M32 42V46" stroke="white" stroke-width="2" stroke-linecap="round"/>
</svg>

          </div>
          <h5>24/7 Support</h5>
          <p>We are always ready to assist with fire safety solutions, maintenance, and emergency support around the clock.</p>
        </div>
      </div>

      <!-- Item 4 -->
      <div class="col-md-3 text-center" data-aos="zoom-in" data-aos-delay="400">
        <div class="choose-card p-4 rounded shadow-sm h-100">
          <div class="icon mb-3">
           <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Shield -->
  <path d="M32 2L12 12V32C12 47.464 20.536 60 32 60C43.464 60 52 47.464 52 32V12L32 2Z" fill="#D32F2F"/>
  
  <!-- Checkmark -->
  <path d="M26 32L30 36L38 28" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

          </div>
          <h5>Comprehensive Safety</h5>
          <p>Our holistic approach covers equipment, training, and regular assessments for complete fire safety compliance.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!--- Testimonial Section --->
<!-- Testimonial Section -->
<section class="testimonial-section py-5 bg-light">
  <div class="container text-center">
    <h2 class="fw-bold mb-5" data-aos="fade-down">What Our Clients Say</h2>

    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">

        <!-- Testimonial 1 -->
        <div class="carousel-item active" data-aos="fade-up">
          <div class="testimonial-card p-4 rounded shadow-sm mx-auto" style="max-width: 600px;">
            <p class="mb-4">"The team provided top-notch fire safety solutions. Their expertise and quick response made our project seamless."</p>
            <h5 class="mb-0">Rajesh Kumar</h5>
            <small class="text-muted">Facility Manager, ABC Industries</small>
          </div>
        </div>

        <!-- Testimonial 2 -->
        <div class="carousel-item" data-aos="fade-up">
          <div class="testimonial-card p-4 rounded shadow-sm mx-auto" style="max-width: 600px;">
            <p class="mb-4">"Excellent training sessions and quality fire safety products. Highly recommend their services."</p>
            <h5 class="mb-0">Priya Sharma</h5>
            <small class="text-muted">Safety Officer, XYZ IT Park</small>
          </div>
        </div>

        <!-- Testimonial 3 -->
        <div class="carousel-item" data-aos="fade-up">
          <div class="testimonial-card p-4 rounded shadow-sm mx-auto" style="max-width: 600px;">
            <p class="mb-4">"Reliable, professional, and committed. Our hospital's fire safety compliance was handled expertly."</p>
            <h5 class="mb-0">Anil Mehta</h5>
            <small class="text-muted">Operations Head, City Hospital</small>
          </div>
        </div>

      </div>

      <!-- Carousel Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
      </button>

    </div>
  </div>
</section>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
