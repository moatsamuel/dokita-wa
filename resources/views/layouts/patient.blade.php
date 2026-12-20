<!doctype html>
<html lang="en-NG">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="View your appointments and patient profile.">
  <title>My appointments | dokita wa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.5"></script>
  <link rel="stylesheet" href="/assets/css/app.css">
  <link rel="stylesheet" href="/assets/css/patient.css">
</head>
<body>

  <!-- Shared patient shell for backend templating. -->
  <aside id="patient-desktop-navigation" aria-labelledby="patient-desktop-title" class="portal-desktop-sidebar fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto border-r border-[#E5E2DC] bg-[#FDFCF9] no-print">
    <div class="flex min-h-screen flex-col p-5">
      <div class="mb-9 flex items-center justify-between gap-2">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></svg></span><span class="brand-name">dokita wa</span></a>
      </div>
      <h2 id="patient-desktop-title" class="mb-2 px-3 text-xs font-bold tracking-wide text-[#5C635E] uppercase">Patient portal</h2>
      <nav class="grid gap-1" aria-label="Patient portal navigation">
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="{{ route('dashboard') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg> Overview</a>

        <a class="flex min-h-11 items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold text-[#5C635E] hover:bg-[#E6EFEA] aria-[current=page]:border-[#C5D9CD] aria-[current=page]:bg-[#E6EFEA] aria-[current=page]:text-[#123C35]" href="{{ route('patient.appointment.index') }}" aria-current="{{ request()->routeIs('patient.appointment.index') ? 'page' : 'false' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg> Appointments</a>
        @if(auth()->user()->can_book_appointment())
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="documents.html"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9Zm0 0v6h6M8 13h8m-8 4h6"/></svg> Documents</a>
        <div class="my-2 border-t border-[#E5E2DC]"></div>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="{{ route('site.doctor.index') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 4.5 4.5"/></svg> Find a doctor</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="{{ url('/specialties') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h18M3 12h18M3 17h18"/></svg> Specialties</a>
      
      @endif


      </nav>
    </div>
  </aside>
  <aside id="patient-navigation" tabindex="-1" aria-hidden="true" aria-labelledby="patient-navigation-title" class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full overflow-y-auto border-r border-[#E5E2DC] bg-[#FDFCF9] transition-transform no-print">
    <div class="flex min-h-screen flex-col p-5">
      <div class="mb-9 flex items-center justify-between gap-2">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></svg></span><span class="brand-name">dokita wa</span></a>
        <button class="icon-button lg:hidden" type="button" data-drawer-hide="patient-navigation" aria-label="Close navigation"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
      </div>
      <h2 id="patient-navigation-title" class="mb-2 px-3 text-xs font-bold tracking-wide text-[#5C635E] uppercase">Patient portal</h2>
      <nav class="grid gap-1" aria-label="Patient portal navigation">
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="{{ route('dashboard') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg> Overview</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold text-[#5C635E] hover:bg-[#E6EFEA] aria-[current=page]:border-[#C5D9CD] aria-[current=page]:bg-[#E6EFEA] aria-[current=page]:text-[#123C35]" href="{{ route('patient.appointment.index') }}" aria-current="{{ request()->routeIs('patient.appointment.index') ? 'page' : 'false' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg> Appointments</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="documents.html"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9Zm0 0v6h6M8 13h8m-8 4h6"/></svg> Documents</a>
        <div class="my-2 border-t border-[#E5E2DC]"></div>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="{{ route('site.doctor.index') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 4.5 4.5"/></svg> Find a doctor</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="{{ url('/specialties') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h18M3 12h18M3 17h18"/></svg> Specialties</a>
      </nav>
      <a class="nav-link mt-auto w-fit px-3 pt-6" href="{{ url('/') }}">Back to public site</a>
    </div>
  </aside>
  <div class="patient-shell min-h-screen lg:pl-64">
    <header class="relative z-30 border-b border-[#E5E2DC] bg-white no-print">
      <div class="mx-auto flex min-h-[4.5rem] max-w-[82rem] items-center justify-between gap-2 px-4 sm:gap-4 sm:px-7 lg:px-10">
        <button type="button" class="icon-button portal-mobile-trigger shrink-0" data-drawer-target="patient-navigation" data-drawer-toggle="patient-navigation" data-drawer-placement="left" aria-controls="patient-navigation" aria-label="Open patient navigation"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
        <span class="portal-desktop-context text-sm font-semibold text-[#5C635E]">Patient portal</span>
        <div class="ml-auto flex min-w-0 items-center justify-end gap-2 sm:gap-4">
          @if(auth()->user()->can_book_appointment())
          <a class="button whitespace-nowrap max-sm:px-2.5" href="{{ route('site.doctor.index') }}">Book Appointment</a>
          @endif
          <button id="patient-account-button" class="flex min-h-11 items-center gap-2 rounded-lg text-left text-[#123C35]" type="button" data-dropdown-toggle="patient-account-menu" data-dropdown-placement="bottom-end" aria-controls="patient-account-menu">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#E6EFEA] text-xs font-bold text-[#123C35]" aria-hidden="true">TB</span>
            <span class="text-xs font-bold whitespace-nowrap sm:text-sm">{{auth()->user()->name }}</span><span class="portal-desktop-context"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></span>
          </button>
          <div id="patient-account-menu" class="portal-account-menu panel hidden z-40 min-w-40 p-1 shadow-sm" aria-labelledby="patient-account-button">
            <a href="{{ route('patient.profile.show') }}" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm hover:bg-[#E6EFEA]" ><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2"/></svg> Profile</a>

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



  <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
  <script src="../assets/js/app.js"></script>



</body>
</html>
