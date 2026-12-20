@extends("layouts.admin")

@section("title", "Doctors")

@section("main")
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <h1 class="display portal-title">Doctors</h1>
      </header>

      <section aria-label="Doctor directory">
        <div class="panel overflow-x-auto">
          <table class="portal-table w-full min-w-[45rem] text-left text-sm">
            <caption class="sr-only">Doctor accounts</caption>
            <thead class="bg-[#F5F4EF] text-[#5C635E]">
              <tr>
                <th scope="col">Doctor</th>
                <th scope="col">Specialty</th>
                <th scope="col">MDCN licence</th>
                <th scope="col">Consultation fee</th>
                <th scope="col">Status</th>
                <th scope="col">Details</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($doctors as $doctor)
                @php($profile = $doctor->doctorprofile)
                <tr>
                  <th scope="row">
                    <strong class="block text-[#123C35]">{{ $doctor->name }}</strong>
                    <span class="block font-normal muted">{{ $doctor->email }}</span>
                  </th>
                  <td>{{ $profile?->specialty->name ?? '—' }}</td>
                  <td class="whitespace-nowrap tabular-nums">{{ $profile?->mdcn_license_number ?? '—' }}</td>
                  <td class="whitespace-nowrap tabular-nums">
                    @if ($profile)
                      &#8358;{{ number_format($profile->consultation_fee_ngn) }}
                    @else
                      —
                    @endif
                  </td>
                  <td>
                    @if ($profile)
                      <span @class([
                        'inline-flex whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold',
                        'border-emerald-200 bg-emerald-50 text-emerald-800' => $profile->status === 'active',
                        'border-amber-200 bg-amber-50 text-amber-800' => $profile->status === 'inactive',
                      ])>{{ $profile->status === 'active' ? 'Active' : 'Awaiting approval' }}</span>
                    @else
                      <span class="muted">Profile not submitted</span>
                    @endif
                  </td>
                  <td class="whitespace-nowrap">
                    <a class="nav-link" href="{{ route('admin.doctors.show', $doctor) }}" aria-label="View details for {{ $doctor->name }}">View details</a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="muted">{{ $doctors->total() ? 'No doctors on this page.' : 'No doctor accounts found.' }}</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        {{ $doctors->links('admin.doctor-pagination') }}
      </section>
    </main>
@endsection
