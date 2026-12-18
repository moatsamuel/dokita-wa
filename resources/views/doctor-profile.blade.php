
@extends("layouts.site")


@section("content")
  <main id="main" class="wrap profile-page">
    <a class="text-link small back-link" href="doctors.html">Back to doctors</a>
    <div class="profiles">
      <!-- BACKEND_LOOP_START: doctor_profiles -->
      <article id="adebayo-ogunleye" class="profile" aria-labelledby="adebayo-ogunleye-name">
        <header class="panel profile-head">
          <span class="avatar sage" aria-hidden="true">AO</span>
          <div>
            <p class="specialty-pill">Cardiology</p>
            <h1 id="adebayo-ogunleye-name" class="display page-title">Dr. Adebayo Ogunleye</h1>
            <p class="muted small"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Victoria Island, Lagos</p>
          </div>
        </header>
        <div class="profile-layout">
          <div class="profile-details">
            <section class="panel profile-panel" aria-labelledby="adebayo-ogunleye-about">
              <h2 id="adebayo-ogunleye-about" class="display">About the doctor</h2>
              <p class="muted tabular-nums">Dr. Ogunleye is a cardiologist with 12 years of practice. He sees adults for heart health assessments, blood pressure reviews, and follow-up consultations.</p>
              <dl class="credentials">
                <div><dt>Experience</dt><dd class="tabular-nums">12 years</dd></div>
                <div><dt>MDCN licence</dt><dd class="tabular-nums">MDCN/R/48219</dd></div>
              </dl>
            </section>
            <section class="panel profile-panel" aria-labelledby="adebayo-ogunleye-clinic">
              <h2 id="adebayo-ogunleye-clinic" class="display">Clinic</h2>
              <p><strong>Lakeside Specialist Clinic</strong></p>
              <p class="muted tabular-nums">14 Adeola Odeku St, Victoria Island, Lagos</p>
              <p class="muted tabular-nums">Sample phone number +234 803 412 8890</p>
            </section>
          </div>
          <section class="panel profile-panel booking-panel" aria-labelledby="adebayo-ogunleye-booking">
            <h2 id="adebayo-ogunleye-booking" class="display">Book a consultation</h2>
            <p class="booking-fee tabular-nums"><strong>₦25,000</strong> <span class="muted small">per consultation</span></p>
            <p class="muted small">Sample times · December 2026 · WAT</p>
            <ul class="slot-list tabular-nums">
              <!-- BACKEND_LOOP_START: appointment_slots -->
              <li><a class="button button-outline" href="auth/login.html?intent=booking&amp;doctor=adebayo-ogunleye&amp;slot=2026-12-07T09:00"><span>Mon, 7 Dec</span><time datetime="2026-12-07T09:00+01:00">9:00 am</time></a></li>
              <li><a class="button button-outline" href="auth/login.html?intent=booking&amp;doctor=adebayo-ogunleye&amp;slot=2026-12-08T11:30"><span>Tue, 8 Dec</span><time datetime="2026-12-08T11:30+01:00">11:30 am</time></a></li>
              <!-- BACKEND_LOOP_END -->
            </ul>
            <!-- BACKEND_EMPTY_STATE -->
            <p class="panel empty-state" hidden>No appointment slots are available.</p>
            <a class="button" href="auth/login.html?intent=booking&amp;doctor=adebayo-ogunleye">Log in to book</a>
          </section>
        </div>
      </article>
      <article id="chidinma-okafor" class="profile" aria-labelledby="chidinma-okafor-name">
        <header class="panel profile-head">
          <span class="avatar sand" aria-hidden="true">CO</span>
          <div>
            <p class="specialty-pill">Pediatrics</p>
            <h1 id="chidinma-okafor-name" class="display page-title">Dr. Chidinma Okafor</h1>
            <p class="muted small"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Ikeja, Lagos</p>
          </div>
        </header>
        <div class="profile-layout">
          <div class="profile-details">
            <section class="panel profile-panel" aria-labelledby="chidinma-okafor-about">
              <h2 id="chidinma-okafor-about" class="display">About the doctor</h2>
              <p class="muted tabular-nums">Dr. Okafor sees infants, children, and teenagers for routine checkups and follow-up visits. She has 9 years of practice in pediatrics and works with parents and caregivers throughout each visit.</p>
              <dl class="credentials">
                <div><dt>Experience</dt><dd class="tabular-nums">9 years</dd></div>
                <div><dt>MDCN licence</dt><dd class="tabular-nums">MDCN/R/51034</dd></div>
              </dl>
            </section>
            <section class="panel profile-panel" aria-labelledby="chidinma-okafor-clinic">
              <h2 id="chidinma-okafor-clinic" class="display">Clinic</h2>
              <p><strong>Allen Avenue Family Clinic</strong></p>
              <p class="muted tabular-nums">22 Allen Avenue, Ikeja, Lagos</p>
              <p class="muted tabular-nums">Sample phone number +234 812 550 1934</p>
            </section>
          </div>
          <section class="panel profile-panel booking-panel" aria-labelledby="chidinma-okafor-booking">
            <h2 id="chidinma-okafor-booking" class="display">Book a consultation</h2>
            <p class="booking-fee tabular-nums"><strong>₦15,000</strong> <span class="muted small">per consultation</span></p>
            <p class="muted small">Sample times · December 2026 · WAT</p>
            <ul class="slot-list tabular-nums">
              <!-- BACKEND_LOOP_START: appointment_slots -->
              <li><a class="button button-outline" href="auth/login.html?intent=booking&amp;doctor=chidinma-okafor&amp;slot=2026-12-08T10:30"><span>Tue, 8 Dec</span><time datetime="2026-12-08T10:30+01:00">10:30 am</time></a></li>
              <li><a class="button button-outline" href="auth/login.html?intent=booking&amp;doctor=chidinma-okafor&amp;slot=2026-12-10T14:00"><span>Thu, 10 Dec</span><time datetime="2026-12-10T14:00+01:00">2:00 pm</time></a></li>
              <!-- BACKEND_LOOP_END -->
            </ul>
            <!-- BACKEND_EMPTY_STATE -->
            <p class="panel empty-state" hidden>No appointment slots are available.</p>
            <a class="button" href="auth/login.html?intent=booking&amp;doctor=chidinma-okafor">Log in to book</a>
          </section>
        </div>
      </article>
      <article id="ibrahim-danjuma" class="profile" aria-labelledby="ibrahim-danjuma-name">
        <header class="panel profile-head">
          <span class="avatar blue" aria-hidden="true">ID</span>
          <div>
            <p class="specialty-pill">Orthopedics</p>
            <h1 id="ibrahim-danjuma-name" class="display page-title">Dr. Ibrahim Danjuma</h1>
            <p class="muted small"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Wuse II, Abuja</p>
          </div>
        </header>
        <div class="profile-layout">
          <div class="profile-details">
            <section class="panel profile-panel" aria-labelledby="ibrahim-danjuma-about">
              <h2 id="ibrahim-danjuma-about" class="display">About the doctor</h2>
              <p class="muted tabular-nums">Dr. Danjuma has 15 years of practice in orthopedics. He sees patients for joint pain, injuries, and follow-up care after fractures.</p>
              <dl class="credentials">
                <div><dt>Experience</dt><dd class="tabular-nums">15 years</dd></div>
                <div><dt>MDCN licence</dt><dd class="tabular-nums">MDCN/R/39872</dd></div>
              </dl>
            </section>
            <section class="panel profile-panel" aria-labelledby="ibrahim-danjuma-clinic">
              <h2 id="ibrahim-danjuma-clinic" class="display">Clinic</h2>
              <p><strong>Wuse Specialist Clinic</strong></p>
              <p class="muted tabular-nums">Plot 8 Aminu Kano Crescent, Wuse II, Abuja</p>
              <p class="muted tabular-nums">Sample phone number +234 909 221 4401</p>
            </section>
          </div>
          <section class="panel profile-panel booking-panel" aria-labelledby="ibrahim-danjuma-booking">
            <h2 id="ibrahim-danjuma-booking" class="display">Book a consultation</h2>
            <p class="booking-fee tabular-nums"><strong>₦30,000</strong> <span class="muted small">per consultation</span></p>
            <p class="muted small">Sample times · December 2026 · WAT</p>
            <ul class="slot-list tabular-nums">
              <!-- BACKEND_LOOP_START: appointment_slots -->
              <li><a class="button button-outline" href="auth/login.html?intent=booking&amp;doctor=ibrahim-danjuma&amp;slot=2026-12-09T11:00"><span>Wed, 9 Dec</span><time datetime="2026-12-09T11:00+01:00">11:00 am</time></a></li>
              <li><a class="button button-outline" href="auth/login.html?intent=booking&amp;doctor=ibrahim-danjuma&amp;slot=2026-12-10T09:30"><span>Thu, 10 Dec</span><time datetime="2026-12-10T09:30+01:00">9:30 am</time></a></li>
              <!-- BACKEND_LOOP_END -->
            </ul>
            <!-- BACKEND_EMPTY_STATE -->
            <p class="panel empty-state" hidden>No appointment slots are available.</p>
            <a class="button" href="auth/login.html?intent=booking&amp;doctor=ibrahim-danjuma">Log in to book</a>
          </section>
        </div>
      </article>
      <article id="funke-adeyemi" class="profile" aria-labelledby="funke-adeyemi-name">
        <header class="panel profile-head">
          <span class="avatar rose" aria-hidden="true">FA</span>
          <div>
            <p class="specialty-pill">Dermatology</p>
            <h1 id="funke-adeyemi-name" class="display page-title">Dr. Funke Adeyemi</h1>
            <p class="muted small"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Victoria Island, Lagos</p>
          </div>
        </header>
        <div class="profile-layout">
          <div class="profile-details">
            <section class="panel profile-panel" aria-labelledby="funke-adeyemi-about">
              <h2 id="funke-adeyemi-about" class="display">About the doctor</h2>
              <p class="muted tabular-nums">Dr. Adeyemi has 7 years of practice in dermatology. She provides consultations for skin, hair, and nail concerns, including follow-up visits for persistent conditions.</p>
              <dl class="credentials">
                <div><dt>Experience</dt><dd class="tabular-nums">7 years</dd></div>
                <div><dt>MDCN licence</dt><dd class="tabular-nums">MDCN/R/54120</dd></div>
              </dl>
            </section>
            <section class="panel profile-panel" aria-labelledby="funke-adeyemi-clinic">
              <h2 id="funke-adeyemi-clinic" class="display">Clinic</h2>
              <p><strong>Lakeside Specialist Clinic</strong></p>
              <p class="muted tabular-nums">14 Adeola Odeku St, Victoria Island, Lagos</p>
              <p class="muted tabular-nums">Sample phone number +234 803 412 8890</p>
            </section>
          </div>
          <section class="panel profile-panel booking-panel" aria-labelledby="funke-adeyemi-booking">
            <h2 id="funke-adeyemi-booking" class="display">Book a consultation</h2>
            <p class="booking-fee tabular-nums"><strong>₦20,000</strong> <span class="muted small">per consultation</span></p>
            <p class="muted small">Sample times · December 2026 · WAT</p>
            <ul class="slot-list tabular-nums">
              <!-- BACKEND_LOOP_START: appointment_slots -->
              <li><a class="button button-outline" href="auth/login.html?intent=booking&amp;doctor=funke-adeyemi&amp;slot=2026-12-14T10:00"><span>Mon, 14 Dec</span><time datetime="2026-12-14T10:00+01:00">10:00 am</time></a></li>
              <li><a class="button button-outline" href="auth/login.html?intent=booking&amp;doctor=funke-adeyemi&amp;slot=2026-12-15T13:30"><span>Tue, 15 Dec</span><time datetime="2026-12-15T13:30+01:00">1:30 pm</time></a></li>
              <!-- BACKEND_LOOP_END -->
            </ul>
            <!-- BACKEND_EMPTY_STATE -->
            <p class="panel empty-state" hidden>No appointment slots are available.</p>
            <a class="button" href="auth/login.html?intent=booking&amp;doctor=funke-adeyemi">Log in to book</a>
          </section>
        </div>
      </article>
      <article id="emeka-nwosu" class="profile" aria-labelledby="emeka-nwosu-name">
        <header class="panel profile-head">
          <span class="avatar sage" aria-hidden="true">EN</span>
          <div>
            <p class="specialty-pill">General Medicine</p>
            <h1 id="emeka-nwosu-name" class="display page-title">Dr. Emeka Nwosu</h1>
            <p class="muted small"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Ikeja, Lagos</p>
          </div>
        </header>
        <div class="profile-layout">
          <div class="profile-details">
            <section class="panel profile-panel" aria-labelledby="emeka-nwosu-about">
              <h2 id="emeka-nwosu-about" class="display">About the doctor</h2>
              <p class="muted tabular-nums">Dr. Nwosu has 11 years of practice in general medicine. He sees adults for routine checkups, new symptoms, and ongoing care.</p>
              <dl class="credentials">
                <div><dt>Experience</dt><dd class="tabular-nums">11 years</dd></div>
                <div><dt>MDCN licence</dt><dd class="tabular-nums">MDCN/R/46011</dd></div>
              </dl>
            </section>
            <section class="panel profile-panel" aria-labelledby="emeka-nwosu-clinic">
              <h2 id="emeka-nwosu-clinic" class="display">Clinic</h2>
              <p><strong>Allen Avenue Family Clinic</strong></p>
              <p class="muted tabular-nums">22 Allen Avenue, Ikeja, Lagos</p>
              <p class="muted tabular-nums">Sample phone number +234 812 550 1934</p>
            </section>
          </div>
          <section class="panel profile-panel booking-panel" aria-labelledby="emeka-nwosu-booking">
            <h2 id="emeka-nwosu-booking" class="display">Book a consultation</h2>
            <p class="booking-fee tabular-nums"><strong>₦12,000</strong> <span class="muted small">per consultation</span></p>
            <p class="muted small">Sample times · December 2026 · WAT</p>
            <ul class="slot-list tabular-nums">
              <!-- BACKEND_LOOP_START: appointment_slots -->
              <li><a class="button button-outline" href="auth/login.html?intent=booking&amp;doctor=emeka-nwosu&amp;slot=2026-12-09T10:00"><span>Wed, 9 Dec</span><time datetime="2026-12-09T10:00+01:00">10:00 am</time></a></li>
              <li><a class="button button-outline" href="auth/login.html?intent=booking&amp;doctor=emeka-nwosu&amp;slot=2026-12-11T15:30"><span>Fri, 11 Dec</span><time datetime="2026-12-11T15:30+01:00">3:30 pm</time></a></li>
              <!-- BACKEND_LOOP_END -->
            </ul>
            <!-- BACKEND_EMPTY_STATE -->
            <p class="panel empty-state" hidden>No appointment slots are available.</p>
            <a class="button" href="auth/login.html?intent=booking&amp;doctor=emeka-nwosu">Log in to book</a>
          </section>
        </div>
      </article>
      <article id="hauwa-bello" class="profile" aria-labelledby="hauwa-bello-name">
        <header class="panel profile-head">
          <span class="avatar sand" aria-hidden="true">HB</span>
          <div>
            <p class="specialty-pill">Obstetrics &amp; Gynecology</p>
            <h1 id="hauwa-bello-name" class="display page-title">Dr. Hauwa Bello</h1>
            <p class="muted small"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Wuse II, Abuja</p>
          </div>
        </header>
        <div class="profile-layout">
          <div class="profile-details">
            <section class="panel profile-panel" aria-labelledby="hauwa-bello-about">
              <h2 id="hauwa-bello-about" class="display">About the doctor</h2>
              <p class="muted tabular-nums">Dr. Bello has 10 years of practice in obstetrics and gynecology. She provides routine gynecology consultations and follow-up visits during pregnancy.</p>
              <dl class="credentials">
                <div><dt>Experience</dt><dd class="tabular-nums">10 years</dd></div>
                <div><dt>MDCN licence</dt><dd class="tabular-nums">MDCN/R/52946</dd></div>
              </dl>
            </section>
            <section class="panel profile-panel" aria-labelledby="hauwa-bello-clinic">
              <h2 id="hauwa-bello-clinic" class="display">Clinic</h2>
              <p><strong>Wuse Specialist Clinic</strong></p>
              <p class="muted tabular-nums">Plot 8 Aminu Kano Crescent, Wuse II, Abuja</p>
              <p class="muted tabular-nums">Sample phone number +234 909 221 4401</p>
            </section>
          </div>
          <section class="panel profile-panel booking-panel" aria-labelledby="hauwa-bello-booking">
            <h2 id="hauwa-bello-booking" class="display">Book a consultation</h2>
            <p class="booking-fee tabular-nums"><strong>₦35,000</strong> <span class="muted small">per consultation</span></p>
            <p class="muted small">Sample times · December 2026 · WAT</p>
            <ul class="slot-list tabular-nums">
              <!-- BACKEND_LOOP_START: appointment_slots -->
              <li><a class="button button-outline" href="auth/login.html?intent=booking&amp;doctor=hauwa-bello&amp;slot=2026-12-15T09:00"><span>Tue, 15 Dec</span><time datetime="2026-12-15T09:00+01:00">9:00 am</time></a></li>
              <li><a class="button button-outline" href="auth/login.html?intent=booking&amp;doctor=hauwa-bello&amp;slot=2026-12-16T13:00"><span>Wed, 16 Dec</span><time datetime="2026-12-16T13:00+01:00">1:00 pm</time></a></li>
              <!-- BACKEND_LOOP_END -->
            </ul>
            <!-- BACKEND_EMPTY_STATE -->
            <p class="panel empty-state" hidden>No appointment slots are available.</p>
            <a class="button" href="auth/login.html?intent=booking&amp;doctor=hauwa-bello">Log in to book</a>
          </section>
        </div>
      </article>
      <!-- BACKEND_LOOP_END -->
    </div>
    <!-- BACKEND_EMPTY_STATE -->
    <p class="panel empty-state" hidden>No doctor profile is available.</p>
  </main>
@endsection