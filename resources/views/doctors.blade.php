@extends("layouts.site")


@section("content")
  <main id="main" class="wrap directory">
    <header class="page-intro">
      <h1 class="display page-title">Find a doctor</h1>
      <p class="muted">Browse specialists in Lagos and Abuja. Compare fees, check availability, and choose a doctor for your visit.</p>
    </header>
    <section class="panel filters" aria-label="Filter doctors">
      <nav class="specialty-filters" aria-labelledby="specialty-filter-title">
        <span id="specialty-filter-title" class="filter-title">Specialty</span>
        <div class="filter-options">
          <a class="filter-chip" id="all-specialties" href="#all-specialties">All specialties</a>
          <a class="filter-chip" id="cardiology" href="#cardiology">Cardiology</a>
          <a class="filter-chip" id="pediatrics" href="#pediatrics">Pediatrics</a>
          <a class="filter-chip" id="orthopedics" href="#orthopedics">Orthopedics</a>
          <a class="filter-chip" id="dermatology" href="#dermatology">Dermatology</a>
          <a class="filter-chip" id="general-medicine" href="#general-medicine">General Medicine</a>
          <a class="filter-chip" id="obstetrics-gynecology" href="#obstetrics-gynecology">Obstetrics &amp; Gynecology</a>
        </div>
      </nav>
      <fieldset class="availability">
        <legend class="filter-title">Sample availability</legend>
        <div class="filter-options">
          <input id="available-any" name="availability" type="radio" value="any" checked>
          <label class="filter-chip" for="available-any">Any date</label>
          <input id="available-week" name="availability" type="radio" value="week">
          <label class="filter-chip tabular-nums" for="available-week">7–13 December</label>
        </div>
      </fieldset>
    </section>
    <section aria-label="Doctor results">
      <p class="small muted directory-note">Sample profiles and appointment times. All times are WAT.</p>
      <ul class="doctor-grid">
        <!-- BACKEND_LOOP_START: doctors -->
        <li class="panel doctor-card" data-specialty="cardiology" data-availability="week">
          <div class="flex items-center gap-3">
            <span class="avatar sage" aria-hidden="true">AO</span>
            <span class="specialty-pill">Cardiology</span>
          </div>
          <h3 class="doctor-name">Dr. Adebayo Ogunleye</h3>
          <p class="muted small tabular-nums">12 years of experience</p>
          <p class="clinic-location muted small"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Victoria Island, Lagos</p>
          <div class="doctor-meta">
            <p class="doctor-fee tabular-nums">₦25,000</p>
            <p class="muted small tabular-nums">Next slot <time datetime="2026-12-07T09:00+01:00">Mon, 7 Dec · 9:00 am</time></p>
          </div>
          <a class="button button-outline" href="doctor/profile#adebayo-ogunleye" aria-label="View profile for Dr. Adebayo Ogunleye">View profile</a>
        </li>
        <li class="panel doctor-card" data-specialty="pediatrics" data-availability="week">
          <div class="flex items-center gap-3">
            <span class="avatar sand" aria-hidden="true">CO</span>
            <span class="specialty-pill">Pediatrics</span>
          </div>
          <h3 class="doctor-name">Dr. Chidinma Okafor</h3>
          <p class="muted small tabular-nums">9 years of experience</p>
          <p class="clinic-location muted small"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Ikeja, Lagos</p>
          <div class="doctor-meta">
            <p class="doctor-fee tabular-nums">₦15,000</p>
            <p class="muted small tabular-nums">Next slot <time datetime="2026-12-08T10:30+01:00">Tue, 8 Dec · 10:30 am</time></p>
          </div>
          <a class="button button-outline" href="doctor/profile#chidinma-okafor" aria-label="View profile for Dr. Chidinma Okafor">View profile</a>
        </li>
        <li class="panel doctor-card" data-specialty="orthopedics" data-availability="week">
          <div class="flex items-center gap-3">
            <span class="avatar blue" aria-hidden="true">ID</span>
            <span class="specialty-pill">Orthopedics</span>
          </div>
          <h3 class="doctor-name">Dr. Ibrahim Danjuma</h3>
          <p class="muted small tabular-nums">15 years of experience</p>
          <p class="clinic-location muted small"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Wuse II, Abuja</p>
          <div class="doctor-meta">
            <p class="doctor-fee tabular-nums">₦30,000</p>
            <p class="muted small tabular-nums">Next slot <time datetime="2026-12-09T11:00+01:00">Wed, 9 Dec · 11:00 am</time></p>
          </div>
          <a class="button button-outline" href="doctor/profile#ibrahim-danjuma" aria-label="View profile for Dr. Ibrahim Danjuma">View profile</a>
        </li>
        <li class="panel doctor-card" data-specialty="dermatology" data-availability="later">
          <div class="flex items-center gap-3">
            <span class="avatar rose" aria-hidden="true">FA</span>
            <span class="specialty-pill">Dermatology</span>
          </div>
          <h3 class="doctor-name">Dr. Funke Adeyemi</h3>
          <p class="muted small tabular-nums">7 years of experience</p>
          <p class="clinic-location muted small"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Victoria Island, Lagos</p>
          <div class="doctor-meta">
            <p class="doctor-fee tabular-nums">₦20,000</p>
            <p class="muted small tabular-nums">Next slot <time datetime="2026-12-14T10:00+01:00">Mon, 14 Dec · 10:00 am</time></p>
          </div>
          <a class="button button-outline" href="doctor/profile#funke-adeyemi" aria-label="View profile for Dr. Funke Adeyemi">View profile</a>
        </li>
        <li class="panel doctor-card" data-specialty="general-medicine" data-availability="week">
          <div class="flex items-center gap-3">
            <span class="avatar sage" aria-hidden="true">EN</span>
            <span class="specialty-pill">General Medicine</span>
          </div>
          <h3 class="doctor-name">Dr. Emeka Nwosu</h3>
          <p class="muted small tabular-nums">11 years of experience</p>
          <p class="clinic-location muted small"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Ikeja, Lagos</p>
          <div class="doctor-meta">
            <p class="doctor-fee tabular-nums">₦12,000</p>
            <p class="muted small tabular-nums">Next slot <time datetime="2026-12-09T10:00+01:00">Wed, 9 Dec · 10:00 am</time></p>
          </div>
          <a class="button button-outline" href="doctor/profile#emeka-nwosu" aria-label="View profile for Dr. Emeka Nwosu">View profile</a>
        </li>
        <li class="panel doctor-card" data-specialty="obstetrics-gynecology" data-availability="later">
          <div class="flex items-center gap-3">
            <span class="avatar sand" aria-hidden="true">HB</span>
            <span class="specialty-pill">Obstetrics &amp; Gynecology</span>
          </div>
          <h3 class="doctor-name">Dr. Hauwa Bello</h3>
          <p class="muted small tabular-nums">10 years of experience</p>
          <p class="clinic-location muted small"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Wuse II, Abuja</p>
          <div class="doctor-meta">
            <p class="doctor-fee tabular-nums">₦35,000</p>
            <p class="muted small tabular-nums">Next slot <time datetime="2026-12-15T09:00+01:00">Tue, 15 Dec · 9:00 am</time></p>
          </div>
          <a class="button button-outline" href="doctor/profile#hauwa-bello" aria-label="View profile for Dr. Hauwa Bello">View profile</a>
        </li>
        <!-- BACKEND_LOOP_END -->
      </ul>
      <!-- BACKEND_EMPTY_STATE -->
      <p class="panel empty-state" hidden>No doctors are available.</p>
      <p class="panel empty-state filter-empty">No sample appointments match these filters. Choose any date or another specialty.</p>
    </section>
  </main>
@endsection
