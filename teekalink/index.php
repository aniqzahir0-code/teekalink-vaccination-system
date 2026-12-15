<?php $title = 'Home'; include __DIR__.'/includes/public_top.php'; ?>

<section class="hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="pill mb-3"><i class="bi bi-heart-pulse"></i> Every child. Every dose. On time.</span>
        <h1>Smart <span>E-Vaccination</span> for a Healthier Tomorrow</h1>
        <p class="lead mt-3 mb-4">Register your child, get reminders for upcoming vaccines and book an appointment at a nearby hospital in a few clicks. No more missed doses.</p>
        <a href="parent_register.php" class="btn btn-primary btn-lg me-2">Get Started</a>
        <a href="login.php" class="btn btn-outline-primary btn-lg">Login</a>
        <div class="d-flex gap-4 mt-5">
          <div><h3 class="fw-bold mb-0">12k+</h3><small class="text-muted">Children registered</small></div>
          <div><h3 class="fw-bold mb-0">80+</h3><small class="text-muted">Partner hospitals</small></div>
          <div><h3 class="fw-bold mb-0">98%</h3><small class="text-muted">On-time doses</small></div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-card">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong>Upcoming Vaccination</strong><span class="badge-soft b-amber">In 3 days</span>
          </div>
          <div class="notice"><div class="dot ico-indigo"><i class="bi bi-capsule"></i></div>
            <div><strong>Polio (OPV 2)</strong><br><small class="text-muted">Zara Khan &middot; 18 Nov 2026 &middot; 10:30 AM</small></div></div>
          <div class="notice"><div class="dot ico-blue"><i class="bi bi-hospital"></i></div>
            <div><strong>City Care Hospital</strong><br><small class="text-muted">Appointment approved</small></div></div>
          <div class="mt-3"><small class="text-muted">Vaccination progress</small>
            <div class="progress mt-1"><div class="progress-bar" style="width:65%"></div></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" id="features">
  <div class="container">
    <div class="text-center mb-5"><h2 class="section-title">Everything you need in one place</h2>
      <p class="text-muted">A simple digital system replacing the manual vaccination process.</p></div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3"><div class="feature"><div class="ico"><i class="bi bi-person-vcard"></i></div><h5>Child Profiles</h5><p class="text-muted mb-0">Store and update every child's details and vaccination history.</p></div></div>
      <div class="col-md-6 col-lg-3"><div class="feature"><div class="ico"><i class="bi bi-bell"></i></div><h5>Smart Reminders</h5><p class="text-muted mb-0">Get dashboard notifications before each upcoming vaccine date.</p></div></div>
      <div class="col-md-6 col-lg-3"><div class="feature"><div class="ico"><i class="bi bi-hospital"></i></div><h5>Hospital Booking</h5><p class="text-muted mb-0">Search hospitals and request an appointment instantly.</p></div></div>
      <div class="col-md-6 col-lg-3"><div class="feature"><div class="ico"><i class="bi bi-file-earmark-medical"></i></div><h5>Digital Reports</h5><p class="text-muted mb-0">Date-wise vaccination reports for parents and admin.</p></div></div>
    </div>
  </div>
</section>

<section class="section bg-white" id="how">
  <div class="container">
    <div class="text-center mb-5"><h2 class="section-title">How it works</h2></div>
    <div class="row g-4 text-center">
      <div class="col-md-3"><div class="step-num">1</div><h6>Register</h6><p class="text-muted small">Create a parent account and add your child.</p></div>
      <div class="col-md-3"><div class="step-num">2</div><h6>Choose Hospital</h6><p class="text-muted small">Pick a hospital and a convenient date.</p></div>
      <div class="col-md-3"><div class="step-num">3</div><h6>Admin Approval</h6><p class="text-muted small">Your request is reviewed and approved.</p></div>
      <div class="col-md-3"><div class="step-num">4</div><h6>Get Vaccinated</h6><p class="text-muted small">Hospital updates the status after the dose.</p></div>
    </div>
  </div>
</section>

<section class="section" id="roles">
  <div class="container">
    <div class="text-center mb-5"><h2 class="section-title">Choose your portal</h2></div>
    <div class="row g-4">
      <div class="col-md-4"><div class="feature text-center"><div class="ico mx-auto"><i class="bi bi-shield-lock"></i></div><h5>Admin</h5><p class="text-muted">Manage children, hospitals, vaccines, requests and reports.</p><a href="login.php?role=admin" class="btn btn-outline-primary">Admin Login</a></div></div>
      <div class="col-md-4"><div class="feature text-center"><div class="ico mx-auto"><i class="bi bi-people"></i></div><h5>Parent</h5><p class="text-muted">Track vaccines, book hospitals and download reports.</p><a href="login.php?role=parent" class="btn btn-primary">Parent Login</a></div></div>
      <div class="col-md-4"><div class="feature text-center"><div class="ico mx-auto"><i class="bi bi-hospital"></i></div><h5>Hospital</h5><p class="text-muted">Receive appointments and update vaccine status.</p><a href="login.php?role=hospital" class="btn btn-outline-primary">Hospital Login</a></div></div>
    </div>
    <div class="cta mt-5 d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div><h3 class="fw-bold">Don't let a dose be missed.</h3><p class="mb-0 opacity-75">Create your free parent account today.</p></div>
      <a href="parent_register.php" class="btn btn-light btn-lg">Register Now</a>
    </div>
  </div>
</section>

<?php include __DIR__.'/includes/public_bottom.php'; ?>
