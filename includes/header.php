<?php

require_once __DIR__ . '/config.php';
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= htmlspecialchars($SITE['description']) ?>">
  <meta name="keywords" content="<?= htmlspecialchars($SITE['keywords']) ?>">
  <title><?= htmlspecialchars($SITE['title_prefix']) ?><?= isset($PAGE_TITLE) ? ' | ' . htmlspecialchars($PAGE_TITLE) : '' ?></title>
  <link rel="icon" type="image/svg+xml" href="/assets/img/logo.svg">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="/assets/css/style.css">

  <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- AOS Animation CSS -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">


  <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  /* Nave bar Section */
  <style>
  /* Center align the dropdown menu */
  .navbar-nav .dropdown-menu {
    left: 50% !important;
    transform: translateX(-50%);
  }

  /* Hover effect for dropdown items */
  .dropdown-menu .dropdown-item {
    transition: all 0.3s ease;
    color: #333;
  }

  .dropdown-menu .dropdown-item:hover {
    background-color: #ff4d4d;
    color: white;
  }

  /* Dropdown toggle hover effect */
  .nav-link.dropdown-toggle:hover {
    color: #ffcc00 !important;
  }

  /* Premium shadow and transition */
  .dropdown-menu {
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    border-radius: 0.5rem;
    transition: all 0.3s ease;
  }

  .navbar-nav .dropdown:hover > .dropdown-menu {
    display: block;
    opacity: 1;
  }

 /* Navbar Links Padding and Animation */
  .navbar-nav .nav-link {
    padding: 8px 20px;
    transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
  }

  .navbar-nav .nav-link:hover {
    background-color: rgba(255, 255, 255, 0.28);
    color: #fff;
    transform: scale(1.05);
  }

  /* Dropdown Items Padding and Animation */
  .dropdown-menu .dropdown-item {
    padding: 10px 20px;
    transition: background-color 0.3s ease, transform 0.2s ease;
  }

  .dropdown-menu .dropdown-item:hover {
    background-color: rgba(255, 0, 0, 1);
    transform: scale(1.02);
    color:white;
  }

  /* Button Animation */
  .btn-warning {
    transition: background-color 0.3s ease, transform 0.2s ease;
  }

  .btn-warning:hover {
    background-color: #e69500;
    transform: scale(1.05);
  }
  /* About Section */
    .zoom-img {
    transition: transform 0.3s ease;
  }

  .about-card:hover .zoom-img {
    transform: scale(1.05);
  }

  /* Optional: smooth shadow and slight lift on hover */
.about-card {
  background-color: #fff;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.about-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

.about-card img.zoom-img {
  transition: transform 0.5s ease;
}

.about-card:hover img.zoom-img {
  transform: scale(1.1);
}

.about-card .card-overlay {
  position: absolute;
  top:0; left:0;
  width:100%; height:100%;
  background: rgba(211, 47, 47, 0.05);
  pointer-events: none;
  transition: background 0.3s ease;
}

.about-card:hover .card-overlay {
  background: rgba(211, 47, 47, 0.15);
}

.about-card h5 {
  font-family: 'Roboto', sans-serif;
  font-weight:600;
}

.about-card p {
  font-family: 'Roboto', sans-serif;
  color: #555;
  font-size:0.95rem;
}




 .mission-vision-section {
    position: relative;
    color: white;
  }
  
  .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.56); /* Dark overlay */
    z-index: 1;
  }

  .mission-vision-section .container {
    position: relative;
    z-index: 2;
  }

  .vertical-line {
    width: 4px;
    background-color: red;
    height: 300px; /* adjust as needed */
  }

  h3 {
    font-family: 'Roboto', sans-serif;
    font-weight: bold;
    color: #ff0000;
  
  }

  p, li {
    font-family: 'Roboto', sans-serif;
    color: white;
  }

  ul li {
    margin-bottom: 0.5rem;
  }

/* Products Section */
.products-section {
    background-color: #9d0000ff;
  }

  .product-card {
    background-color: #ffc5c56f;
    border: none;
    transition: all 0.3s ease;
    padding: 20px;
    border-radius: 10px;
    color: white;
    position: relative;
    overflow: hidden;
  }

  .product-card:hover {
    background-color: #ffffff;
    color: #ff0000;
    transform: translateY(-10px);
  }

  .product-card:hover .btn-custom {
    background-color: #ff0000;
    color: white;
    border-color: #ff0000;
  }

  .product-img {
    max-height: 200px;
    object-fit: cover;
    border-radius: 10px;
    transition: transform 0.3s ease;
  }

  .product-card:hover .product-img {
    transform: scale(1.05);
  }

  .btn-custom {
    border: 2px solid #ffffffff;
    color: #ffffffff;
    transition: all 0.3s ease;
  }

  .btn-custom:hover {
    background-color: #ff0000;
    color: white;
  }

  h5 {
    font-family: 'Roboto', sans-serif;
    font-weight: bold;
    font-size: 1.1rem;
  }

  p {
    font-family: 'Roboto', sans-serif;
    font-size: 0.95rem;
  }
  /* Why chooose us */
  .why-choose-us {
    background-color: #fff;
  }

  .choose-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #e0e0e0;
  }

  .choose-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  }

  .choose-card h5 {
    font-family: 'Roboto', sans-serif;
    color: #d32f2f;
    margin-bottom: 15px;
    font-weight: 600;
  }

  .choose-card p {
    font-family: 'Roboto', sans-serif;
    color: #555;
    font-size: 0.95rem;
  }

  .icon img {
    filter: brightness(1);
    transition: transform 0.3s ease;
  }

  .choose-card:hover .icon img {
    transform: scale(1.2);
  }
  /* Testimonial Section */
  .testimonial-section {
  background-color: #f9f9f9;
}

.testimonial-card {
  background-color: #fff;
  border: 1px solid #e0e0e0;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.testimonial-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.testimonial-card p {
  font-family: 'Roboto', sans-serif;
  font-size: 1rem;
  color: #555;
}

.testimonial-card h5 {
  font-family: 'Roboto', sans-serif;
  color: #d32f2f;
  font-weight: 600;
}

.testimonial-card small {
  color: #777;
}



  .hover-card:hover {
    transform: translateY(-5px);
    transition: all 0.3s ease;
  }

  .zoom-img {
    transition: transform 0.5s ease;
  }

  .zoom-img:hover {
    transform: scale(1.1);
  }
  /* Process*/
   .hover-scale:hover {
    transform: scale(1.05);
    transition: transform 0.3s ease;
  }
  .hydrant-system-section ul li {
    margin-bottom: 0.75rem;
  }



  /* Adjust for smaller screens */
@media (max-width: 991px) {
  .card-body h5 {
    text-align: center;
  }
}

/* Input focus style */
.form-control:focus {
  border-color: #dc3545;
  box-shadow: 0 0 5px rgba(220, 53, 69, 0.5);
}

/* Button hover effect */
.btn-danger:hover {
  background-color: #c82333;
  border-color: #bd2130;
}

/* Smooth rounded corners */
.rounded-4 {
  border-radius: 12px !important;
}



h2 {
  position: relative;
}

h2::after {
  content: '';
  display: block;
  width: 60px;
  height: 4px;
  background-color: #dc3545;
  margin: 12px auto 0;
  border-radius: 2px;
}

.icon {
  transition: transform 0.3s ease;
}

.card:hover .icon {
  transform: scale(1.1);
}

.btn-danger {
  transition: background-color 0.3s ease, transform 0.3s ease;
}

.btn-danger:hover {
  background-color: #c82333;
  transform: translateY(-3px);
}

</style>
</head>
<body class="d-flex flex-column min-vh-100">
  <!-- Top bar -->
  <div class="text-dark small py-2 bg-dark d-none d-md-flex">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
      <div>
        <i class="bi bi-telephone-fill me-1 text-white "></i>
        <a class="text-white text-decoration-none" href="tel:<?= htmlspecialchars($SITE['phone']) ?>"><?= htmlspecialchars($SITE['phone']) ?></a>
        <span class="mx-2 text-white ">|</span>
        <i class="bi bi-envelope-fill me-1 text-white "></i>
        <a class="text-white text-decoration-none" href="mailto:<?= htmlspecialchars($SITE['email']) ?>"><?= htmlspecialchars($SITE['email']) ?></a>
      </div>
      <div>
        <i class="bi bi-geo-alt-fill me-1 text-white "></i><span style="color: white;"><?= htmlspecialchars($SITE['city']) ?></span>

      </div>
    </div>
</div>

