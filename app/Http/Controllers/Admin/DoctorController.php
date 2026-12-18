<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(): View
    {
        $doctors = [
            [
                'name' => 'Dr. Adebayo Ogunleye',
                'initials' => 'AO',
                'email' => 'adebayo-ogunleye@example.com',
                'specialty' => 'Cardiology',
                'mdcn_license_number' => 'MDCN/R/48219',
                'consultation_fee_ngn' => 25000,
                'status' => 'Active',
            ],
            [
                'name' => 'Dr. Chidinma Okafor',
                'initials' => 'CO',
                'email' => 'chidinma-okafor@example.com',
                'specialty' => 'Pediatrics',
                'mdcn_license_number' => 'MDCN/R/51034',
                'consultation_fee_ngn' => 15000,
                'status' => 'Active',
            ],
            [
                'name' => 'Dr. Ibrahim Danjuma',
                'initials' => 'ID',
                'email' => 'ibrahim-danjuma@example.com',
                'specialty' => 'Orthopedics',
                'mdcn_license_number' => 'MDCN/R/39872',
                'consultation_fee_ngn' => 30000,
                'status' => 'Active',
            ],
            [
                'name' => 'Dr. Funke Adeyemi',
                'initials' => 'FA',
                'email' => 'funke-adeyemi@example.com',
                'specialty' => 'Dermatology',
                'mdcn_license_number' => 'MDCN/R/54120',
                'consultation_fee_ngn' => 20000,
                'status' => 'Active',
            ],
            [
                'name' => 'Dr. Emeka Nwosu',
                'initials' => 'EN',
                'email' => 'emeka-nwosu@example.com',
                'specialty' => 'General Medicine',
                'mdcn_license_number' => 'MDCN/R/46011',
                'consultation_fee_ngn' => 12000,
                'status' => 'Active',
            ],
            [
                'name' => 'Dr. Hauwa Bello',
                'initials' => 'HB',
                'email' => 'hauwa-bello@example.com',
                'specialty' => 'Obstetrics & Gynecology',
                'mdcn_license_number' => 'MDCN/R/52946',
                'consultation_fee_ngn' => 35000,
                'status' => 'Active',
            ],
            [
                'name' => 'Dr. Yetunde Akinola',
                'initials' => 'YA',
                'email' => 'yetunde-akinola@example.com',
                'specialty' => 'Cardiology',
                'mdcn_license_number' => 'MDCN/R/56314',
                'consultation_fee_ngn' => 25000,
                'status' => 'Active',
            ],
            [
                'name' => 'Dr. Kemi Osagie',
                'initials' => 'KO',
                'email' => 'kemi-osagie@example.com',
                'specialty' => 'General Medicine',
                'mdcn_license_number' => 'MDCN/R/55871',
                'consultation_fee_ngn' => 15000,
                'status' => 'Awaiting accreditation',
            ],
            [
                'name' => 'Dr. Yusuf Sani',
                'initials' => 'YS',
                'email' => 'yusuf-sani@example.com',
                'specialty' => 'Orthopedics',
                'mdcn_license_number' => 'MDCN/R/55238',
                'consultation_fee_ngn' => 30000,
                'status' => 'Blocked',
            ],
        ];

        return view('admin.doctors', ['doctors' => $doctors]);
    }
}
