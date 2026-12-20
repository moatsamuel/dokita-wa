@extends('layouts.admin')

@section('title', 'Doctor details')

@section('main')
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <a class="nav-link" href="{{ route('admin.doctors.index') }}">Back to doctors</a>
        <h1 class="display portal-title mt-3 wrap-anywhere">{{ $doctor->name }}</h1>
      </header>

      @if (session('success'))
        <p class="mb-6 rounded-lg bg-emerald-50 p-4 text-emerald-800" role="status">{{ session('success') }}</p>
      @endif

      <section class="panel mb-6 p-5 sm:p-6" aria-labelledby="doctor-profile-heading">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <h2 id="doctor-profile-heading" class="display text-3xl text-[#123C35]">Doctor profile</h2>
          @if ($profile?->status === 'inactive')
            <form action="{{ route('admin.doctors.approve', $doctor) }}" method="POST">
              @csrf
              @method('PATCH')
              <button class="button" type="submit">Approve doctor</button>
            </form>
          @endif
        </div>

        <dl class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
          <div class="min-w-0">
            <dt class="small muted">Email</dt>
            <dd class="mt-1 wrap-anywhere">{{ $doctor->email }}</dd>
          </div>
          <div>
            <dt class="small muted">Registered</dt>
            <dd class="mt-1">{{ $doctor->created_at?->format('j M Y') }}</dd>
          </div>
          <div>
            <dt class="small muted">Profile status</dt>
            <dd class="mt-1">
              @if ($profile)
                {{ $profile->status === 'active' ? 'Active' : 'Awaiting approval' }}
              @else
                Profile not submitted
              @endif
            </dd>
          </div>

          @if ($profile)
            @foreach ([
                'Phone number' => $profile->phone,
                'Specialty' => $profile->specialty->name,
                'MDCN licence number' => $profile->mdcn_license_number,
                'Years of experience' => $profile->years_experience,
                'Consultation fee' => '₦'.number_format($profile->consultation_fee_ngn),
            ] as $label => $value)
              <div class="min-w-0">
                <dt class="small muted">{{ $label }}</dt>
                <dd class="mt-1 wrap-anywhere">{{ $value }}</dd>
              </div>
            @endforeach
            <div class="min-w-0 sm:col-span-full">
              <dt class="small muted">Professional bio</dt>
              <dd class="mt-1 whitespace-pre-line wrap-anywhere">{{ $profile->bio }}</dd>
            </div>
          @endif
        </dl>
      </section>

      @if ($appointments !== null)
        <section aria-labelledby="booking-history-heading">
          <h2 id="booking-history-heading" class="display mb-3 text-3xl text-[#123C35]">Booking history</h2>
          @if ($appointments->total() === 0)
            <p class="panel p-5 muted">No bookings found for this doctor.</p>
          @else
            <div class="panel overflow-x-auto">
              <table class="portal-table w-full min-w-[43rem] text-left text-sm">
                <caption class="sr-only">Doctor bookings</caption>
                <thead class="bg-[#F5F4EF] text-[#5C635E]">
                  <tr>
                    <th scope="col">Reference</th>
                    <th scope="col">Booked on</th>
                    <th scope="col">Patient</th>
                    <th scope="col">Visit reason</th>
                    <th scope="col">Consultation fee</th>
                    <th scope="col">Status</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($appointments as $appointment)
                    <tr>
                      <th scope="row" class="tabular-nums">{{ $appointment->appointment_id }}</th>
                      <td class="whitespace-nowrap tabular-nums">
                        <time datetime="{{ $appointment->created_at?->toIso8601String() }}">{{ $appointment->created_at?->format('j M Y') }}</time>
                      </td>
                      <td>
                        <a class="nav-link" href="{{ route('admin.patients.show', $appointment->patientprofile) }}">{{ $appointment->patientprofile->user->name }}</a>
                      </td>
                      <td class="whitespace-pre-line wrap-anywhere">{{ $appointment->visit_reason }}</td>
                      <td class="whitespace-nowrap tabular-nums">&#8358;{{ number_format($appointment->consultation_fee) }}</td>
                      <td>{{ ucfirst(str_replace('_', ' ', $appointment->status)) }}</td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="6" class="muted">No bookings on this page.</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          @endif
          <div class="mt-4">{{ $appointments->links() }}</div>
        </section>
      @endif
    </main>
@endsection
