<!doctype html>
<html lang="en-NG">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Review pending requests and the cardiology schedule for {{auth()->user()->name}}.">
  <title>Doctor overview | dokita wa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.5"></script>
  <link rel="stylesheet" href="/assets/css/app.css">
  <link rel="stylesheet" href="/assets/css/patient.css">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <!-- Shared portal sidebar and top bar for backend templating. -->
  <aside id="doctor-desktop-navigation" aria-labelledby="doctor-desktop-navigation-title" class="portal-desktop-sidebar fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto border-r border-[#E5E2DC] bg-[#FDFCF9]">
    <div class="flex min-h-screen flex-col p-5">
      <div class="mb-9 flex items-center justify-between gap-2">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></svg></span><span class="brand-name">dokita wa</span></a>
      </div>
      <h2 id="doctor-desktop-navigation-title" class="mb-2 px-3 text-xs font-bold tracking-wide text-[#5C635E] uppercase">Doctor portal</h2>
      <nav class="grid gap-1" aria-label="Doctor portal navigation">
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-[#C5D9CD] bg-[#E6EFEA] font-bold text-[#123C35]" href="{{ route('dashboard') }}" aria-current="page"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg> Overview</a>
        @if(auth()->user()->can_doctor())
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="appointments.html"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg> Appointments</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="patient-record.html"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2m1-15a3 3 0 0 1 0 6m3 9v-2a4 4 0 0 0-2-3.5"/></svg> Patient records</a>

        @endif
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="{{ route('doctor.profile.show') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2"/></svg> My profile</a>
      </nav>
    </div>
  </aside>
  <aside id="doctor-navigation" tabindex="-1" aria-hidden="true" aria-labelledby="doctor-navigation-title" class="portal-drawer fixed inset-y-0 left-0 z-50 w-64! -translate-x-full transition-transform lg:hidden overflow-y-auto border-r border-[#E5E2DC] bg-[#FDFCF9]">
    <div class="flex min-h-screen flex-col p-5">
      <div class="mb-9 flex items-center justify-between gap-2">
        <a class="brand" href="/dashboard"><span class="brand-mark"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></svg></span><span class="brand-name">dokita wa</span></a>
        <button class="icon-button" type="button" data-drawer-hide="doctor-navigation" aria-label="Close navigation"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
      </div>
      <h2 id="doctor-navigation-title" class="mb-2 px-3 text-xs font-bold tracking-wide text-[#5C635E] uppercase">Doctor portal</h2>
      <nav class="grid gap-1" aria-label="Doctor portal navigation">
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-[#C5D9CD] bg-[#E6EFEA] font-bold text-[#123C35]" href="{{ route('dashboard') }}" aria-current="page"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg> Overview</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="appointments.html"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg> Appointments</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="patient-record.html"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2m1-15a3 3 0 0 1 0 6m3 9v-2a4 4 0 0 0-2-3.5"/></svg> Patient records</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="{{ route('doctor.profile.show') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2"/></svg> My profile</a>
      </nav>
     
    </div>
  </aside>
  <div class="min-h-screen lg:pl-64">
    <header class="relative z-30 border-b border-[#E5E2DC] bg-white">
      <div class="mx-auto flex min-h-[4.5rem] max-w-[82rem] items-center justify-between gap-2 px-4 sm:gap-4 sm:px-7 lg:px-10">
        <button type="button" class="icon-button portal-mobile-trigger shrink-0" data-drawer-target="doctor-navigation" data-drawer-toggle="doctor-navigation" data-drawer-placement="left" aria-controls="doctor-navigation" aria-label="Open doctor navigation"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
        <span class="portal-desktop-context text-sm font-semibold text-[#5C635E]">Doctor portal</span>
        <div class="ml-auto flex min-w-0 items-center justify-end gap-2 sm:gap-4">
          @if(auth()->user()->can_doctor())
          <span class="inline-flex w-fit rounded-full border px-2.5 py-0.5 text-xs font-bold whitespace-nowrap border-emerald-200 bg-emerald-50 text-emerald-800">Available</span>
          @else
          <span class="inline-flex w-fit rounded-full border px-2.5 py-0.5 text-xs font-bold whitespace-nowrap border-red-200 bg-red-50 text-red-800">Inactive</span>
          @endif

          <button id="doctor-account-button" class="flex min-h-11 items-center gap-2 rounded-lg text-left text-[#123C35]" type="button" data-dropdown-toggle="doctor-account-menu" data-dropdown-placement="bottom-end" aria-controls="doctor-account-menu">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#E6EFEA] text-xs font-bold text-[#123C35]" aria-hidden="true">AO</span>
            <span class="text-xs font-bold sm:text-sm">{{auth()->user()->name}}</span><span class="portal-desktop-context"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></span>
          </button>
          <div id="doctor-account-menu" class="portal-account-menu panel hidden z-40 min-w-40 p-1 shadow-sm" aria-labelledby="doctor-account-button">
           <a href="{{ route('doctor.profile.show') }}" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm hover:bg-[#E6EFEA]" ><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2"/></svg> Profile</a>

            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm hover:bg-[#E6EFEA]" ><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H5v16h6m-1-8h11m-4-4 4 4-4 4"/></svg> Logout</button>
            </form>
          </div>
        </div>
      </div>
    </header>
    @yield("main")
  </div>
  <div id="reject-appointment" tabindex="-1" aria-hidden="true" aria-labelledby="reject-appointment-title" class="hidden fixed inset-0 z-50 items-center justify-center overflow-y-auto p-4">
    <div class="panel relative max-h-[calc(100vh-2rem)] w-full max-w-lg overflow-y-auto p-5 shadow-sm sm:p-6">
      <header class="flex items-start justify-between gap-3">
        <h2 id="reject-appointment-title" class="display text-3xl text-[#123C35]">Reject appointment</h2>
        <button class="icon-button shrink-0" type="button" data-modal-hide="reject-appointment" aria-label="Close reject appointment"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
      </header>
      <p class="mt-2 small muted">Give a reason for declining this request. Saving the decision requires the backend.</p>
      <form class="auth-form" action="#" method="POST" aria-labelledby="reject-appointment-title">
        <input type="hidden" id="reject-appointment-id" name="appointment_reference">
        <input type="hidden" name="action" value="reject">
        <div class="field">
          <label for="rejection-reason">Reason for rejection</label>
          <textarea class="control" id="rejection-reason" name="rejection_reason" rows="3" maxlength="500" required></textarea>
        </div>
        <div class="flex flex-wrap justify-end gap-2">
          <button class="button button-outline" type="button" data-modal-hide="reject-appointment">Keep request</button>
          <button class="button border-[#9C3F2C]! bg-[#9C3F2C]! hover:bg-[#803424]!" type="submit">Reject appointment</button>
        </div>
      </form>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
  @yield("script")
</body>
</html>
