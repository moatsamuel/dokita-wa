@extends("layouts.admin")

@section("title", "Patients")

@section("main")
    <main id="main" class="portal-main">
      <header class="mb-7 sm:mb-9">
        <h1 class="display portal-title">Patients</h1>
        <p class="mt-3 max-w-2xl muted">Sample patient accounts and appointment counts.</p>
      </header>

      <section aria-label="Patient directory">
        <div class="panel overflow-x-auto">
          <table class="portal-table w-full min-w-[43rem] text-left text-sm">
            <caption class="sr-only">Sample patient records</caption>
            <thead class="bg-[#F5F4EF] text-[#5C635E]">
              <tr>
                <th scope="col">Patient</th>
                <th scope="col">Phone and email</th>
                <th scope="col">Registered</th>
                <th scope="col">Appointments</th>
                <th scope="col">Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($patients as $patient)
                <tr>
                  <th scope="row">
                    <div class="flex items-center gap-2.5">
                      <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#E6EFEA] text-xs font-bold text-[#123C35]" aria-hidden="true">{{ $patient['initials'] }}</span>
                      <strong class="text-[#123C35]">{{ $patient['name'] }}</strong>
                    </div>
                  </th>
                  <td>
                    <span class="block tabular-nums">{{ $patient['phone'] }}</span>
                    <span class="block muted">{{ $patient['email'] }}</span>
                  </td>
                  <td class="whitespace-nowrap">
                    <time class="tabular-nums" datetime="{{ $patient['registered_on'] }}">{{ \Illuminate\Support\Carbon::parse($patient['registered_on'])->format('j M Y') }}</time>
                  </td>
                  <td class="tabular-nums">{{ $patient['appointments'] }}</td>
                  <td>
                    <span @class([
                      'inline-flex whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold',
                      'border-emerald-200 bg-emerald-50 text-emerald-800' => $patient['status'] === 'Active',
                      'border-rose-200 bg-rose-50 text-rose-800' => $patient['status'] === 'Suspended',
                    ])>{{ $patient['status'] }}</span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>
    </main>
@endsection
