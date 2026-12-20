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
        @forelse($doctors as $doctor)
        <li class="panel doctor-card" data-specialty="cardiology" data-availability="week">
          <div class="flex items-center gap-3">
            <span class="avatar sage" aria-hidden="true"> {{ $doctor->user->initials() }} </span>
            <span class="specialty-pill">{{ $doctor->specialty->name  }} </span>
          </div>
          <h3 class="doctor-name">Dr. {{$doctor->user->name }}</h3>
          <p class="muted small tabular-nums">{{ $doctor->years_experience }} years of experience</p>
          <div class="doctor-meta">
            <p class="doctor-fee tabular-nums">Consultation Fee: ₦{{ $doctor->consultation_fee_ngn}}</p>
           
          </div>
          <a class="button button-outline" href="doctor/{{ $doctor->slug}}" aria-label="View profile for Dr. Adebayo Ogunleye">View profile</a>
        </li>
        @empty
        <li>
          <p>
            No active doctor at the moment.
          </p>
        </li>
        @endforelse

        <!-- BACKEND_LOOP_END -->
      </ul>
      <!-- BACKEND_EMPTY_STATE -->
      <p class="panel empty-state" hidden>No doctors are available.</p>
      <p class="panel empty-state filter-empty">No sample appointments match these filters. Choose any date or another specialty.</p>
    </section>
  </main>
@endsection
