<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ComplianceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DrugLicenseController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\MedicineController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\PharmacistController;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\Admin\StockUpdateController;
use App\Http\Controllers\Admin\StoreProfileController;
use App\Http\Controllers\Public\SiteController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Public Website Routes
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about-us', [SiteController::class, 'about'])->name('about');
Route::get('/medicines', [SiteController::class, 'medicines'])->name('medicines');
Route::get('/drug-license', [SiteController::class, 'drugLicense'])->name('drug-license');
Route::get('/pharmacist', [SiteController::class, 'pharmacist'])->name('pharmacist');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [SiteController::class, 'submitInquiry'])->name('contact.submit');

// Reliable public storage fallback when Windows symlink creation is restricted
Route::get('/storage/{path}', function (string $path) {
    if (str_contains($path, '..') || ! Storage::disk('public')->exists($path)) {
        abort(404);
    }

    return Storage::disk('public')->response($path);
})->where('path', '.*')->name('public.storage');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Protected Admin Dashboard Routes
    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/preview', [DashboardController::class, 'preview'])->name('preview');

        Route::get('/store-profile', [StoreProfileController::class, 'edit'])->name('store-profile.edit');
        Route::put('/store-profile', [StoreProfileController::class, 'update'])->name('store-profile.update');

        Route::resource('licenses', DrugLicenseController::class)->except(['show']);
        Route::resource('pharmacists', PharmacistController::class)->except(['show']);
        Route::get('/medicines/export', [MedicineController::class, 'exportCsv'])->name('medicines.export');
        Route::get('/medicines/template', [MedicineController::class, 'downloadCsvTemplate'])->name('medicines.template');
        Route::post('/medicines/import', [MedicineController::class, 'importCsv'])->name('medicines.import');
        Route::resource('medicines', MedicineController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->only(['store', 'update', 'destroy']);

        Route::get('/compliance', [ComplianceController::class, 'index'])->name('compliance.index');
        Route::post('/compliance', [ComplianceController::class, 'store'])->name('compliance.store');
        Route::put('/compliance/{compliance}', [ComplianceController::class, 'update'])->name('compliance.update');
        Route::delete('/compliance/{compliance}', [ComplianceController::class, 'destroy'])->name('compliance.destroy');

        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::patch('/inquiries/{inquiry}', [InquiryController::class, 'update'])->name('inquiries.update');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

        Route::get('/stock-updates', [StockUpdateController::class, 'index'])->name('stock-updates.index');
        Route::patch('/stock-updates/{medicine}', [StockUpdateController::class, 'updateStock'])->name('stock-updates.update');

        Route::get('/qr-code', [QrCodeController::class, 'index'])->name('qr-code.index');
        Route::get('/qr-code/download', [QrCodeController::class, 'download'])->name('qr-code.download');

        Route::get('/change-password', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('/change-password', [PasswordController::class, 'update'])->name('password.update');
    });
});
