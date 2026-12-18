
@extends("layouts.site")


@section("content")
  <main id="main" class="wrap flex-1 py-9 sm:py-13 lg:py-17">
    <div class="grid items-start gap-7 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)] lg:gap-14">
      <section aria-labelledby="contact-title">
        <h1 id="contact-title" class="display page-title">Contact dokita wa</h1>
        <p class="mt-4 max-w-lg muted">Get help with appointments, payments, account access, or doctor accreditation.</p>
        <div class="mt-6 flex max-w-md items-start gap-3 rounded-xl border border-[#CDDCD3] bg-[#E6EFEA] p-4 sm:mt-8 sm:p-5">
          <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-white text-[#123C35]">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4m-8-4v4M3 10h18m-12 6 2 2 4-4"/></svg>
          </span>
          <div>
            <h2 class="display text-2xl text-[#123C35]">Asking about a booking?</h2>
            <p class="mt-1 small muted">Include your booking reference so the support team can identify the appointment.</p>
          </div>
        </div>
      </section>

      <section class="panel p-5 sm:p-7" aria-labelledby="message-title">
        <h2 id="message-title" class="display text-3xl text-[#123C35] sm:text-4xl">Send a message</h2>
        <!-- The backend inserts an escaped message and removes hidden when there is a submission error. -->
        <div id="contact-warning" class="auth-warning small hidden" role="alert">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.3 4.9 2.7 18.1A1.9 1.9 0 0 0 4.4 21h15.2a1.9 1.9 0 0 0 1.7-2.9L13.7 4.9a2 2 0 0 0-3.4 0Z"/><path d="M12 10v4m0 3h.01"/></svg>
          <p><!-- BACKEND_CONTACT_ERROR --></p>
          <button class="icon-button" type="button" data-dismiss-target="#contact-warning" aria-label="Dismiss warning">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
          </button>
        </div>
        <!-- The backend removes hidden after accepting the message. -->
        <div id="contact-success" class="auth-warning small hidden border-emerald-200! bg-emerald-50! text-emerald-800!" role="status">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
          <p>Your message has been sent.</p>
          <button class="icon-button hover:bg-emerald-100!" type="button" data-dismiss-target="#contact-success" aria-label="Dismiss confirmation">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
          </button>
        </div>
        <form class="mt-5 grid gap-4" action="#" method="POST" aria-labelledby="message-title">
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="field">
              <label for="contact-name">Full name</label>
              <input id="contact-name" name="full_name" type="text" class="control" autocomplete="name" maxlength="120" required>
            </div>
            <div class="field">
              <label for="contact-email">Email address</label>
              <input id="contact-email" name="email" type="email" class="control" autocomplete="email" maxlength="254" required>
            </div>
            <div class="field">
              <label for="contact-topic">Topic</label>
              <select id="contact-topic" name="topic" class="control" required>
                <option value="" selected disabled>Select a topic</option>
                <option value="appointment">Appointments</option>
                <option value="payment">Payments</option>
                <option value="account">Account access</option>
                <option value="accreditation">Doctor accreditation</option>
                <option value="other">Something else</option>
              </select>
            </div>
            <div class="field">
              <label for="contact-reference">Booking reference <span class="font-normal muted">(optional)</span></label>
              <input id="contact-reference" name="booking_reference" type="text" class="control tabular-nums" placeholder="MRD-NG-2026-0842" maxlength="40">
            </div>
          </div>
          <div class="field">
            <label for="contact-message">Message</label>
            <textarea id="contact-message" name="message" class="control" rows="5" maxlength="2000" required></textarea>
          </div>
          <div class="flex flex-wrap items-center gap-3">
            <!-- Enable submission when the support endpoint is connected. -->
            <button class="button disabled:cursor-not-allowed disabled:border-[#E5E2DC]! disabled:bg-[#E6EFEA]! disabled:text-[#5C635E]!" type="submit" aria-describedby="contact-availability" disabled>Send message</button>
            <p id="contact-availability" class="small muted">Message sending is unavailable in this preview.</p>
          </div>
        </form>
      </section>
    </div>
  </main>
@endsection
