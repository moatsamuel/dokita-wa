@extends("layouts.patient")

@section("main")
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <h1 id="profile-title" class="display portal-title">My profile</h1>
        <p class="mt-3 max-w-2xl muted">Manage your personal, health, and next-of-kin details.</p>
      </header>

      <div class="grid max-w-5xl items-start gap-6 xl:grid-cols-[18rem_minmax(0,1fr)]">
        <section class="panel min-w-0 overflow-hidden" aria-labelledby="patient-name">
          <div class="flex items-center gap-4 border-b border-[#E5E2DC] bg-[#E6EFEA] p-5 sm:p-6">
            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full border border-[#C5D9CD] bg-white font-bold text-[#123C35]" aria-hidden="true">TB</span>
            <div class="min-w-0">
              <h2 id="patient-name" class="display text-3xl leading-none text-[#123C35]">{{ auth()->user()->name}}</h2>
              <p class="mt-1 small muted">Patient account</p>
            </div>
          </div>
          <dl class="p-5 sm:p-6">
            <dt class="small muted">Sign-in email</dt>
            <dd class="mt-1 small font-semibold wrap-anywhere"> {{ auth()->user()->email }} </dd>
          </dl>
        </section>

        <form action="{{ route('patient.profile.store') }}" method="POST" class="grid min-w-0 gap-6" aria-labelledby="profile-title">
          @csrf
          <section class="panel min-w-0 p-5 sm:p-6" aria-labelledby="personal-details-title">
            <h2 id="personal-details-title" class="display text-3xl text-[#123C35] sm:text-4xl">Personal details</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
              <div class="field">
                <label for="patient-phone">Phone number</label>
                <input class="control tabular-nums" id="patient-phone" name="phone" type="tel" autocomplete="tel" aria-describedby="patient-phone-hint"  value="{{ old('phone', auth()->user()->patientprofile?->phone) }}" required>
                <p id="patient-phone-hint" class="small muted">Include your country code, such as +234.</p>
                @error("phone")
                  <p class="text-red-600 bg-red-100">
                    {{ $message }}
                  </p>
                @enderror
              </div>
              <div class="field">
                <label for="patient-birth-date">Date of birth</label>
                <input class="control tabular-nums" id="patient-birth-date" name="date_of_birth" type="date" autocomplete="bday" value="{{ old('date_of_birth', auth()->user()->patientprofile?->date_of_birth) }}" required>
                 @error("date_of_birth")
                  <p class="text-red-600 bg-red-100">
                    {{ $message }}
                  </p>
                @enderror
              </div>
              <div class="field">
                <label for="patient-blood-group">Blood group <span class="muted font-normal">(optional)</span></label>
                <select class="control" id="patient-blood-group" name="blood_group">
                  <option value="">Select blood group</option>
                  <option value="A+">A+</option>
                  <option value="A-">A−</option>
                  <option value="B+">B+</option>
                  <option value="B-">B−</option>
                  <option value="AB+">AB+</option>
                  <option value="AB-">AB−</option>
                  <option value="O+" selected>O+</option>
                  <option value="O-">O−</option>
                  <option value="unknown">Unknown</option>
                </select>
              </div>
              <div class="field">
                <label for="patient-genotype">Genotype <span class="muted font-normal">(optional)</span></label>
                <input class="control" id="patient-genotype" name="genotype" type="text" autocapitalize="characters" spellcheck="false" value="{{ old('genotype', auth()->user()->patientprofile?->genotype) }}">
                 @error("genotype")
                  <p class="text-red-600 bg-red-100">
                    {{ $message }}
                  </p>
                @enderror
              </div>
            </div>
          </section>

          {{-- other patient profile information not needed --}}
          {{-- <section class="panel min-w-0 p-5 sm:p-6" aria-labelledby="health-details-title">
            <h2 id="health-details-title" class="display text-3xl text-[#123C35] sm:text-4xl">Health information</h2>
            <p class="mt-2 small muted">Enter “None” where applicable. Leave a field blank if you’re unsure.</p>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
              <div class="field">
                <label for="patient-chronic-conditions">Chronic health conditions</label>
                <textarea class="control resize-y" id="patient-chronic-conditions" name="chronic_conditions" rows="3"></textarea>
              </div>
              <div class="field">
                <label for="patient-allergies">Known allergies</label>
                <textarea class="control resize-y" id="patient-allergies" name="known_allergies" rows="3"></textarea>
              </div>
              <div class="field sm:col-span-2">
                <label for="patient-medications">Current medications</label>
                <textarea class="control resize-y" id="patient-medications" name="current_medications" rows="3" aria-describedby="patient-medications-hint"></textarea>
                <p id="patient-medications-hint" class="small muted">Include the medication name and dose, if known.</p>
              </div>
            </div>
          </section>

          <section class="panel min-w-0 p-5 sm:p-6" aria-labelledby="next-of-kin-title">
            <h2 id="next-of-kin-title" class="display text-3xl text-[#123C35] sm:text-4xl">Next of kin</h2>
            <p class="mt-2 small muted">These contact details are optional.</p>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
              <div class="field sm:col-span-2">
                <label for="next-of-kin-name">Full name</label>
                <input class="control" id="next-of-kin-name" name="next_of_kin_name" type="text" autocomplete="section-kin name">
              </div>
              <div class="field">
                <label for="next-of-kin-relationship">Relationship to you</label>
                <input class="control" id="next-of-kin-relationship" name="next_of_kin_relationship" type="text">
              </div>
              <div class="field">
                <label for="next-of-kin-phone">Phone number</label>
                <input class="control tabular-nums" id="next-of-kin-phone" name="next_of_kin_phone" type="tel" autocomplete="section-kin tel" aria-describedby="next-of-kin-phone-hint">
                <p id="next-of-kin-phone-hint" class="small muted">Include the country code.</p>
              </div>
            </div>
          </section> --}}

          <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
            
            @if(auth()->user()->patientprofile()->exists())
              <p class="bg-blue-900 text-white text-center p-5">Your Profile is set. Update is coming</p>
            @else
            <button class="button" type="submit" aria-describedby="profile-save-hint">Save profile</button>
            @endif
            
          </div>
        </form>
      </div>
    </main>
@endsection