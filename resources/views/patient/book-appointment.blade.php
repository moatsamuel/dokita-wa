  @extends("layouts.patient")


  @section("main")
    <main id="main" class="portal-main">
      <nav class="mb-5 flex flex-wrap gap-x-3 gap-y-1 text-sm" aria-label="Booking progress">
        <span class="font-bold text-[#123C35]" aria-current="step"> Appointment</span>
      </nav>
      <header class="mb-7 sm:mb-9">
        <h1 class="display portal-title">Book an appointment</h1>
        <p class="mt-3 max-w-2xl muted">Request a consultation time and tell the doctor what you’d like to discuss.</p>
      </header>
      <form class="booking-flow grid items-start gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(18rem,1fr)] xl:gap-6" action="{{ route('patient.appointment.save', ["doctorslug"=> $doctor->slug])}}" method="POST" enctype="multipart/form-data" aria-label="Book an appointment" >
        @csrf
        <div class="grid min-w-0 gap-4">
          <section class="panel p-5 sm:p-6" aria-labelledby="choose-time">
            <h2 id="choose-time" class="display text-3xl text-[#123C35]">Date and time</h2>
            <fieldset class="mt-3 grid gap-4">
              <legend class="pb-3 small muted">Pick Date and Time of the appointment</legend>
              <div>
                
                <div class="flex flex-wrap gap-2">
                
                  <label class="portal-choice inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full border border-[#E5E2DC] bg-white px-3 small font-semibold tabular-nums">
                    <span class="sr-only">Proposed date and time</span>
                    <input name="date" type="datetime-local" value="{{ old('date') }}" aria-describedby="booking-timezone" required>
                  </label>
                  @error("date")
                    <p class="py-10 text-center text-red-800 bg-red-50"> {{ $message }} </p>
                  @enderror
                </div>
                <p id="booking-timezone" class="mt-2 small muted">Times are in West Africa Time (WAT).</p>

              </div>

            </fieldset>
          </section>
          <section class="panel grid gap-4 p-5 sm:p-6" aria-labelledby="visit-details">
            <h2 id="visit-details" class="display text-3xl text-[#123C35]">Reason for visit</h2>
            <div class="field">
              <label for="visit-reason">What would you like to discuss?</label>
              <textarea id="visit-reason" name="visit_reason" class="control" rows="4" maxlength="1000" placeholder="For example, a follow-up on a recent check-up." required>{{old('visit_reason')}}</textarea>
              @error("visit_reason")
                    <p class="py-10 text-center text-red-800 bg-red-50"> {{ $message }} </p>
              @enderror
            </div>
          
          </section>
        </div>
        <aside class="panel bg-[#F4F8F4]! p-5 sm:p-6 xl:sticky xl:top-6" aria-labelledby="booking-summary">
          <h2 id="booking-summary" class="display mb-3 text-3xl text-[#123C35]">Appointment summary</h2>
      <dl class="divide-y divide-[#E5E2DC] ">
            <div class="grid gap-1 py-2.5 sm:grid-cols-[7.5rem_1fr] sm:gap-3"><dt class="small muted">Doctor</dt><dd class="small font-semibold">Dr. {{$doctor->user->name}}</dd></div>
            <div class="grid gap-1 py-2.5 sm:grid-cols-[7.5rem_1fr] sm:gap-3"><dt class="small muted">Specialty</dt><dd class="small font-semibold">{{$doctor->specialty->name}}</dd></div>
            <div class="grid gap-1 py-2.5 sm:grid-cols-[7.5rem_1fr] sm:gap-3"><dt class="small muted">Consultation</dt><dd class="small font-semibold"><span class="tabular-nums">₦{{$doctor->consultation_fee_ngn}}</span></dd></div>
          </dl>
          <div class="mt-4 grid gap-2">
            <button class="btn bg-green-700 text-white px-5 py-2">Book Appointment</button>
          </div>
        </aside>
      </form>
    </main>
  @endsection
