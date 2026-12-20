@extends("layouts.admin")

@section("title", "Patients")

@section("main")
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <h1 class="display portal-title">Patients</h1>
      </header>

      <section aria-label="Patient directory">
        <div class="panel overflow-x-auto">
          <table class="portal-table w-full min-w-[43rem] text-left text-sm">
            <caption class="sr-only">Patient profiles</caption>
            <thead class="bg-[#F5F4EF] text-[#5C635E]">
              <tr>
                <th scope="col">Patient</th>
                <th scope="col">Phone and email</th>
                <th scope="col">Registered</th>
                <th scope="col">Appointments</th>
                <th scope="col">Status</th>
                <th scope="col">Details</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($patients as $patient)
                <tr>
                  <th scope="row" class="text-[#123C35]">{{ $patient->user->name }}</th>
                  <td>
                    <span class="block tabular-nums">{{ $patient->phone }}</span>
                    <span class="block muted">{{ $patient->user->email }}</span>
                  </td>
                  <td class="whitespace-nowrap">
                    <time class="tabular-nums" datetime="{{ $patient->user->created_at?->toDateString() }}">{{ $patient->user->created_at?->format('j M Y') }}</time>
                  </td>
                  <td class="tabular-nums">{{ $patient->appointments_count }}</td>
                  <td>
                    <span @class([
                      'inline-flex whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold',
                      'border-emerald-200 bg-emerald-50 text-emerald-800' => $patient->status === 'active',
                      'border-rose-200 bg-rose-50 text-rose-800' => $patient->status === 'inactive',
                    ])>{{ ucfirst($patient->status) }}</span>
                  </td>
                  <td class="whitespace-nowrap">
                    <a class="nav-link" href="{{ route('admin.patients.show', $patient) }}" aria-label="View details for {{ $patient->user->name }}">View details</a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="muted">{{ $patients->total() ? 'No patient profiles on this page.' : 'No patient profiles found.' }}</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="mt-4">{{ $patients->links() }}</div>
      </section>
    </main>
@endsection
