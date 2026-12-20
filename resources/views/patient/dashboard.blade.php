@extends("layouts.patient")


@section("main")
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <h1 class="display portal-title">Welcome, {{ auth()->user()->name }} </h1>
        <p class="mt-3 max-w-2xl muted">See what's coming up and keep your appointment details close.</p>
      </header>
      @if (session('success'))
        <p class="mb-5 rounded-lg bg-emerald-50 p-4 text-emerald-800" role="status">{{ session('success') }}</p>
      @endif
      @if ($canBookAppointment)
      <div class="grid gap-5 xl:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)] xl:gap-6">
        <section aria-labelledby="next-appointment-title" class="flex min-w-0 flex-col">
          <div class="mb-3 flex items-baseline justify-between gap-2">
            <h2 id="next-appointment-title" class="display text-3xl text-[#123C35] sm:text-4xl">Next appointment</h2>
          </div>
          <div class="flex grow flex-col justify-between rounded-xl border border-[#123C35] bg-[#123C35] p-5 text-white sm:p-7">
            @if ($nextAppointment)
              <div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <p class="small tabular-nums text-[#D6E7DE]">#{{ $nextAppointment->appointment_id }}</p>
                  <span @class([
                    'inline-flex w-fit whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold',
                    'border-emerald-200 bg-emerald-50 text-emerald-800' => $nextAppointment->status === 'confirmed',
                    'border-amber-200 bg-amber-50 text-amber-800' => $nextAppointment->status === 'pending',
                  ])>{{ ucfirst($nextAppointment->status) }}</span>
                </div>
                <p class="mt-5 display text-4xl sm:text-5xl">Dr. {{ $nextAppointment->doctorprofile->user->name }}</p>
                <p class="mt-1 text-[#D6E7DE]">{{ $nextAppointment->doctorprofile->specialty->name }}</p>
                <div class="mt-5 grid gap-2 border-t border-[#56746A] pt-4">
                  <p class="small text-[#D6E7DE]">{{ $nextAppointment->final_appointment_date ? 'Appointment time' : 'Proposed time' }}</p>
                  <time class="tabular-nums" datetime="{{ $appointmentTime->toIso8601String() }}">{{ $appointmentTime->format('l, j F Y · g:i a T') }}</time>
                </div>
              </div>
            @else
              <p>No upcoming appointments.</p>
            @endif
          </div>
        </section>
        <section aria-labelledby="quick-actions-title">
          <h2 id="quick-actions-title" class="mb-3 display text-3xl text-[#123C35] sm:text-4xl">Quick actions</h2>
          <ul class="grid list-none gap-2.5 p-0">
            <!-- BACKEND_LOOP_START: patient_quick_actions -->
            <li><a class="panel flex h-full items-center gap-3 p-4 hover:bg-[#E6EFEA]" href="{{ route('site.doctor.index') }}"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg></span><span><strong class="block text-sm text-[#123C35]">Book an appointment</strong><span class="small muted">Choose a doctor and a time.</span></span></a></li>
            <li><a class="panel flex h-full items-center gap-3 p-4 hover:bg-[#E6EFEA]" href="{{ route('patient.appointment.index') }}"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v12H9l-5 4zM8 9h8m-8 4h5"/></svg></span><span><strong class="block text-sm text-[#123C35]">View appointments</strong><span class="small muted">Find visit details and past appointments.</span></span></a></li>
            <li><a class="panel flex h-full items-center gap-3 p-4 hover:bg-[#E6EFEA]" href="documents.html#upload-document"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4m-5 5 5-5 5 5M4 16v4h16v-4"/></svg></span><span><strong class="block text-sm text-[#123C35]">Upload a document</strong><span class="small muted">Add a lab result or referral.</span></span></a></li>
            <!-- BACKEND_LOOP_END -->
          </ul>
          <!-- BACKEND_EMPTY_STATE -->
          <p class="portal-empty panel p-4 small muted" hidden>No quick actions are available.</p>
        </section>
      </div>

      @else
        <div class="py-10 bg-red-100 text-red-800 h-min-100 my-10 text-center">
            <h1 class="text-3xl text-center"> Oga You are not active currently</h1>
            <p class="text-xl text-center py-5">You need to update your profile in order to be able to book a doctor. </p>
            <a href="{{ route('patient.profile.show') }}" class="block text-center py-3 px-5 bg-white mx-auto w-3/5">Update Profile Here </a>
        </div>
      @endif
    </main>
@endsection
