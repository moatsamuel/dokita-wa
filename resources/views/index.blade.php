@extends("layouts.site")


@section("content")
  <main id="main">
    <div class="wrap">
      <section class="hero" aria-labelledby="hero-title">
        <div>
          <h1 class="display hero-title" id="hero-title">Thoughtful care,<br class="hero-break"> <em>scheduled around your life</em></h1>
          <p class="hero-copy muted">Find a doctor in Lagos or Abuja, compare consultation fees, and see when they’re available.</p>
          <form class="panel search-panel" action="#" method="POST" aria-label="Find a doctor" aria-describedby="search-note">
            <div class="field">
              <label for="search-specialty">Specialty</label>
              <select id="search-specialty" name="specialty" class="control">
              <option value="">All specialties</option>
              <option value="cardiology">Cardiology</option>
              <option value="pediatrics">Pediatrics</option>
              <option value="orthopedics">Orthopedics</option>
              <option value="dermatology">Dermatology</option>
              <option value="general-medicine">General Medicine</option>
              <option value="obstetrics-gynecology">Obstetrics &amp; Gynecology</option>
              </select>
            </div>
            <div class="field">
              <label for="preferred-date">Preferred date</label>
              <input id="preferred-date" name="appointment_date" type="date" class="control tabular-nums">
            </div>
            <div class="search-destinations">
              <a class="button" href="doctors.html" data-search="all">Find a Doctor</a>
              <a class="button" href="doctors.html#cardiology" data-search="cardiology">Find a Doctor</a>
              <a class="button" href="doctors.html#pediatrics" data-search="pediatrics">Find a Doctor</a>
              <a class="button" href="doctors.html#orthopedics" data-search="orthopedics">Find a Doctor</a>
              <a class="button" href="doctors.html#dermatology" data-search="dermatology">Find a Doctor</a>
              <a class="button" href="doctors.html#general-medicine" data-search="general-medicine">Find a Doctor</a>
              <a class="button" href="doctors.html#obstetrics-gynecology" data-search="obstetrics-gynecology">Find a Doctor</a>
            </div>
          </form>
          <p id="search-note" class="small muted search-note">Browse sample appointment times by specialty. Date search requires a booking service.</p>
        </div>
        <div class="appointment-visual">
          <p class="visual-location"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Lagos &amp; Abuja, Nigeria</p>
          <div class="visual-emblem" aria-hidden="true"><svg width="100" height="100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></svg></div>
          <a class="panel visual-appointment" href="doctor-profile.html#adebayo-ogunleye">
            <span class="avatar sage" aria-hidden="true">AO</span>
            <span><span class="small muted">Sample appointment</span><strong>Dr. Adebayo Ogunleye</strong><span class="small muted tabular-nums">Cardiology · <time datetime="2026-12-07T09:00+01:00">Mon, 7 Dec · 9:00 am</time></span></span>
          </a>
        </div>
      </section>
      <div class="trust-strip" aria-label="Booking and care features">
        <span><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s7-3.5 7-10V5l-7-3-7 3v7c0 6.5 7 10 7 10Z"/><path d="m9 12 2 2 4-4"/></svg> MDCN-Verified Specialists</span>
        <span><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg> Instant Confirmation</span>
        <span><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2"/></svg> Secure Records</span>
      </div>
      <section class="index-section" aria-labelledby="featured-specialties">
        <div class="section-header">
          <h2 class="display section-title" id="featured-specialties">Explore by specialty</h2>
          <a class="text-link small" href="specialties.html">View all specialties</a>
        </div>
        <ul class="specialty-grid">
          <!-- BACKEND_LOOP_START: specialties -->
        <li><a class="panel specialty-card" href="doctors.html#cardiology"><img class="specialty-image" src="assets/images/specialty-placeholder.png" width="44" height="44" alt=""><span><span class="specialty-name">Cardiology</span></span></a></li>
        <li><a class="panel specialty-card" href="doctors.html#pediatrics"><img class="specialty-image" src="assets/images/specialty-placeholder.png" width="44" height="44" alt=""><span><span class="specialty-name">Pediatrics</span></span></a></li>
        <li><a class="panel specialty-card" href="doctors.html#orthopedics"><img class="specialty-image" src="assets/images/specialty-placeholder.png" width="44" height="44" alt=""><span><span class="specialty-name">Orthopedics</span></span></a></li>
        <li><a class="panel specialty-card" href="doctors.html#dermatology"><img class="specialty-image" src="assets/images/specialty-placeholder.png" width="44" height="44" alt=""><span><span class="specialty-name">Dermatology</span></span></a></li>
        <li><a class="panel specialty-card" href="doctors.html#general-medicine"><img class="specialty-image" src="assets/images/specialty-placeholder.png" width="44" height="44" alt=""><span><span class="specialty-name">General Medicine</span></span></a></li>
        <li><a class="panel specialty-card" href="doctors.html#obstetrics-gynecology"><img class="specialty-image" src="assets/images/specialty-placeholder.png" width="44" height="44" alt=""><span><span class="specialty-name">Obstetrics &amp; Gynecology</span></span></a></li>
          <!-- BACKEND_LOOP_END -->
        </ul>
        <!-- BACKEND_EMPTY_STATE -->
        <p class="panel empty-state" hidden>No specialties are available.</p>
      </section>
      <section class="index-section" aria-labelledby="featured-doctors">
        <div class="section-header">
          <h2 class="display section-title" id="featured-doctors">Featured doctors</h2>
          <a class="text-link small" href="doctors.html">View all doctors</a>
        </div>
        <ul class="doctor-grid">
          <!-- BACKEND_LOOP_START: doctors -->
        <li class="panel doctor-card">
          <div class="flex items-center gap-3">
            <span class="avatar sage" aria-hidden="true">AO</span>
            <span class="specialty-pill">Cardiology</span>
          </div>
          <h3 class="doctor-name">Dr. Adebayo Ogunleye</h3>
          <p class="muted small tabular-nums">12 years of experience</p>
          <div class="doctor-meta">
            <p class="doctor-fee tabular-nums">₦25,000</p>
            <p class="muted small tabular-nums">Next slot <time datetime="2026-12-07T09:00+01:00">Mon, 7 Dec · 9:00 am</time></p>
          </div>
          <a class="button button-outline" href="doctor-profile.html#adebayo-ogunleye" aria-label="View appointments with Dr. Adebayo Ogunleye">Book</a>
        </li>
        <li class="panel doctor-card">
          <div class="flex items-center gap-3">
            <span class="avatar sand" aria-hidden="true">CO</span>
            <span class="specialty-pill">Pediatrics</span>
          </div>
          <h3 class="doctor-name">Dr. Chidinma Okafor</h3>
          <p class="muted small tabular-nums">9 years of experience</p>
          <div class="doctor-meta">
            <p class="doctor-fee tabular-nums">₦15,000</p>
            <p class="muted small tabular-nums">Next slot <time datetime="2026-12-08T10:30+01:00">Tue, 8 Dec · 10:30 am</time></p>
          </div>
          <a class="button button-outline" href="doctor-profile.html#chidinma-okafor" aria-label="View appointments with Dr. Chidinma Okafor">Book</a>
        </li>
        <li class="panel doctor-card">
          <div class="flex items-center gap-3">
            <span class="avatar blue" aria-hidden="true">ID</span>
            <span class="specialty-pill">Orthopedics</span>
          </div>
          <h3 class="doctor-name">Dr. Ibrahim Danjuma</h3>
          <p class="muted small tabular-nums">15 years of experience</p>
          <div class="doctor-meta">
            <p class="doctor-fee tabular-nums">₦30,000</p>
            <p class="muted small tabular-nums">Next slot <time datetime="2026-12-09T11:00+01:00">Wed, 9 Dec · 11:00 am</time></p>
          </div>
          <a class="button button-outline" href="doctor-profile.html#ibrahim-danjuma" aria-label="View appointments with Dr. Ibrahim Danjuma">Book</a>
        </li>
        <li class="panel doctor-card">
          <div class="flex items-center gap-3">
            <span class="avatar rose" aria-hidden="true">FA</span>
            <span class="specialty-pill">Dermatology</span>
          </div>
          <h3 class="doctor-name">Dr. Funke Adeyemi</h3>
          <p class="muted small tabular-nums">7 years of experience</p>
          <div class="doctor-meta">
            <p class="doctor-fee tabular-nums">₦20,000</p>
            <p class="muted small tabular-nums">Next slot <time datetime="2026-12-14T10:00+01:00">Mon, 14 Dec · 10:00 am</time></p>
          </div>
          <a class="button button-outline" href="doctor-profile.html#funke-adeyemi" aria-label="View appointments with Dr. Funke Adeyemi">Book</a>
        </li>
          <!-- BACKEND_LOOP_END -->
        </ul>
        <!-- BACKEND_EMPTY_STATE -->
        <p class="panel empty-state" hidden>No doctors are available.</p>
      </section>
    </div>
  </main>
@endsection