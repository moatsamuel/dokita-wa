@extends("layouts.admin")

@section("title", "Doctors")

@section("main")
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <h1 class="display portal-title">Doctors</h1>
        <p class="mt-3 max-w-2xl muted">Sample doctor profiles, accreditation statuses, and consultation fees.</p>
      </header>

      <section aria-label="Doctor directory">
        <div class="panel overflow-x-auto">
          <table class="portal-table w-full min-w-[45rem] text-left text-sm">
            <caption class="sr-only">Sample doctor records</caption>
            <thead class="bg-[#F5F4EF] text-[#5C635E]">
              <tr>
                <th scope="col">Doctor</th>
                <th scope="col">Specialty</th>
                <th scope="col">MDCN licence</th>
                <th scope="col">Consultation fee</th>
                <th scope="col">Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($doctors as $doctor)
                <tr>
                  <th scope="row">
                    <div class="flex items-center gap-2.5">
                      <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#E6EFEA] text-xs font-bold text-[#123C35]" aria-hidden="true">{{ $doctor['initials'] }}</span>
                      <div>
                        <strong class="block text-[#123C35]">{{ $doctor['name'] }}</strong>
                        <span class="block font-normal muted">{{ $doctor['email'] }}</span>
                      </div>
                    </div>
                  </th>
                  <td>{{ $doctor['specialty'] }}</td>
                  <td class="whitespace-nowrap tabular-nums">{{ $doctor['mdcn_license_number'] }}</td>
                  <td class="whitespace-nowrap tabular-nums">₦{{ number_format($doctor['consultation_fee_ngn']) }}</td>
                  <td>
                    <span @class([
                      'inline-flex whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold',
                      'border-emerald-200 bg-emerald-50 text-emerald-800' => $doctor['status'] === 'Active',
                      'border-amber-200 bg-amber-50 text-amber-800' => $doctor['status'] === 'Awaiting accreditation',
                      'border-rose-200 bg-rose-50 text-rose-800' => $doctor['status'] === 'Blocked',
                    ])>{{ $doctor['status'] }}</span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>
    </main>
@endsection
