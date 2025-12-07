<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GalleryGateway - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <!-- Custom Styling -->
  <style>
    .hero {
      background: url('assets/images/gallerygateway-hero-bg.png') center/cover no-repeat;
      color: white;
      padding: 100px 0;
      text-align: center;
      position: relative;
    }

    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.6);
    }

    .hero-content {
      position: relative;
      z-index: 2;
    }

    .features i {
      font-size: 2rem;
      color: #0d6efd;
    }

    .features .card,
    .testimonials .card,
    .events-preview .card {
      transition: all 0.3s;
    }

    .features .card:hover,
    .testimonials .card:hover,
    .events-preview .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    body {
      opacity: 0;
      transition: opacity 0.5s ease-in-out;
    }

    body.loaded {
      opacity: 1;
    }
  </style>
</head>
<body>



<?php include 'includes/nav.php'; ?>

<!-- Hero Section -->
<section class="hero">
  <div class="container hero-content">
    <h1 class="display-4 fw-bold">Welcome to GalleryGateway</h1>
    <p class="lead">Your gateway to exclusive art events, exhibitions, and more 🎨</p>
    <?php if (!isset($_SESSION['user_id'])): ?>
      <a href="register.php" class="btn btn-primary btn-lg me-3">Get Started</a>
      <a href="events.php" class="btn btn-outline-light btn-lg">Browse Events</a>
    <?php else: ?>
      <a href="dashboard.php" class="btn btn-success btn-lg">Go to Dashboard</a>
    <?php endif; ?>
  </div>
</section>

<!-- Feature Highlights -->
<section class="features py-5 bg-light">
  <div class="container">
    <div class="row text-center">
      <div class="col-md-4 mb-4">
        <div class="card p-4 h-100">
          <i class="bi bi-ticket-perforated mb-3"></i>
          <h5>Instant Booking</h5>
          <p class="text-muted">Secure your spot at top museum events in just a few clicks.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card p-4 h-100">
          <i class="bi bi-palette mb-3"></i>
          <h5>Curated Events</h5>
          <p class="text-muted">Explore exclusive art experiences tailored to your taste.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card p-4 h-100">
          <i class="bi bi-person-check mb-3"></i>
          <h5>User-Friendly</h5>
          <p class="text-muted">Easy account management with personalized dashboards.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="testimonials py-5 bg-white">
  <div class="container">
    <h2 class="text-center mb-4">What Visitors Say</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <p class="card-text">"Booking was so quick and easy. Loved the smooth experience!"</p>
            <p class="text-muted mb-0">⭐ ⭐ ⭐ ⭐ ⭐<br><strong>Aisha K.</strong> – Manchester</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <p class="card-text">"Fantastic curation of events. Highly recommend GalleryGateway."</p>
            <p class="text-muted mb-0">⭐ ⭐ ⭐ ⭐ ⭐<br><strong>Leo M.</strong> – Birmingham</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <p class="card-text">"I never miss an exhibition now — the alerts are a lifesaver!"</p>
            <p class="text-muted mb-0">⭐ ⭐ ⭐ ⭐ ⭐<br><strong>Sofia R.</strong> – London</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Events Preview -->
<section class="events-preview py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Upcoming Events</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <img src="assets/images/events/Impressionist_art.png" class="card-img-top" alt="Impressionist Nights">
          <div class="card-body">
            <h5 class="card-title">Impressionist Nights</h5>
            <p class="card-text">Nov 25, 2025 · National Gallery</p>
            <a href="event-details.php?id=1" class="btn btn-outline-primary w-100">Buy Tickets</a>
          </div>
        </div>
      </div>
      <!-- You can copy more event cards here -->
    </div>
  </div>
</section>

<!-- Animated Stats -->
<section class="py-5 text-center">
  <div class="container">
    <div class="row g-4">
      <div class="col">
        <h2><span id="stat1">100</span>+</h2>
        <p>Tickets Sold</p>
      </div>
      <div class="col">
        <h2><span id="stat2">50</span>+</h2>
        <p>Exhibitions</p>
      </div>
      <div class="col">
        <h2><span id="stat3">500</span>+</h2>
        <p>Registered Members</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="text-center py-5">
  <div class="container">
    <h3>Join hundreds of art lovers using GalleryGateway</h3>
    <?php if (!isset($_SESSION['user_id'])): ?>
      <a href="register.php" class="btn btn-primary btn-lg mt-3">Register Now</a>
    <?php else: ?>
      <a href="events.php" class="btn btn-outline-primary btn-lg mt-3">Explore Events</a>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- CountUp.js -->
<script src="https://cdn.jsdelivr.net/npm/countup.js@2.0.8/dist/countUp.min.js"></script>
<script>
  window.onload = function () {
    document.body.classList.add('loaded');

    const stat1 = new CountUp('stat1', 10000);
    const stat2 = new CountUp('stat2', 300);
    const stat3 = new CountUp('stat3', 5000);
    if (!stat1.error) {
      stat1.start(); stat2.start(); stat3.start();
    }
  };
</script>

</body>
</html>