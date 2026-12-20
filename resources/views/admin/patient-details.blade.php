@extends('layouts.admin')

@section('title', 'Patient details')

@section('main')
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <a class="nav-link" href="{{ route('admin.patients.index') }}">Back to patients</a>
        <h1 class="display portal-title mt-3 wrap-anywhere">{{ $patient->user->name }}</h1>
      </header>

      <section class="panel mb-6 p-5 sm:p-6" aria-labelledby="patient-profile-heading">
        <h2 id="patient-profile-heading" class="display text-3xl text-[#123C35]">Patient profile</h2>
        <dl class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
          @foreach ([
              'Email' => $patient->user->email,
              'Phone number' => $patient->phone,
              'Date of birth' => $patient->date_of_birth,
              'Registered' => $patient->user->created_at?->format('j M Y'),
              'Profile status' => ucfirst($patient->status),
              'Blood group' => $patient->blood_group,
              'Genotype' => $patient->genotype,
              'Chronic conditions' => $patient->chronic_conditions,
              'Known allergies' => $patient->known_allergies,
              'Current medications' => $patient->current_medications,
              'Next-of-kin name' => $patient->next_of_kin_name,
              'Next-of-kin relationship' => $patient->next_of_kin_relationship,
              'Next-of-kin phone' => $patient->next_of_kin_phone,
          ] as $label => $value)
            <div class="min-w-0">
              <dt class="small muted">{{ $label }}</dt>
              <dd class="mt-1 whitespace-pre-line wrap-anywhere">{{ filled($value) ? $value : 'Not provided' }}</dd>
            </div>
          @endforeach
        </dl>
      </section>

      <section aria-labelledby="booking-history-heading">
        <h2 id="booking-history-heading" class="display mb-3 text-3xl text-[#123C35]">Booking history</h2>
        @if ($appointments->total() === 0)
          <p class="panel p-5 muted">No bookings found for this patient.</p>
        @else
          <div class="panel overflow-x-auto">
            <table class="portal-table w-full min-w-[43rem] text-left text-sm">
              <caption class="sr-only">Patient bookings</caption>
              <thead class="bg-[#F5F4EF] text-[#5C635E]">
                <tr>
                  <th scope="col">Reference</th>
                  <th scope="col">Booked on</th>
                  <th scope="col">Doctor</th>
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
                      <span class="block">{{ $appointment->doctorprofile->user->name }}</span>
                      <span class="block muted">{{ $appointment->doctorprofile->specialty->name }}</span>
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
    </main>
@endsection
