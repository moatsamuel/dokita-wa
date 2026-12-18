<!doctype html>
<html lang="en-NG">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Review clinic activity and browse the doctor and patient directories.">
  <title>@yield("title", "Clinic overview") | dokita wa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.5"></script>
  <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/patient.css') }}">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <aside id="admin-desktop-navigation" aria-labelledby="admin-desktop-navigation-title" class="portal-desktop-sidebar fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto border-r border-[#E5E2DC] bg-[#FDFCF9]">
    <div class="flex min-h-screen flex-col p-5">
      <div class="mb-9 flex items-center justify-between gap-2">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></svg></span><span class="brand-name">dokita wa</span></a>
      </div>
      <h2 id="admin-desktop-navigation-title" class="mb-2 px-3 text-xs font-bold tracking-wide text-[#5C635E] uppercase">Administrator portal</h2>
      <nav class="grid gap-1" aria-label="Administrator portal navigation">
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35] aria-[current=page]:border-[#C5D9CD] aria-[current=page]:bg-[#E6EFEA] aria-[current=page]:font-bold aria-[current=page]:text-[#123C35]" href="{{ route('dashboard') }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg> Overview</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35] aria-[current=page]:border-[#C5D9CD] aria-[current=page]:bg-[#E6EFEA] aria-[current=page]:font-bold aria-[current=page]:text-[#123C35]" href="{{ route('admin.doctors.index') }}" aria-current="{{ request()->routeIs('admin.doctors.index') ? 'page' : 'false' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2"/></svg> Doctors</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="{{ url('/specialties.html') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9Zm0 0v6h6M8 13h8m-8 4h6"/></svg> Specialties</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35] aria-[current=page]:border-[#C5D9CD] aria-[current=page]:bg-[#E6EFEA] aria-[current=page]:font-bold aria-[current=page]:text-[#123C35]" href="{{ route('admin.patients.index') }}" aria-current="{{ request()->routeIs('admin.patients.index') ? 'page' : 'false' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2m1-15a3 3 0 0 1 0 6m3 9v-2a4 4 0 0 0-2-3.5"/></svg> Patients</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="{{ url('/appointments.html') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg> Appointments</a>
      </nav>
      <a class="nav-link mt-auto w-fit px-3 pt-6" href="{{ url('/') }}">Back to public site</a>
    </div>
  </aside>
  <aside id="admin-navigation" tabindex="-1" aria-hidden="true" aria-labelledby="admin-navigation-title" class="portal-drawer fixed inset-y-0 left-0 z-50 w-64! -translate-x-full transition-transform lg:hidden overflow-y-auto border-r border-[#E5E2DC] bg-[#FDFCF9]">
    <div class="flex min-h-screen flex-col p-5">
      <div class="mb-9 flex items-center justify-between gap-2">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></svg></span><span class="brand-name">dokita wa</span></a>
        <button class="icon-button" type="button" data-drawer-hide="admin-navigation" aria-label="Close navigation"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
      </div>
      <h2 id="admin-navigation-title" class="mb-2 px-3 text-xs font-bold tracking-wide text-[#5C635E] uppercase">Administrator portal</h2>
      <nav class="grid gap-1" aria-label="Administrator portal navigation">
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35] aria-[current=page]:border-[#C5D9CD] aria-[current=page]:bg-[#E6EFEA] aria-[current=page]:font-bold aria-[current=page]:text-[#123C35]" href="{{ route('dashboard') }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg> Overview</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35] aria-[current=page]:border-[#C5D9CD] aria-[current=page]:bg-[#E6EFEA] aria-[current=page]:font-bold aria-[current=page]:text-[#123C35]" href="{{ route('admin.doctors.index') }}" aria-current="{{ request()->routeIs('admin.doctors.index') ? 'page' : 'false' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2"/></svg> Doctors</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="{{ url('/specialties.html') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9Zm0 0v6h6M8 13h8m-8 4h6"/></svg> Specialties</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35] aria-[current=page]:border-[#C5D9CD] aria-[current=page]:bg-[#E6EFEA] aria-[current=page]:font-bold aria-[current=page]:text-[#123C35]" href="{{ route('admin.patients.index') }}" aria-current="{{ request()->routeIs('admin.patients.index') ? 'page' : 'false' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2m1-15a3 3 0 0 1 0 6m3 9v-2a4 4 0 0 0-2-3.5"/></svg> Patients</a>
        <a class="flex min-h-11 items-center gap-3 rounded-lg border px-3 py-2 text-sm border-transparent font-semibold text-[#5C635E] hover:bg-[#E6EFEA] hover:text-[#123C35]" href="{{ url('/appointments.html') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg> Appointments</a>
      </nav>
      <a class="nav-link mt-auto w-fit px-3 pt-6" href="{{ url('/') }}">Back to public site</a>
    </div>
  </aside>
  <div class="min-h-screen lg:pl-64">
    <header class="relative z-30 border-b border-[#E5E2DC] bg-white">
      <div class="mx-auto flex min-h-[4.5rem] max-w-[82rem] items-center justify-between gap-2 px-4 sm:gap-4 sm:px-7 lg:px-10">
        <button type="button" class="icon-button portal-mobile-trigger shrink-0" data-drawer-target="admin-navigation" data-drawer-toggle="admin-navigation" data-drawer-placement="left" aria-controls="admin-navigation" aria-label="Open administrator navigation"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
        <span class="portal-desktop-context text-sm font-semibold text-[#5C635E]">Administrator portal</span>
        <div class="ml-auto">
          <button id="admin-account-button" class="flex min-h-11 items-center gap-2 rounded-lg text-left text-[#123C35]" type="button" data-dropdown-toggle="admin-account-menu" data-dropdown-placement="bottom-end" aria-controls="admin-account-menu">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#E6EFEA] text-xs font-bold text-[#123C35]" aria-hidden="true">{{ mb_substr(\Illuminate\Support\Str::initials(auth()->user()->name, true), 0, 2) }}</span>
            <span class="text-xs font-bold sm:text-sm">{{ auth()->user()->name }}</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div id="admin-account-menu" class="portal-account-menu panel hidden z-40 min-w-40 p-1 shadow-sm" aria-labelledby="admin-account-button">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="w-full flex items-center gap-2 rounded-lg px-3 py-2 text-sm hover:bg-[#E6EFEA]"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H5v16h6m-1-8h11m-4-4 4 4-4 4"/></svg> Logout</button>
            </form>
          </div>
        </div>
      </div>
    </header>
    @yield("main")
  </div>
  <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
  @yield("script")
</body>
</html>
