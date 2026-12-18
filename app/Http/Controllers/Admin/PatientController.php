<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(): View
    {
        $patients = [
            [
                'name' => 'Tunde Bakare',
                'initials' => 'TB',
                'phone' => '+234 803 412 8890',
                'email' => 'tunde.bakare@example.com',
                'registered_on' => '2026-06-16',
                'appointments' => 5,
                'status' => 'Active',
            ],
            [
                'name' => 'Zainab Abdullahi',
                'initials' => 'ZA',
                'phone' => '+234 809 772 3104',
                'email' => 'zainab.a@example.com',
                'registered_on' => '2026-07-03',
                'appointments' => 4,
                'status' => 'Active',
            ],
            [
                'name' => 'Ngozi Eze',
                'initials' => 'NE',
                'phone' => '+234 814 309 6612',
                'email' => 'ngozi.eze@example.com',
                'registered_on' => '2026-08-18',
                'appointments' => 3,
                'status' => 'Active',
            ],
            [
                'name' => 'Babatunde Adesina',
                'initials' => 'BA',
                'phone' => '+234 706 118 4520',
                'email' => 'b.adesina@example.com',
                'registered_on' => '2026-09-22',
                'appointments' => 4,
                'status' => 'Active',
            ],
            [
                'name' => 'Kehinde Afolayan',
                'initials' => 'KA',
                'phone' => '+234 909 317 4068',
                'email' => 'k.afolayan@example.com',
                'registered_on' => '2026-10-07',
                'appointments' => 2,
                'status' => 'Suspended',
            ],
        ];

        return view('admin.patients', ['patients' => $patients]);
    }
}
