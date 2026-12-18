@extends('layouts.site')

@section('title', 'Create an account | dokita wa')

@section('content')
  <main id="main" class="auth-page">
    <div class="panel auth-card">
      <header class="auth-intro">
        <span class="auth-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg></span>
        <h1 id="registration-title" class="display page-title auth-title">Create an account</h1>
        <p class="muted">Choose your role now. You can complete your profile after signing in.</p>
      </header>

      <form class="auth-form" action="{{ route('register') }}" method="POST" aria-labelledby="registration-title">
        @csrf
        <fieldset class="registration-role">
          <legend>Account type</legend>
          <div class="role-options">
            <label class="role-option" for="role-patient">
              <input id="role-patient" name="role" type="radio" value="patient" @checked(old('role') === 'patient') required>
              Patient
            </label>
            <label class="role-option" for="role-doctor">
              <input id="role-doctor" name="role" type="radio" value="doctor" @checked(old('role') === 'doctor') required>
              Doctor
            </label>
          </div>
          @error('role')
            <p class="small" role="alert">{{ $message }}</p>
          @enderror
        </fieldset>
        <div class="field">
          <label for="name">Full name</label>
          <input class="control" id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus>
          @error('name')
            <p class="small" role="alert">{{ $message }}</p>
          @enderror
        </div>
        <div class="field">
          <label for="email">Email address</label>
          <input class="control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
          @error('email')
            <p class="small" role="alert">{{ $message }}</p>
          @enderror
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input class="control" id="password" name="password" type="password" autocomplete="new-password" minlength="8" aria-describedby="password-help" required>
          @error('password')
            <p class="small" role="alert">{{ $message }}</p>
          @enderror
        </div>
        <p id="password-help" class="muted small">Use at least 8 characters.</p>
        <div class="field">
          <label for="password_confirmation">Confirm password</label>
          <input class="control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
          @error('password_confirmation')
            <p class="small" role="alert">{{ $message }}</p>
          @enderror
        </div>
        <button type="submit" class="button">Create account</button>
      </form>
      <div class="auth-links small">
        <p>Already have an account? <a class="text-link" href="{{ route('login') }}">Log in</a></p>
      </div>
    </div>
  </main>
@endsection
