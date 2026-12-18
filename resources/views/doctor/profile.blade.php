@extends("layouts.doctor")


@section("main")
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <h1 class="display portal-title">My profile</h1>
        <p class="mt-3 max-w-2xl muted">Manage your professional details, consultation fee, and weekly availability.</p>
      </header>
      <section class="mb-6 rounded-xl border border-[#123C35] bg-[#123C35] p-5 text-white sm:p-7" aria-labelledby="doctor-profile-summary">
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div class="flex items-center gap-3">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-[#E6EFEA] font-bold text-[#123C35]" aria-hidden="true">AO</span>
            <div>
              <h2 id="doctor-profile-summary" class="display text-3xl sm:text-4xl">Dr. {{auth()->user()->name }}</h2>
              <p class="mt-1 small text-[#D6E7DE]">Cardiology · <span class="tabular-nums">MDCN/R/48219</span></p>
            </div>
          </div>
          <span class="inline-flex w-fit rounded-full border px-2.5 py-0.5 text-xs font-bold whitespace-nowrap border-emerald-200 bg-emerald-50 text-emerald-800">Available</span>
        </div>
        <div class="mt-5 flex flex-wrap items-baseline justify-between gap-3 border-t border-[#56746A] pt-4">
          <p class="flex items-center gap-2 small"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Lakeside Specialist Clinic, Victoria Island, Lagos</p>
          <p class="small">Consultation fee <strong class="ml-1 tabular-nums">₦25,000</strong></p>
        </div>
      </section>
      <div class="grid grid-cols-1 gap-6">
        <section class="panel p-5 sm:p-6" aria-labelledby="professional-details">
          <h2 id="professional-details" class="display text-3xl text-[#123C35] sm:text-4xl">Professional details</h2>
          <form class="mt-4 grid gap-4" action="#" method="POST" aria-labelledby="professional-details">
            <input type="hidden" name="action" value="update_profile">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
              <div class="field">
                <label for="profile-name">Full name</label>
                <input class="control" id="profile-name" name="full_name" type="text" autocomplete="name" value="Adebayo Ogunleye" required>
              </div>
              <div class="field">
                <label for="profile-phone">Phone number</label>
                <input class="control tabular-nums" id="profile-phone" name="phone" type="tel" autocomplete="tel" value="+234 803 412 8890" required>
              </div>
              <div class="field">
                <label for="profile-specialty">Specialty</label>
                <select class="control" id="profile-specialty" name="specialty" required>
                  <option value="cardiology" selected>Cardiology</option>
                  <option value="pediatrics">Pediatrics</option>
                  <option value="orthopedics">Orthopedics</option>
                  <option value="dermatology">Dermatology</option>
                  <option value="general-medicine">General Medicine</option>
                  <option value="obstetrics-gynecology">Obstetrics &amp; Gynecology</option>
                </select>
              </div>
              <div class="field">
                <label for="profile-licence">MDCN licence number</label>
                <input class="control tabular-nums" id="profile-licence" name="mdcn_license_number" type="text" value="MDCN/R/48219" required>
              </div>
              <div class="field">
                <label for="profile-experience">Years of experience</label>
                <input class="control tabular-nums" id="profile-experience" name="years_experience" type="number" value="12" min="0" step="1" required>
              </div>
              <div class="field">
                <label for="profile-fee">Consultation fee (₦)</label>
                <input class="control tabular-nums" id="profile-fee" name="consultation_fee_ngn" type="number" value="25000" min="0" step="1" required>
              </div>
            </div>
            <div class="field">
              <label for="profile-bio">Professional bio</label>
              <textarea class="control" id="profile-bio" name="bio" rows="3" maxlength="1000" required>Cardiologist with 12 years of practice, offering heart health assessments, blood pressure reviews, and follow-up consultations for adults.</textarea>
            </div>
            <button class="button w-fit" type="submit">Save profile</button>
          </form>
        </section>

      </div>
    </main>
@endsection