<?php
// includes/footer.php
?>
<footer class="mt-auto text-white pt-5" style="background: #0b0b0f;">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="d-flex align-items-center mb-3">
          <img src="assets/img/sslogo-og.png" width="42" height="42" class="me-2" alt="">
          <h5 class="mb-0">Sri Sai Fire Safety Syatems</h5>
        </div>
        <p class="small opacity-75">fire protection: design, supply, installation, AMC, audits & training for residential, commercial and industrial facilities.</p>
        <div class="d-flex gap-3">
          <a class="text-white-50" href="#"><i class="bi bi-facebook"></i></a>
          <a class="text-white-50" href="#"><i class="bi bi-instagram"></i></a>
          <a class="text-white-50" href="#"><i class="bi bi-linkedin"></i></a>
          <a class="text-white-50" href="#"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
      <div class="col-md-2">
        <h6 class="text-uppercase small">Quick Links</h6>
        <ul class="list-unstyled small">
          <li><a href="/about.php" class="link-light link-underline-opacity-0">About</a></li>
          <li><a href="/services.php" class="link-light link-underline-opacity-0">Services</a></li>
          <li><a href="/products.php" class="link-light link-underline-opacity-0">Products</a></li>
          <li><a href="/projects.php" class="link-light link-underline-opacity-0">Projects</a></li>
          <li><a href="/contact.php" class="link-light link-underline-opacity-0">Contact</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h6 class="text-uppercase small">Contact</h6>
        <ul class="list-unstyled small mb-3">
          <li><i class="bi bi-geo-alt-fill me-2"></i><?= htmlspecialchars($SITE['address']) ?></li>
          <li><i class="bi bi-telephone-fill me-2"></i><a class="link-light link-underline-opacity-0" href="tel:<?= htmlspecialchars($SITE['phone']) ?>"><?= htmlspecialchars($SITE['phone']) ?></a></li>
          <li><i class="bi bi-envelope-fill me-2"></i><a class="link-light link-underline-opacity-0" href="mailto:<?= htmlspecialchars($SITE['email']) ?>"><?= htmlspecialchars($SITE['email']) ?></a></li>
        </ul>
        <a href="/assets/FireShield_Company_Profile.pdf" class="btn btn-outline-light btn-sm"><i class="bi bi-file-earmark-text me-1"></i> Company Profile</a>
      </div>
      <div class="col-md-3">
        <h6 class="text-uppercase small">Certifications</h6>
        <div class="d-flex align-items-center gap-3">
          <img src="/assets/img/cert-iso.svg" alt="ISO" width="56" height="56">
          <div class="small opacity-75">ISO 9001:2015 Quality Management<br>ISO 45001:2018 OH&S</div>
        </div>
      </div>
    </div>
    <hr class="border-secondary my-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pb-4 small text-white">
  <div>© <span id="y"></span> Sri Sai Fire Safety Systems. All rights reserved.</div>
  <div>Designed by <a href="https://www.sldigitalinfo.com" target="_blank" class="text-decoration-none text-danger fw-bold">SL Digital Info</a></div>
</div>
  </div>
</footer>


<script>
  // Automatically update year
  document.getElementById('y').textContent = new Date().getFullYear();
</script>
<!-- JS -->
<script src="/assets/js/main.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS Animation JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

<script>
  AOS.init({
    duration: 1000,
    once: true
  });
</script>
</body>
</html>
