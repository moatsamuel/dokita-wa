<?php

use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Doctor\DoctorProfileController;
use App\Http\Controllers\DoctorController AS SDC; // Site Doctor Controller
use App\Http\Controllers\Patient\PatientProfileController;
use Illuminate\Support\Facades\Route;

// homepage
Route::get('/', function () {
    return view('index');
});
// contact page
Route::get('/contact', function () {
    return view('contact');
});

// doctors listing page
Route::get('/doctors',  [SDC::class, "index"])->name("site.doctor.index");
// doctor listing detail page: get me a doctor with the slug(a db table column )
Route::get('/doctor/{doctor:slug}', [SDC::class, "show"])->name("site.doctor.show");


// specialist listing page
Route::get('/specialties', function () {
    return view('specialties');
});

//doctor detail page
Route::get('/doctor/profile', function () {
    return view('doctor-profile');
});



Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'patient' => view('patient.dashboard'),
        'doctor' => view('doctor.dashboard'),
        'admin' => view('admin.dashboard'),
        default => redirect('/'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');



// patients routes
Route::middleware(["auth", "role:patient"])->prefix("/patient/")->group(function(){
    //patient profile routes
    Route::controller(PatientProfileController::class)->prefix("/profile")->group(function(){
        Route::get("/", "edit")->name("patient.profile.show");
        Route::post("/store", "store")->name("patient.profile.store");

    });

});




// doctors routes
Route::middleware(["auth", "role:doctor"])->prefix("/doctor/")->group(function(){
    //doctor profile routes
    Route::controller(DoctorProfileController::class)->prefix("/profile")->group(function(){
        Route::get("/", "edit")->name("doctor.profile.show");
        Route::post("/store", "store")->name("doctor.profile.store");
    });

});



Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/{patient}', [PatientController::class, 'show'])->whereNumber('patient')->name('patients.show');
    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])->whereNumber('doctor')->name('doctors.show');
    Route::patch('/doctors/{doctor}/approve', [DoctorController::class, 'approve'])->whereNumber('doctor')->name('doctors.approve');
});

require __DIR__.'/auth.php';
