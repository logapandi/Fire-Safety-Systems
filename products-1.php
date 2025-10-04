<?php
$PAGE_TITLE = "About";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<section class="fire-extinguisher-section py-5" style="background-color:#ffe5e5;">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-down">
      <h2 class="fw-bold text-danger">Fire Extinguishers - IS 15683</h2>
      <p class="text-dark">Supply, Servicing, and Maintenance of all types of fire extinguishers with ISI mark, ensuring highest safety and reliability.</p>
    </div>

    <!-- Section 1: Left Image, Right Content -->
    <div class="row align-items-center g-5 mb-5" data-aos="fade-up">
      <div class="col-md-6">
        <img src="assets/img/fire-extinguser.webp" alt="Supply & Servicing" class="img-fluid rounded shadow">
      </div>
      <div class="col-md-6">
        <h3 class="fw-bold text-danger">Supply & Servicing</h3>
        <p class="text-dark" >We supply and service all types of fire extinguishers compliant with IS 15683 and ISI standards. Our team ensures every unit is ready for immediate use.</p>
        <ul class="list-group list-group-flush text-dark mt-3">
          <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Installation at client sites</li>
          <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Regular inspection & replacement of defective units</li>
          <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>All datasheets and compliance certificates provided</li>
        </ul>
      </div>
    </div>

    <!-- Section 2: Right Image, Left Content -->
    <div class="row align-items-center g-5 mb-5 flex-md-row-reverse" data-aos="fade-up">
      <div class="col-md-6">
        <img src="assets/img/h.p refilling.webp" alt="H.P Testing & Refilling" class="img-fluid rounded shadow">
      </div>
      <div class="col-md-6">
        <h3 class="fw-bold text-danger">H.P Testing & Refilling</h3>
        <p class="text-dark">We provide high-pressure testing, refilling, and servicing of all fire extinguisher types to ensure optimal functionality.</p>
        <ul class="list-group list-group-flush text-dark mt-3">
          <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Certified high-pressure testing equipment</li>
          <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Refilling with original quality chemicals</li>
          <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Ensuring safety compliance and readiness</li>
        </ul>
      </div>
    </div>

    <!-- Section 3: Left Image, Right Content -->
    <div class="row align-items-center g-5 mb-5" data-aos="fade-up">
      <div class="col-md-6">
        <img src="assets/img/amc.webp" alt="AMC Maintenance" class="img-fluid rounded shadow">
      </div>
      <div class="col-md-6">
        <h3 class="fw-bold text-danger">AMC & Maintenance</h3>
        <p class="text-dark">We offer Annual Maintenance Contracts (AMC) for periodical maintenance of fire extinguishers as per IS 2190.</p>
        <ul class="list-group list-group-flush text-dark mt-3">
          <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Scheduled inspections & servicing</li>
          <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Record-keeping of all units</li>
          <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Detailed datasheets for regulatory compliance</li>
        </ul>
      </div>
    </div>
  </div>
</section>

    <!-- How We Work Section -->
  <section class="how-we-work-section py-5 bg-light">
  <div class="container" data-aos="fade-up">
    <div class="row g-4 align-items-start">
      
      <!-- Left Side: Headings -->
      <div class="col-md-4">
        <h3 class="fw-bold text-dark mb-4">How We Work</h3>
        <div class="nav flex-column nav-pills" id="howWeWorkTabs" role="tablist" aria-orientation="vertical">
          <button class="nav-link active text-dark" id="inspection-tab" data-bs-toggle="pill" data-bs-target="#inspection" type="button" role="tab" aria-controls="inspection" aria-selected="true">
            Inspection of Fire Extinguishers
          </button>
          <button class="nav-link text-dark" id="supply-tab" data-bs-toggle="pill" data-bs-target="#supply" type="button" role="tab" aria-controls="supply" aria-selected="false">
            Supply of New Extinguishers
          </button>
          <button class="nav-link text-dark" id="testing-tab" data-bs-toggle="pill" data-bs-target="#testing" type="button" role="tab" aria-controls="testing" aria-selected="false">
            H.P Testing & Refilling
          </button>
          <button class="nav-link text-dark" id="amc-tab" data-bs-toggle="pill" data-bs-target="#amc" type="button" role="tab" aria-controls="amc" aria-selected="false">
            AMC & Maintenance
          </button>
        </div>
      </div>

      <!-- Right Side: Content -->
      <div class="col-md-8">
        <div class="tab-content" id="howWeWorkTabsContent">
          
          <!-- Inspection -->
          <div class="tab-pane fade show active" id="inspection" role="tabpanel" aria-labelledby="inspection-tab">
            <h4 class="text-danger mb-3">Inspection of Existing Fire Extinguishers</h4>
            <p class="text-dark">Ensuring safety starts with regular inspections. Our team checks each fire extinguisher thoroughly to ensure its readiness and compliance with industry standards.</p>
            <ul class="list-group list-group-flush">
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Check pressure levels to ensure optimal functionality.</li>
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Inspect seals and safety pins for tampering or wear.</li>
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Verify expiry dates and replace outdated units.</li>
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Provide detailed inspection reports for compliance.</li>
            </ul>
          </div>

          <!-- Supply -->
          <div class="tab-pane fade" id="supply" role="tabpanel" aria-labelledby="supply-tab">
            <h4 class="text-danger mb-3">Supply of New Fire Extinguishers</h4>
            <p class="text-dark">We supply high-quality fire extinguishers compliant with ISI standards, tailored to the specific needs of homes, offices, and industrial spaces.</p>
            <ul class="list-group list-group-flush">
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Wide range of extinguishers for different hazards.</li>
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>ISI-marked products to meet national and international safety standards.</li>
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Customized installation based on location and risk assessment.</li>
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Timely delivery and on-site support.</li>
            </ul>
          </div>

          <!-- Testing -->
          <div class="tab-pane fade" id="testing" role="tabpanel" aria-labelledby="testing-tab">
            <h4 class="text-danger mb-3">H.P Testing, Refilling & Servicing</h4>
            <p class="text-dark">High-pressure testing and refilling ensure that your fire extinguishers remain operational and ready to perform when needed most.</p>
            <ul class="list-group list-group-flush">
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Certified high-pressure testing equipment.</li>
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Original refilling materials for optimal safety performance.</li>
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Servicing to repair wear and tear or malfunctioning components.</li>
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Maintenance records to track extinguisher health and service history.</li>
            </ul>
          </div>

          <!-- AMC -->
          <div class="tab-pane fade" id="amc" role="tabpanel" aria-labelledby="amc-tab">
            <h4 class="text-danger mb-3">AMC Agreements for Maintenance</h4>
            <p class="text-dark">Our AMC packages offer continuous support, ensuring all your fire safety equipment is always compliant, safe, and ready for use.</p>
            <ul class="list-group list-group-flush">
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Scheduled inspections and servicing at agreed intervals.</li>
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Periodic refilling and pressure testing as per standards.</li>
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>Detailed datasheets and reports for compliance audits.</li>
              <li class="list-group-item"><i class="bi bi-check-circle text-danger me-2"></i>24/7 support to address any emergency concerns.</li>
            </ul>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!--- FAQ ---->
<section class="faq-section py-5 bg-light">
  <div class="container" data-aos="fade-up">
    <h2 class="fw-bold text-center mb-5">Frequently Asked Questions</h2>

    <div class="accordion" id="faqAccordion">

      <!-- FAQ 1 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqHeading1">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">
            What is the importance of fire extinguishers in buildings?
          </button>
        </h2>
        <div id="faq1" class="accordion-collapse collapse" aria-labelledby="faqHeading1" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Fire extinguishers are essential safety devices that help control or extinguish small fires before they spread. They are required by safety regulations and protect both property and lives in case of emergencies.
          </div>
        </div>
      </div>

      <!-- FAQ 2 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqHeading2">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
            How often should fire extinguishers be inspected?
          </button>
        </h2>
        <div id="faq2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Fire extinguishers should be inspected at least once every six months. Regular inspections ensure that pressure levels, seals, and chemicals are intact and the equipment is ready to use in an emergency.
          </div>
        </div>
      </div>

      <!-- FAQ 3 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqHeading3">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
            Can I refill fire extinguishers myself?
          </button>
        </h2>
        <div id="faq3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            No, refilling fire extinguishers requires certified equipment and proper chemicals. Only trained professionals should handle refilling and servicing to ensure safety and compliance with regulations.
          </div>
        </div>
      </div>

      <!-- FAQ 4 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqHeading4">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
            What is included in an Annual Maintenance Contract (AMC)?
          </button>
        </h2>
        <div id="faq4" class="accordion-collapse collapse" aria-labelledby="faqHeading4" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            AMC covers periodic inspections, pressure testing, refilling, servicing, and record-keeping. It ensures that all fire safety equipment remains functional and compliant throughout the year.
          </div>
        </div>
      </div>

      <!-- FAQ 5 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqHeading5">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
            How can I choose the right fire extinguisher for my facility?
          </button>
        </h2>
        <div id="faq5" class="accordion-collapse collapse" aria-labelledby="faqHeading5" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            The right fire extinguisher depends on the type of fire risk, area size, and material involved. Our experts perform an assessment to recommend suitable extinguishers that meet safety codes and your specific needs.
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
