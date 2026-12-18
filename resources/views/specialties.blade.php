@extends("layouts.site")


@section("content")
  <main id="main" class="wrap specialties-page">
    <header class="page-intro">
      <h1 class="display page-title">Medical specialties</h1>
      <p class="muted">Choose a specialty to see doctors, clinic locations, consultation fees, and sample appointment times.</p>
    </header>
    <section aria-label="Specialty directory">
      <ul class="specialty-grid">
        <!-- BACKEND_LOOP_START: specialties -->
        <li><a class="panel specialty-card" href="doctors.html#cardiology"><img class="specialty-image" src="assets/images/specialty-placeholder.png" width="44" height="44" alt=""><span><span class="specialty-name">Cardiology</span><span class="specialty-description">Heart health, blood pressure, and follow-up care.</span></span></a></li>
        <li><a class="panel specialty-card" href="doctors.html#pediatrics"><img class="specialty-image" src="assets/images/specialty-placeholder.png" width="44" height="44" alt=""><span><span class="specialty-name">Pediatrics</span><span class="specialty-description">Checkups and consultations for infants, children, and teens.</span></span></a></li>
        <li><a class="panel specialty-card" href="doctors.html#orthopedics"><img class="specialty-image" src="assets/images/specialty-placeholder.png" width="44" height="44" alt=""><span><span class="specialty-name">Orthopedics</span><span class="specialty-description">Care for bones, joints, and movement.</span></span></a></li>
        <li><a class="panel specialty-card" href="doctors.html#dermatology"><img class="specialty-image" src="assets/images/specialty-placeholder.png" width="44" height="44" alt=""><span><span class="specialty-name">Dermatology</span><span class="specialty-description">Consultations for skin, hair, and nail concerns.</span></span></a></li>
        <li><a class="panel specialty-card" href="doctors.html#general-medicine"><img class="specialty-image" src="assets/images/specialty-placeholder.png" width="44" height="44" alt=""><span><span class="specialty-name">General Medicine</span><span class="specialty-description">Routine checkups, new symptoms, and ongoing care.</span></span></a></li>
        <li><a class="panel specialty-card" href="doctors.html#obstetrics-gynecology"><img class="specialty-image" src="assets/images/specialty-placeholder.png" width="44" height="44" alt=""><span><span class="specialty-name">Obstetrics &amp; Gynecology</span><span class="specialty-description">Reproductive health, pregnancy care, and routine consultations.</span></span></a></li>
        <!-- BACKEND_LOOP_END -->
      </ul>
      <!-- BACKEND_EMPTY_STATE -->
      <p class="panel empty-state" hidden>No specialties are available.</p>
    </section>
  </main>
@endsection
