@extends("layouts.admin")

@section("main")
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <h1 class="display portal-title">Clinic overview</h1>
        <p class="mt-3 max-w-2xl muted">Review patient registrations, doctor accounts, appointments, and revenue.</p>
      </header>
      <section aria-label="Key metrics" class="mb-7">
        <ul class="grid list-none grid-cols-2 gap-3 p-0 sm:gap-4 xl:grid-cols-4">
          <!-- BACKEND_LOOP_START: admin_statistics -->
          <li class="panel flex min-h-35 flex-col items-start justify-between p-4 sm:p-5">
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2m1-15a3 3 0 0 1 0 6m3 9v-2a4 4 0 0 0-2-3.5"/></svg></span>
            <p class="display mt-3 text-3xl tabular-nums text-[#123C35] sm:text-4xl">5</p>
            <p class="mt-1 small font-semibold muted">Total Patients</p>
          </li>
          <li class="panel flex min-h-35 flex-col items-start justify-between p-4 sm:p-5">
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2"/></svg></span>
            <p class="display mt-3 text-3xl tabular-nums text-[#123C35] sm:text-4xl">7</p>
            <p class="mt-1 small font-semibold muted">Active Doctors</p>
          </li>
          <li class="panel flex min-h-35 flex-col items-start justify-between p-4 sm:p-5">
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg></span>
            <p class="display mt-3 text-3xl tabular-nums text-[#123C35] sm:text-4xl">12</p>
            <p class="mt-1 small font-semibold muted">Appointments This Month</p>
          </li>
          <li class="panel flex min-h-35 flex-col items-start justify-between p-4 sm:p-5">
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-[#E6EFEA] text-[#123C35]"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg></span>
            <p class="display mt-3 text-3xl tabular-nums text-[#123C35] sm:text-4xl">₦200,000</p>
            <p class="mt-1 small font-semibold muted">Revenue This Month</p>
          </li>
          <!-- BACKEND_LOOP_END -->
        </ul>
        <!-- BACKEND_EMPTY_STATE -->
        <p class="portal-empty panel p-4 small muted" hidden>No overview figures are available.</p>
      </section>
      <div class="mb-8 grid gap-5 xl:grid-cols-2">
        <section class="panel p-5 sm:p-6" aria-labelledby="appointments-by-specialty">
          <h2 id="appointments-by-specialty" class="display text-3xl text-[#123C35] sm:text-4xl">Appointments by Specialty</h2>
          <p class="mt-1 small muted">December 2026</p>
          <ul class="mt-4 grid list-none gap-3 p-0">
            <!-- BACKEND_LOOP_START: appointments_by_specialty -->
            <li>
              <div class="mb-1.5 flex items-baseline justify-between gap-3 small">
                <span class="font-semibold">Cardiology</span><span class="tabular-nums muted">9 / 12</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-[#E6EFEA]" role="meter" aria-label="Cardiology" aria-valuemin="0" aria-valuemax="12" aria-valuenow="9">
                <div class="h-full w-[75.00%] rounded-full bg-[#456F5E]"></div>
              </div>
            </li>
            <li>
              <div class="mb-1.5 flex items-baseline justify-between gap-3 small">
                <span class="font-semibold">Pediatrics</span><span class="tabular-nums muted">1 / 12</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-[#E6EFEA]" role="meter" aria-label="Pediatrics" aria-valuemin="0" aria-valuemax="12" aria-valuenow="1">
                <div class="h-full w-[8.33%] rounded-full bg-[#456F5E]"></div>
              </div>
            </li>
            <li>
              <div class="mb-1.5 flex items-baseline justify-between gap-3 small">
                <span class="font-semibold">Orthopedics</span><span class="tabular-nums muted">0 / 12</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-[#E6EFEA]" role="meter" aria-label="Orthopedics" aria-valuemin="0" aria-valuemax="12" aria-valuenow="0">
                <div class="h-full w-[0.00%] rounded-full bg-[#456F5E]"></div>
              </div>
            </li>
            <li>
              <div class="mb-1.5 flex items-baseline justify-between gap-3 small">
                <span class="font-semibold">Dermatology</span><span class="tabular-nums muted">1 / 12</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-[#E6EFEA]" role="meter" aria-label="Dermatology" aria-valuemin="0" aria-valuemax="12" aria-valuenow="1">
                <div class="h-full w-[8.33%] rounded-full bg-[#456F5E]"></div>
              </div>
            </li>
            <li>
              <div class="mb-1.5 flex items-baseline justify-between gap-3 small">
                <span class="font-semibold">General Medicine</span><span class="tabular-nums muted">0 / 12</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-[#E6EFEA]" role="meter" aria-label="General Medicine" aria-valuemin="0" aria-valuemax="12" aria-valuenow="0">
                <div class="h-full w-[0.00%] rounded-full bg-[#456F5E]"></div>
              </div>
            </li>
            <li>
              <div class="mb-1.5 flex items-baseline justify-between gap-3 small">
                <span class="font-semibold">Obstetrics &amp; Gynecology</span><span class="tabular-nums muted">1 / 12</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-[#E6EFEA]" role="meter" aria-label="Obstetrics &amp; Gynecology" aria-valuemin="0" aria-valuemax="12" aria-valuenow="1">
                <div class="h-full w-[8.33%] rounded-full bg-[#456F5E]"></div>
              </div>
            </li>
            <!-- BACKEND_LOOP_END -->
          </ul>
          <!-- BACKEND_EMPTY_STATE -->
          <p class="portal-empty panel p-4 small muted" hidden>No appointment data is available.</p>
        </section>
        <section class="panel p-5 sm:p-6" aria-labelledby="status-distribution">
          <h2 id="status-distribution" class="display text-3xl text-[#123C35] sm:text-4xl">Status Distribution</h2>
          <p class="mt-1 small muted">December 2026</p>
          <ul class="mt-4 grid list-none gap-3 p-0">
            <!-- BACKEND_LOOP_START: status_distribution -->
            <li>
              <div class="mb-1.5 flex items-baseline justify-between gap-3 small">
                <span class="font-semibold">Confirmed</span><span class="tabular-nums muted">4 / 12</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-[#E6EFEA]" role="meter" aria-label="Confirmed" aria-valuemin="0" aria-valuemax="12" aria-valuenow="4">
                <div class="h-full w-[33.33%] rounded-full bg-[#38725A]"></div>
              </div>
            </li>
            <li>
              <div class="mb-1.5 flex items-baseline justify-between gap-3 small">
                <span class="font-semibold">Pending</span><span class="tabular-nums muted">3 / 12</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-[#E6EFEA]" role="meter" aria-label="Pending" aria-valuemin="0" aria-valuemax="12" aria-valuenow="3">
                <div class="h-full w-[25.00%] rounded-full bg-[#AE771D]"></div>
              </div>
            </li>
            <li>
              <div class="mb-1.5 flex items-baseline justify-between gap-3 small">
                <span class="font-semibold">Completed</span><span class="tabular-nums muted">3 / 12</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-[#E6EFEA]" role="meter" aria-label="Completed" aria-valuemin="0" aria-valuemax="12" aria-valuenow="3">
                <div class="h-full w-[25.00%] rounded-full bg-[#77766F]"></div>
              </div>
            </li>
            <li>
              <div class="mb-1.5 flex items-baseline justify-between gap-3 small">
                <span class="font-semibold">In Progress</span><span class="tabular-nums muted">1 / 12</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-[#E6EFEA]" role="meter" aria-label="In Progress" aria-valuemin="0" aria-valuemax="12" aria-valuenow="1">
                <div class="h-full w-[8.33%] rounded-full bg-[#467992]"></div>
              </div>
            </li>
            <li>
              <div class="mb-1.5 flex items-baseline justify-between gap-3 small">
                <span class="font-semibold">No-Show</span><span class="tabular-nums muted">1 / 12</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-[#E6EFEA]" role="meter" aria-label="No-Show" aria-valuemin="0" aria-valuemax="12" aria-valuenow="1">
                <div class="h-full w-[8.33%] rounded-full bg-[#A35949]"></div>
              </div>
            </li>
            <li>
              <div class="mb-1.5 flex items-baseline justify-between gap-3 small">
                <span class="font-semibold">Cancelled</span><span class="tabular-nums muted">0 / 12</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-[#E6EFEA]" role="meter" aria-label="Cancelled" aria-valuemin="0" aria-valuemax="12" aria-valuenow="0">
                <div class="h-full w-[0.00%] rounded-full bg-[#9C3F2C]"></div>
              </div>
            </li>
            <!-- BACKEND_LOOP_END -->
          </ul>
          <!-- BACKEND_EMPTY_STATE -->
          <p class="portal-empty panel p-4 small muted" hidden>No appointment data is available.</p>
        </section>
      </div>
      <section aria-labelledby="recent-appointments">
        <header class="mb-3 flex flex-wrap items-baseline justify-between gap-3">
          <h2 id="recent-appointments" class="display text-3xl text-[#123C35] sm:text-4xl">Recent Appointments</h2>
          <a class="text-link small" href="appointments.html">View all appointments</a>
        </header>
        <div class="panel relative overflow-x-auto">
          <table class="portal-table w-full min-w-[46rem] text-left text-sm">
            <caption class="sr-only">Recent appointments</caption>
            <thead class="bg-[#F5F4EF] text-[#5C635E]">
              <tr><th scope="col">Reference</th><th scope="col">Patient</th><th scope="col">Doctor</th><th scope="col">Date and time</th><th scope="col">Status</th></tr>
            </thead>
            <tbody>
              <!-- BACKEND_LOOP_START: recent_appointments -->
              <tr>
                <th scope="row" class="whitespace-nowrap tabular-nums text-[#123C35]">#MRD-NG-2026-0845</th>
                <td class="font-semibold">Ngozi Eze</td>
                <td>Dr. Adebayo Ogunleye<span class="block muted">Cardiology</span></td>
                <td class="min-w-37"><time class="tabular-nums" datetime="2026-12-09T10:00+01:00">Wed, 9 Dec 2026 · 10:00 am WAT</time></td>
                <td><span class="inline-flex w-fit whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold border-amber-200 bg-amber-50 text-amber-800">Pending</span></td>
              </tr>
              <tr>
                <th scope="row" class="whitespace-nowrap tabular-nums text-[#123C35]">#MRD-NG-2026-0844</th>
                <td class="font-semibold">Zainab Abdullahi</td>
                <td>Dr. Adebayo Ogunleye<span class="block muted">Cardiology</span></td>
                <td class="min-w-37"><time class="tabular-nums" datetime="2026-12-08T14:00+01:00">Tue, 8 Dec 2026 · 2:00 pm WAT</time></td>
                <td><span class="inline-flex w-fit whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold border-amber-200 bg-amber-50 text-amber-800">Pending</span></td>
              </tr>
              <tr>
                <th scope="row" class="whitespace-nowrap tabular-nums text-[#123C35]">#MRD-NG-2026-0843</th>
                <td class="font-semibold">Tunde Bakare</td>
                <td>Dr. Funke Adeyemi<span class="block muted">Dermatology</span></td>
                <td class="min-w-37"><time class="tabular-nums" datetime="2026-12-14T10:00+01:00">Mon, 14 Dec 2026 · 10:00 am WAT</time></td>
                <td><span class="inline-flex w-fit whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold border-amber-200 bg-amber-50 text-amber-800">Pending</span></td>
              </tr>
              <tr>
                <th scope="row" class="whitespace-nowrap tabular-nums text-[#123C35]">#MRD-NG-2026-0842</th>
                <td class="font-semibold">Tunde Bakare</td>
                <td>Dr. Adebayo Ogunleye<span class="block muted">Cardiology</span></td>
                <td class="min-w-37"><time class="tabular-nums" datetime="2026-12-07T09:00+01:00">Mon, 7 Dec 2026 · 9:00 am WAT</time></td>
                <td><span class="inline-flex w-fit whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold border-emerald-200 bg-emerald-50 text-emerald-800">Confirmed</span></td>
              </tr>
              <tr>
                <th scope="row" class="whitespace-nowrap tabular-nums text-[#123C35]">#MRD-NG-2026-0841</th>
                <td class="font-semibold">Babatunde Adesina</td>
                <td>Dr. Adebayo Ogunleye<span class="block muted">Cardiology</span></td>
                <td class="min-w-37"><time class="tabular-nums" datetime="2026-12-04T14:00+01:00">Fri, 4 Dec 2026 · 2:00 pm WAT</time></td>
                <td><span class="inline-flex w-fit whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold border-emerald-200 bg-emerald-50 text-emerald-800">Confirmed</span></td>
              </tr>
              <!-- BACKEND_LOOP_END -->
            </tbody>
          </table>
        </div>
        <!-- BACKEND_EMPTY_STATE -->
        <p class="portal-empty panel p-4 small muted" hidden>No recent appointments are available.</p>
      </section>
    </main>
@endsection
