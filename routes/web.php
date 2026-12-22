<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\CampController;
use App\Http\Controllers\CampFinderController;
use App\Http\Controllers\CampLocationController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\Donor as DonorPortal;
use App\Http\Controllers\DonorAccountController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\DonorMatchingController;
use App\Http\Controllers\EmergencyAlertController;
use App\Http\Controllers\PublicBloodRequestController;
use App\Http\Controllers\PublicDonorController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------- Public pages
Route::get('/', fn () => auth()->check() ? redirect()->route(auth()->user()->homeRoute()) : redirect()->route('public.camps'));

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');

// Anyone can register as a donor; the record stays "pending" until an admin approves it.
Route::get('/become-a-donor', [PublicDonorController::class, 'create'])->name('public.donor.register');
Route::post('/become-a-donor', [PublicDonorController::class, 'store'])->middleware('throttle:6,10')->name('public.donor.store');

// A hospital or patient's family can ask for blood. It is saved as "Pending"; only staff can fulfil it.
Route::get('/request-blood', [PublicBloodRequestController::class, 'create'])->name('public.blood.request');
Route::post('/request-blood', [PublicBloodRequestController::class, 'store'])->middleware('throttle:5,10')->name('public.blood.request.store');

// Nearby Blood Camp Finder (map). Donors log in to register.
Route::get('/find-camps', [CampFinderController::class, 'index'])->name('public.camps');

// Certificate verification: shows only non-private facts (masked name, camp, month, status).
Route::get('/verify-certificate', [CertificateVerificationController::class, 'form'])->name('certificates.verify.form');
Route::post('/verify-certificate', [CertificateVerificationController::class, 'lookup'])->middleware('throttle:20,1')->name('certificates.verify.lookup');
Route::get('/verify-certificate/{number}', [CertificateVerificationController::class, 'verify'])->middleware('throttle:30,1')->name('certificates.verify');

// ---------------------------------------------------------------- Any logged-in user
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// ---------------------------------------------------------------- Donor dashboard (role "donor")
Route::middleware(['auth', 'donor'])->prefix('donor')->name('donor.')->group(function () {
    Route::get('/', [DonorPortal\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/alerts', [DonorPortal\AlertController::class, 'index'])->name('alerts');
    Route::post('/alerts/{response}/respond', [DonorPortal\AlertController::class, 'respond'])->name('alerts.respond');

    Route::get('/camps', [DonorPortal\CampController::class, 'index'])->name('camps');
    Route::post('/camps/{camp}/register', [DonorPortal\CampController::class, 'register'])->name('camps.register');
    Route::get('/registrations', [DonorPortal\CampController::class, 'registrations'])->name('registrations');
    Route::patch('/registrations/{registration}/cancel', [DonorPortal\CampController::class, 'cancel'])->name('registrations.cancel');

    Route::get('/history', [DonorPortal\HistoryController::class, 'index'])->name('history');
    Route::get('/rewards', [DonorPortal\RewardController::class, 'index'])->name('rewards');

    Route::get('/certificates', [DonorPortal\CertificateController::class, 'index'])->name('certificates');
    Route::get('/certificates/{certificate}', [DonorPortal\CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/certificates/{certificate}/download', [DonorPortal\CertificateController::class, 'download'])->name('certificates.download');

    Route::get('/profile', [DonorPortal\ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [DonorPortal\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [DonorPortal\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/preferences', [DonorPortal\ProfileController::class, 'preferences'])->name('preferences');
    Route::put('/preferences', [DonorPortal\ProfileController::class, 'updatePreferences'])->name('preferences.update');
});

// ---------------------------------------------------------------- Staff portal: logged-in, allowed into the portal and active
Route::middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::patch('donors/{donor}/approve', [DonorController::class, 'approve'])->name('donors.approve');
    Route::patch('donors/{donor}/reject', [DonorController::class, 'reject'])->name('donors.reject');
    Route::get('donors/{donor}/card', [DonorController::class, 'card'])->name('donors.card');
    Route::resource('donors', DonorController::class);
    Route::resource('camps', CampController::class);
    Route::resource('donations', DonationController::class);

    Route::patch('blood-requests/{bloodRequest}/fulfil', [BloodRequestController::class, 'fulfil'])->name('blood-requests.fulfil');
    Route::patch('blood-requests/{bloodRequest}/cancel', [BloodRequestController::class, 'cancel'])->name('blood-requests.cancel');
    Route::resource('blood-requests', BloodRequestController::class)->parameters(['blood-requests' => 'bloodRequest']);

    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('/reminders', [ReminderController::class, 'index'])->name('reminders.index');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/donors/{format}', [ReportController::class, 'donors'])->where('format', 'csv|pdf|print')->name('reports.donors');
    Route::get('/reports/donations/{format}', [ReportController::class, 'donations'])->where('format', 'csv|pdf|print')->name('reports.donations');

    // 1. Smart Donor Matching
    Route::get('/matching', [DonorMatchingController::class, 'index'])->name('matching.index');
    Route::post('/matching/{donor}/contact', [DonorMatchingController::class, 'contact'])->middleware('throttle:20,1')->name('matching.contact');

    // 2. Emergency Blood Requests
    Route::patch('emergency-alerts/{emergencyAlert}/notify', [EmergencyAlertController::class, 'notify'])->name('emergency-alerts.notify');
    Route::patch('emergency-alerts/{emergencyAlert}/fulfil', [EmergencyAlertController::class, 'fulfil'])->name('emergency-alerts.fulfil');
    Route::patch('emergency-alerts/{emergencyAlert}/cancel', [EmergencyAlertController::class, 'cancel'])->name('emergency-alerts.cancel');
    Route::resource('emergency-alerts', EmergencyAlertController::class)->parameters(['emergency-alerts' => 'emergencyAlert']);

    // 3. Blood Camp Locations
    Route::get('/camp-locations', [CampLocationController::class, 'index'])->name('camp-locations.index');
    Route::post('/camp-locations/fill', [CampLocationController::class, 'fillFromCity'])->name('camp-locations.fill');
    Route::get('/camp-locations/{camp}/edit', [CampLocationController::class, 'edit'])->name('camp-locations.edit');
    Route::put('/camp-locations/{camp}', [CampLocationController::class, 'update'])->name('camp-locations.update');

    // 4. Donor Rewards
    Route::get('/rewards', [RewardController::class, 'index'])->name('rewards.index');
    Route::post('/rewards', [RewardController::class, 'store'])->name('rewards.store');
    Route::post('/rewards/recalculate', [RewardController::class, 'recalculate'])->name('rewards.recalculate');
    Route::put('/rewards/{reward}', [RewardController::class, 'update'])->name('rewards.update');
    Route::delete('/rewards/{reward}', [RewardController::class, 'destroy'])->name('rewards.destroy');

    // 5. Certificates
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::post('/certificates/generate', [CertificateController::class, 'generateMissing'])->name('certificates.generate');
    Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])->name('certificates.download');
    Route::patch('/certificates/{certificate}/revoke', [CertificateController::class, 'revoke'])->name('certificates.revoke');
    Route::patch('/certificates/{certificate}/restore', [CertificateController::class, 'restore'])->name('certificates.restore');

    // 6. Donor Dashboard Management
    Route::get('/donor-accounts', [DonorAccountController::class, 'index'])->name('donor-accounts.index');
    Route::post('/donor-accounts/{donor}', [DonorAccountController::class, 'store'])->name('donor-accounts.store');
    Route::patch('/donor-accounts/{donor}/reset', [DonorAccountController::class, 'resetPassword'])->name('donor-accounts.reset');
    Route::patch('/donor-accounts/{donor}/toggle', [DonorAccountController::class, 'toggle'])->name('donor-accounts.toggle');

    // Administrators only (Gates are defined in AppServiceProvider)
    Route::middleware('can:manage-users')->group(function () {
        Route::resource('users', UserController::class)->except('show');
    });
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->middleware('can:view-activity-log')->name('activity.index');
});
