
@extends("layouts.site")


@section("content")
  <main id="main" class="wrap profile-page">
    <a class="text-link small back-link" href="doctors.html">Back to doctors</a>
    <div class="profiles">
      <!-- BACKEND_LOOP_START: doctor_profiles -->
      <article id="adebayo-ogunleye" class="profile" aria-labelledby="adebayo-ogunleye-name">
        <header class="panel profile-head">
          <span class="avatar sage" aria-hidden="true"> {{ $doctor->user->initials() }} </span>
          <div>
            <p class="specialty-pill">{{ $doctor->specialty->name }}</p>
            <h1 id="adebayo-ogunleye-name" class="display page-title">Dr. {{$doctor->user->name}}</h1>
          </div>
        </header>
        <div class="profile-layout">
          <div class="profile-details">
            <section class="panel profile-panel" aria-labelledby="adebayo-ogunleye-about">
              <h2 id="adebayo-ogunleye-about" class="display">About the doctor</h2>
              <p class="muted tabular-nums"> {{ $doctor->bio }} </p>
              <dl class="credentials">
                <div><dt>Experience</dt><dd class="tabular-nums">{{ $doctor->years_experience }} years</dd></div>
                <div><dt>MDCN licence</dt><dd class="tabular-nums">{{ $doctor->mdcn_license_number  }}</dd></div>
              </dl>
            </section>
          </div>
          <section class="panel profile-panel booking-panel" aria-labelledby="adebayo-ogunleye-booking">
            <h2 id="adebayo-ogunleye-booking" class="display">Book a consultation</h2>
            <p class="booking-fee tabular-nums"><strong>₦{{$doctor->consultation_fee_ngn}}</strong> <span class="muted small">per consultation</span></p>
            <p class="muted small">As at: {{ date("Y-M-d") }} </p>
            <p>Phone: 
              @auth
                {{ $doctor->phone }}
              @endauth
              @guest
                You need to login to see the Doctor's phone Number
              @endguest
              
            </p>
            <!-- BACKEND_EMPTY_STATE -->
            
            <a class="button" href="{{ route('patient.appointment.create', ["doctorslug"=>$doctor->slug]) }}"> Book Appointment</a>

          </section>
        </div>
      </article>
      
      <!-- BACKEND_LOOP_END -->
    </div>
  </main>
@endsection