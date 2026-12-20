@extends('layouts.patient')

@section('main')
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <h1 class="display portal-title">My appointments</h1>
      </header>

      @if (!$appointments)
        <div class="panel p-5">
          <p class="muted">Set up your patient profile to book an appointment.</p>
          <a class="text-link mt-2 inline-block" href="{{ route('patient.profile.show') }}">Set up profile</a>
        </div>
      @elseif ($appointments->total() === 0)
        <p class="panel p-5 muted">You haven’t booked any appointments yet.</p>
      @else
        <div class="panel overflow-x-auto">
          <table class="portal-table w-full min-w-[48rem] text-left text-sm">
            <caption class="sr-only">Your booked appointments</caption>
            <thead class="bg-[#F5F4EF] text-[#5C635E]">
              <tr>
                <th scope="col">Reference</th>
                <th scope="col">Doctor</th>
                <th scope="col">Date and time</th>
                <th scope="col">Visit reason</th>
                <th scope="col">Consultation fee</th>
                <th scope="col">Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($appointments as $appointment)
                @php
                  $date = $appointment->final_appointment_date
                      ?? $appointment->doctor_proposed_appointment_date
                      ?? $appointment->patient_proposed_appointment_date;
                @endphp
                <tr>
                  <th scope="row" class="whitespace-nowrap tabular-nums">{{ $appointment->appointment_id }}</th>
                  <td>
                    <span class="block">Dr. {{ $appointment->doctorprofile->user->name }}</span>
                    <span class="block muted">{{ $appointment->doctorprofile->specialty->name }}</span>
                  </td>
                  <td class="whitespace-nowrap tabular-nums">
                    @if ($date && !str_starts_with($date, '0000-00-00'))
                      @php($time = \Illuminate\Support\Carbon::parse($date, \App\Models\Appointment::BOOKING_TIMEZONE))
                      <time datetime="{{ $time->toIso8601String() }}">{{ $time->format('j M Y, g:i a T') }}</time>
                      @if (!$appointment->final_appointment_date)
                        <span class="block muted">Proposed time</span>
                      @endif
                    @else
                      <span class="muted">Time unavailable</span>
                    @endif
                  </td>
                  <td class="whitespace-pre-line wrap-anywhere">{{ $appointment->visit_reason }}</td>
                  <td class="whitespace-nowrap tabular-nums">&#8358;{{ number_format($appointment->consultation_fee) }}</td>
                  <td>{{ ucfirst(str_replace('_', ' ', $appointment->status)) }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="muted">No appointments on this page.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if ($appointments->hasPages())
          <nav class="mt-4 flex flex-wrap items-center gap-4" aria-label="Appointment pages">
            @if ($appointments->previousPageUrl())
              <a class="nav-link" href="{{ $appointments->previousPageUrl() }}" rel="prev">Previous</a>
            @endif
            <span class="small muted">Page {{ $appointments->currentPage() }} of {{ $appointments->lastPage() }}</span>
            @if ($appointments->hasMorePages())
              <a class="nav-link" href="{{ $appointments->nextPageUrl() }}" rel="next">Next</a>
            @endif
          </nav>
        @endif
      @endif
    </main>
@endsection
