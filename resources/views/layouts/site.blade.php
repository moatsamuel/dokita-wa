<!doctype html>
<html lang="en-NG">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Compare doctors and preview consultation appointments in Lagos and Abuja.">
  <title>@yield('title', 'Find a doctor in Nigeria | dokita wa')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.5"></script>
  <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body class="site-shell">
  <header class="site-header">
    <div class="wrap header-inner">
      <a class="brand" href="/"><span class="brand-mark"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></svg></span><span class="brand-name">dokita wa</span></a>
      <nav class="desktop-nav" aria-label="Main navigation">
        <a class="nav-link" href="/" aria-current="page">Home</a>
        <a class="nav-link" href="/doctors">Find a doctor</a>
        <a class="nav-link" href="/specialties">Specialties</a>
        <a class="nav-link" href="/contact">Contact</a>
      </nav>
      <div class="desktop-actions">
        @guest
          <a class="nav-link" href="/login">Log in</a>
          <a class="button" href="/register">Register</a>
        @endguest
        @auth
          <a class="nav-link" href="/dashboard">{{auth()->user()->role}} dashboard </a>
        @endauth
        
      </div>
      <button type="button" class="menu-button" data-collapse-toggle="mobile-navigation" aria-controls="mobile-navigation" aria-expanded="false" aria-label="Toggle navigation"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
    </div>
    <nav id="mobile-navigation" class="wrap mobile-nav hidden" aria-label="Mobile navigation">
      <a class="nav-link" href="/">Home</a>
      <a class="nav-link" href="/doctors">Find a doctor</a>
      <a class="nav-link" href="/specialties">Specialties</a>
      <a class="nav-link" href="/contact">Contact</a>
      @guest
        <a class="nav-link" href="/login">Log in</a>
        <a class="nav-link" href="/register">Register</a>
      @endguest
      @auth
        <a class="nav-link" href="/dashboard">{{auth()->user()->role}} Dashboard</a>
      @endauth
      
    </nav>
  </header>

    @yield("content")

  <footer class="footer">
    <div class="wrap footer-inner">
      <a class="brand" href="/"><span class="brand-mark"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></svg></span><span class="brand-name">dokita wa</span></a>
      <nav class="footer-links" aria-label="Footer navigation">
        <a class="nav-link" href="/doctors">Find a doctor</a>
        <a class="nav-link" href="/specialties">Specialties</a>
        <a class="nav-link" href="/contact">Contact</a>
        <a class="nav-link" href="/register">Create an account</a>
      </nav>
      <p class="small muted">© 2026 dokita wa</p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>
</html>
