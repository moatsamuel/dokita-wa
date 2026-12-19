@extends("layouts.doctor")


@section("main")
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <h1 class="display portal-title">Welcome, Dr. {{auth()->user()->name}}</h1>
        <p class="mt-3 max-w-2xl muted">Review appointment requests and your cardiology schedule.</p>
      </header>

      @if(auth()->user()->can_doctor())
      <section aria-label="Practice overview" class="mb-8">
        <ul class="grid list-none grid-cols-2 gap-3 p-0 sm:gap-4 xl:grid-cols-4">
          <!-- BACKEND_LOOP_START: doctor_statistics -->
          <li class="panel flex min-h-35 flex-col items-start justify-between p-4 sm:p-5">
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg></span>
            <p class="display mt-3 text-4xl tabular-nums text-[#123C35]">4</p>
            <p class="mt-1 small font-semibold muted">Today’s Appointments</p>
          </li>
          <li class="panel flex min-h-35 flex-col items-start justify-between p-4 sm:p-5">
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5v5l3 1.5"/></svg></span>
            <p class="display mt-3 text-4xl tabular-nums text-[#123C35]">2</p>
            <p class="mt-1 small font-semibold muted">Pending Requests</p>
          </li>
          <li class="panel flex min-h-35 flex-col items-start justify-between p-4 sm:p-5">
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg></span>
            <p class="display mt-3 text-4xl tabular-nums text-[#123C35]">3</p>
            <p class="mt-1 small font-semibold muted">Completed This Week</p>
          </li>
          <li class="panel flex min-h-35 flex-col items-start justify-between p-4 sm:p-5">
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2m1-15a3 3 0 0 1 0 6m3 9v-2a4 4 0 0 0-2-3.5"/></svg></span>
            <p class="display mt-3 text-4xl tabular-nums text-[#123C35]">4</p>
            <p class="mt-1 small font-semibold muted">Total Patients</p>
          </li>
          <!-- BACKEND_LOOP_END -->
        </ul>
        <!-- BACKEND_EMPTY_STATE -->
        <p class="portal-empty panel p-4 small muted" hidden>No practice statistics are available.</p>
      </section>
      <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
        <section aria-labelledby="pending-approval">
          <header class="mb-3 flex flex-wrap items-baseline justify-between gap-2">
            <h2 id="pending-approval" class="display text-3xl text-[#123C35] sm:text-4xl">Pending Approval</h2>
            <a class="text-link small" href="appointments.html">View appointments</a>
          </header>
          <ul class="grid list-none gap-3 p-0">
            <!-- BACKEND_LOOP_START: pending_appointments -->
            <li class="panel p-4 sm:p-5">
              <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                  <a class="text-link text-[#123C35]" href="patient-record.html#zainab-abdullahi">Zainab Abdullahi</a>
                  <p class="mt-1 small muted">Follow-up</p>
                </div>
                <span class="inline-flex w-fit rounded-full border px-2.5 py-0.5 text-xs font-bold whitespace-nowrap border-amber-200 bg-amber-50 text-amber-800">Pending</span>
              </div>
              <p class="mt-3 flex items-center gap-2 small muted"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg> <time class="tabular-nums" datetime="2026-12-08T14:00+01:00">Tue, 8 Dec 2026 · 2:00 pm WAT</time></p>
              <div class="mt-4 flex flex-wrap gap-2 border-t border-[#E5E2DC] pt-3">
                <form action="#" method="POST">
                  <input type="hidden" name="appointment_reference" value="MRD-NG-2026-0844">
                  <button class="button" type="submit" name="action" value="accept">Accept<span class="sr-only"> appointment for Zainab Abdullahi</span></button>
                </form>
                <button class="button button-outline text-[#9C3F2C]!" type="button" data-modal-target="reject-appointment" data-modal-toggle="reject-appointment" data-record-id="MRD-NG-2026-0844" data-target-input="#reject-appointment-id" aria-haspopup="dialog">Reject<span class="sr-only"> appointment for Zainab Abdullahi</span></button>
              </div>
            </li>
            <li class="panel p-4 sm:p-5">
              <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                  <a class="text-link text-[#123C35]" href="patient-record.html#ngozi-eze">Ngozi Eze</a>
                  <p class="mt-1 small muted">Initial consultation</p>
                </div>
                <span class="inline-flex w-fit rounded-full border px-2.5 py-0.5 text-xs font-bold whitespace-nowrap border-amber-200 bg-amber-50 text-amber-800">Pending</span>
              </div>
              <p class="mt-3 flex items-center gap-2 small muted"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg> <time class="tabular-nums" datetime="2026-12-09T10:00+01:00">Wed, 9 Dec 2026 · 10:00 am WAT</time></p>
              <div class="mt-4 flex flex-wrap gap-2 border-t border-[#E5E2DC] pt-3">
                <form action="#" method="POST">
                  <input type="hidden" name="appointment_reference" value="MRD-NG-2026-0845">
                  <button class="button" type="submit" name="action" value="accept">Accept<span class="sr-only"> appointment for Ngozi Eze</span></button>
                </form>
                <button class="button button-outline text-[#9C3F2C]!" type="button" data-modal-target="reject-appointment" data-modal-toggle="reject-appointment" data-record-id="MRD-NG-2026-0845" data-target-input="#reject-appointment-id" aria-haspopup="dialog">Reject<span class="sr-only"> appointment for Ngozi Eze</span></button>
              </div>
            </li>
            <!-- BACKEND_LOOP_END -->
          </ul>
          <!-- BACKEND_EMPTY_STATE -->
          <p class="portal-empty panel p-4 small muted" hidden>No requests are awaiting approval.</p>
        </section>
        <section aria-labelledby="today-schedule">
          <header class="mb-3 flex flex-wrap items-baseline justify-between gap-2">
            <h2 id="today-schedule" class="display text-3xl text-[#123C35] sm:text-4xl">Today’s schedule</h2>
            <p class="small muted tabular-nums"><time datetime="2026-12-04">Fri, 4 Dec 2026</time></p>
          </header>
          <ul class="panel list-none divide-y divide-[#E5E2DC] p-0">
            <!-- BACKEND_LOOP_START: confirmed_appointments -->
            <li class="grid gap-2 p-4 sm:grid-cols-[minmax(6rem,auto)_1fr_auto] sm:items-center sm:p-5">
              <p class="small font-bold text-[#123C35]"><time class="tabular-nums" datetime="2026-12-04T09:00+01:00">9:00 am WAT</time></p>
              <div>
                <a class="text-link small" href="patient-record.html#zainab-abdullahi">Zainab Abdullahi</a>
                <p class="small muted">Follow-up</p>
              </div>
              <span class="inline-flex w-fit rounded-full border px-2.5 py-0.5 text-xs font-bold whitespace-nowrap border-emerald-200 bg-emerald-50 text-emerald-800">Confirmed</span>
            </li>
            <li class="grid gap-2 p-4 sm:grid-cols-[minmax(6rem,auto)_1fr_auto] sm:items-center sm:p-5">
              <p class="small font-bold text-[#123C35]"><time class="tabular-nums" datetime="2026-12-04T11:30+01:00">11:30 am WAT</time></p>
              <div>
                <a class="text-link small" href="patient-record.html#ngozi-eze">Ngozi Eze</a>
                <p class="small muted">Initial consultation</p>
              </div>
              <span class="inline-flex w-fit rounded-full border px-2.5 py-0.5 text-xs font-bold whitespace-nowrap border-emerald-200 bg-emerald-50 text-emerald-800">Confirmed</span>
            </li>
            <li class="grid gap-2 p-4 sm:grid-cols-[minmax(6rem,auto)_1fr_auto] sm:items-center sm:p-5">
              <p class="small font-bold text-[#123C35]"><time class="tabular-nums" datetime="2026-12-04T14:00+01:00">2:00 pm WAT</time></p>
              <div>
                <a class="text-link small" href="patient-record.html#babatunde-adesina">Babatunde Adesina</a>
                <p class="small muted">Follow-up</p>
              </div>
              <span class="inline-flex w-fit rounded-full border px-2.5 py-0.5 text-xs font-bold whitespace-nowrap border-emerald-200 bg-emerald-50 text-emerald-800">Confirmed</span>
            </li>
            <!-- BACKEND_LOOP_END -->
          </ul>
          <!-- BACKEND_EMPTY_STATE -->
          <p class="portal-empty panel p-4 small muted" hidden>No confirmed appointments are scheduled for today.</p>
          <p class="mt-3 small muted">Changes to appointments require the backend.</p>
        </section>
      </div>
      @else
        <div class="py-10 bg-red-100 text-red-800 h-min-100 my-10 text-center">
            <h1 class="text-3xl text-center"> Oga You are not active currently</h1>
            <p class="text-xl text-center py-5">You need to update your profile and be activated by an admin </p>
            <a href="{{ route('doctor.profile.show') }}" class="block text-center py-3 px-5 bg-white mx-auto w-3/5">Update Profile Here </a>
        </div>

      @endif
    </main>
@endsection

@section("script")
  <script src="/assets/js/app.js"></script>
@endsection
