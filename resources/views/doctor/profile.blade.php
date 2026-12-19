@extends("layouts.doctor")

@section("main")
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <h1 class="display portal-title">My profile</h1>
      </header>

      @if (session('success'))
        <p class="mb-6 max-w-5xl rounded-lg bg-emerald-50 p-4 text-emerald-800" role="status">{{ session('success') }}</p>
      @endif

      <div class="grid max-w-5xl items-start gap-6 xl:grid-cols-[18rem_minmax(0,1fr)]">
        <section class="panel min-w-0 overflow-hidden" aria-labelledby="doctor-name">
          <div class="border-b border-[#E5E2DC] bg-[#E6EFEA] p-5 sm:p-6">
            <h2 id="doctor-name" class="display text-3xl leading-none text-[#123C35] wrap-anywhere">{{ $doctor->name }}</h2>
            <p class="mt-1 small muted">Doctor account</p>
          </div>
          <dl class="p-5 sm:p-6">
            <dt class="small muted">Sign-in email</dt>
            <dd class="mt-1 small font-semibold wrap-anywhere">{{ $doctor->email }}</dd>
          </dl>
        </section>

        <section class="panel min-w-0 p-5 sm:p-6" aria-labelledby="professional-details">
          <h2 id="professional-details" class="display text-3xl text-[#123C35] sm:text-4xl">Professional details</h2>

          @if ($profile)
            <dl class="mt-5 grid gap-5 sm:grid-cols-2">
              <div>
                <dt class="small muted">Phone number</dt>
                <dd class="mt-1 tabular-nums">{{ $profile->phone }}</dd>
              </div>
              <div>
                <dt class="small muted">Specialty</dt>
                <dd class="mt-1">{{ $profile->specialty->name }}</dd>
              </div>
              <div>
                <dt class="small muted">MDCN licence number</dt>
                <dd class="mt-1 tabular-nums wrap-anywhere">{{ $profile->mdcn_license_number }}</dd>
              </div>
              <div>
                <dt class="small muted">Years of experience</dt>
                <dd class="mt-1 tabular-nums">{{ $profile->years_experience }}</dd>
              </div>
              <div>
                <dt class="small muted">Consultation fee</dt>
                <dd class="mt-1 tabular-nums">&#8358;{{ number_format($profile->consultation_fee_ngn) }}</dd>
              </div>
              <div>
                <dt class="small muted">Profile status</dt>
                <dd class="mt-1">{{ ucfirst($profile->status) }}</dd>
              </div>
              <div class="sm:col-span-2">
                <dt class="small muted">Professional bio</dt>
                <dd class="mt-1 whitespace-pre-line wrap-anywhere">{{ $profile->bio }}</dd>
              </div>
            </dl>
          @elseif ($specialties->isEmpty())
            <p class="mt-5 muted">No specialties are available. Contact support to finish setting up your profile.</p>
          @else
            <form action="{{ route('doctor.profile.store') }}" method="POST" class="mt-5 grid gap-5" aria-labelledby="professional-details">
              @csrf
              <div class="grid gap-5 sm:grid-cols-2">
                <div class="field">
                  <label for="profile-phone">Phone number</label>
                  <input class="control tabular-nums" id="profile-phone" name="phone" type="tel" autocomplete="tel" maxlength="14" aria-describedby="profile-phone-hint" value="{{ old('phone') }}" required>
                  <p id="profile-phone-hint" class="small muted">Use +234 followed by 10 digits, with no spaces.</p>
                  @error('phone')
                    <p class="small text-red-700" role="alert">{{ $message }}</p>
                  @enderror
                </div>
                <div class="field">
                  <label for="profile-specialty">Specialty</label>
                  <select class="control" id="profile-specialty" name="specialty_id" required>
                    <option value="">Select specialty</option>
                    @foreach ($specialties as $specialty)
                      <option value="{{ $specialty->id }}" @selected(old('specialty_id') == $specialty->id)>{{ $specialty->name }}</option>
                    @endforeach
                  </select>
                  @error('specialty_id')
                    <p class="small text-red-700" role="alert">{{ $message }}</p>
                  @enderror
                </div>
                <div class="field">
                  <label for="profile-licence">MDCN licence number</label>
                  <input class="control tabular-nums" id="profile-licence" name="mdcn_license_number" type="text" maxlength="255" spellcheck="false" value="{{ old('mdcn_license_number') }}" required>
                  @error('mdcn_license_number')
                    <p class="small text-red-700" role="alert">{{ $message }}</p>
                  @enderror
                </div>
                <div class="field">
                  <label for="profile-experience">Years of experience</label>
                  <input class="control tabular-nums" id="profile-experience" name="years_experience" type="number" min="0" step="1" value="{{ old('years_experience') }}" required>
                  @error('years_experience')
                    <p class="small text-red-700" role="alert">{{ $message }}</p>
                  @enderror
                </div>
                <div class="field">
                  <label for="profile-fee">Consultation fee (NGN)</label>
                  <input class="control tabular-nums" id="profile-fee" name="consultation_fee_ngn" type="number" min="0" step="1" value="{{ old('consultation_fee_ngn') }}" required>
                  @error('consultation_fee_ngn')
                    <p class="small text-red-700" role="alert">{{ $message }}</p>
                  @enderror
                </div>
              </div>
              <div class="field">
                <label for="profile-bio">Professional bio</label>
                <textarea class="control resize-y" id="profile-bio" name="bio" rows="4" maxlength="1000" required>{{ old('bio') }}</textarea>
                @error('bio')
                  <p class="small text-red-700" role="alert">{{ $message }}</p>
                @enderror
              </div>
              <button class="button w-fit" type="submit">Save profile</button>
            </form>
          @endif
        </section>
      </div>
    </main>
@endsection
