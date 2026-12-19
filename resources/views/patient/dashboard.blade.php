@extends("layouts.patient")


@section("main")
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <h1 class="display portal-title">Welcome, {{ auth()->user()->name }} </h1>
        <p class="mt-3 max-w-2xl muted">See what's coming up and keep your appointment details close.</p>
      </header>
      @if(auth()->user()->can_book_appointment())
      <div class="grid gap-5 xl:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)] xl:gap-6">
        <section aria-labelledby="next-appointment-title" class="flex min-w-0 flex-col">
          <div class="mb-3 flex items-baseline justify-between gap-2">
            <h2 id="next-appointment-title" class="display text-3xl text-[#123C35] sm:text-4xl">Next appointment</h2>
          </div>
          <div class="flex grow flex-col justify-between rounded-xl border border-[#123C35] bg-[#123C35] p-5 text-white sm:p-7">
            <div>
              <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="small tabular-nums text-[#D6E7DE]">#MRD-NG-2026-0842</p>
                <span class="inline-flex w-fit whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold border-emerald-200 bg-emerald-50 text-emerald-800">Confirmed</span>
              </div>
              <p class="mt-5 display text-4xl sm:text-5xl">Dr. Adebayo Ogunleye</p>
              <p class="mt-1 text-[#D6E7DE]">Cardiology</p>
              <div class="mt-5 grid gap-2 border-t border-[#56746A] pt-4">
                <p class="flex items-center gap-2 small"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg> <time class="tabular-nums" datetime="2026-12-07T09:00+01:00">Monday, 7 December 2026 · 9:00 am WAT</time></p>
                <p class="flex items-center gap-2 small"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg> Lakeside Specialist Clinic, Victoria Island, Lagos</p>
              </div>
            </div>
            <div class="mt-6 flex flex-wrap gap-2">
              <a class="button button-outline" href="appointments.html">View appointment</a>
              <a class="button button-outline" href="appointment-confirmation.html">View confirmation</a>
            </div>
          </div>
        </section>
        <section aria-labelledby="quick-actions-title">
          <h2 id="quick-actions-title" class="mb-3 display text-3xl text-[#123C35] sm:text-4xl">Quick actions</h2>
          <ul class="grid list-none gap-2.5 p-0">
            <!-- BACKEND_LOOP_START: patient_quick_actions -->
            <li><a class="panel flex h-full items-center gap-3 p-4 hover:bg-[#E6EFEA]" href="book-appointment.html"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg></span><span><strong class="block text-sm text-[#123C35]">Book an appointment</strong><span class="small muted">Choose a doctor and a time.</span></span></a></li>
            <li><a class="panel flex h-full items-center gap-3 p-4 hover:bg-[#E6EFEA]" href="appointments.html"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v12H9l-5 4zM8 9h8m-8 4h5"/></svg></span><span><strong class="block text-sm text-[#123C35]">View appointments</strong><span class="small muted">Find visit details and past appointments.</span></span></a></li>
            <li><a class="panel flex h-full items-center gap-3 p-4 hover:bg-[#E6EFEA]" href="documents.html#upload-document"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4m-5 5 5-5 5 5M4 16v4h16v-4"/></svg></span><span><strong class="block text-sm text-[#123C35]">Upload a document</strong><span class="small muted">Add a lab result or referral.</span></span></a></li>
            <!-- BACKEND_LOOP_END -->
          </ul>
          <!-- BACKEND_EMPTY_STATE -->
          <p class="portal-empty panel p-4 small muted" hidden>No quick actions are available.</p>
        </section>
      </div>
      <section aria-label="Appointment activity" class="mt-8 sm:mt-10">
          <header class="mb-4 flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="display text-3xl text-[#123C35] sm:text-4xl">Appointment activity</h2>
            <a class="text-link small" href="appointments.html">View appointment history</a>
          </header>
        <div class="panel overflow-x-auto">
          <table class="portal-table w-full min-w-[37rem] text-left text-sm">
            <caption class="sr-only">Recent appointment activity</caption>
            <thead class="bg-[#F5F4EF] text-[#5C635E]"><tr><th scope="col">Reference</th><th scope="col">Doctor</th><th scope="col">Date and time</th><th scope="col">Status</th></tr></thead>
            <tbody>
              <!-- BACKEND_LOOP_START: recent_appointments -->
              <tr>
                <th class="tabular-nums" scope="row">#MRD-NG-2026-0843</th>
                <td>Dr. Funke Adeyemi<span class="block muted">Dermatology</span></td>
                <td><time class="tabular-nums" datetime="2026-12-14T10:00+01:00">Mon, 14 Dec 2026 · 10:00 am WAT</time></td>
                <td><span class="inline-flex w-fit whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold border-amber-200 bg-amber-50 text-amber-800">Pending</span></td>
              </tr>
              <tr>
                <th class="tabular-nums" scope="row">#MRD-NG-2026-0819</th>
                <td>Dr. Emeka Nwosu<span class="block muted">General Medicine</span></td>
                <td><time class="tabular-nums" datetime="2026-11-30T10:00+01:00">Mon, 30 Nov 2026 · 10:00 am WAT</time></td>
                <td><span class="inline-flex w-fit whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold border-stone-300 bg-stone-100 text-stone-700">Completed</span></td>
              </tr>
              <tr>
                <th class="tabular-nums" scope="row">#MRD-NG-2026-0808</th>
                <td>Dr. Ibrahim Danjuma<span class="block muted">Orthopedics</span></td>
                <td><time class="tabular-nums" datetime="2026-11-27T11:00+01:00">Fri, 27 Nov 2026 · 11:00 am WAT</time></td>
                <td><span class="inline-flex w-fit whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold border-rose-200 bg-rose-50 text-rose-800">Cancelled</span></td>
              </tr>
              <!-- BACKEND_LOOP_END -->
            </tbody>
          </table>
        </div>
        <!-- BACKEND_EMPTY_STATE -->
        <p class="portal-empty panel p-4 small muted" hidden>No appointment activity yet.</p>
      </section>
      @else
        <div class="py-10 bg-red-100 text-red-800 h-min-100 my-10 text-center">
            <h1 class="text-3xl text-center"> Oga You are not active currently</h1>
            <p class="text-xl text-center py-5">You need to update your profile in order to be able to book a doctor. </p>
            <a href="{{ route('patient.profile.show') }}" class="block text-center py-3 px-5 bg-white mx-auto w-3/5">Update Profile Here </a>
        </div>
      @endif
    </main>
@endsection
  