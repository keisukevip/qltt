<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CenterRegistrationController;

Route::get('/', function () {
    return view('welcome');
});

// Center registration
Route::get('/register/center', [CenterRegistrationController::class, 'show'])->name('center.register');
Route::post('/register/center', [CenterRegistrationController::class, 'store'])->name('center.register.store');

// Address cascading endpoints (province -> wards)
Route::get('/addresses/wards', [CenterRegistrationController::class, 'wards'])->name('addresses.wards');

// Route to serve evidence files
Route::get('/evidence/{path}', function ($path) {
    $filePath = storage_path('app/public/evidences/' . $path);

    if (!file_exists($filePath)) {
        abort(404);
    }

    return response()->file($filePath, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline'
    ]);
})->where('path', '.*')->name('evidence.download');

// Simple route for file download
Route::get('/download/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);

    if (!file_exists($filePath)) {
        abort(404, "File not found: " . $filePath);
    }

    return response()->file($filePath, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline'
    ]);
})->where('path', '.*')->name('download.file');

// Test route
Route::get('/test-download', function () {
    $filePath = storage_path('app/public/evidences/centers/4/company_name/20251003_023135_1._Tờ_trình.pdf');
    return "File exists: " . (file_exists($filePath) ? 'YES' : 'NO') . " - Path: " . $filePath;
});

// Simple download route
Route::get('/pdf/{id}', function ($id) {
    $filePath = storage_path('app/public/evidences/centers/4/company_name/20251003_023135_1._Tờ_trình.pdf');

    if (!file_exists($filePath)) {
        abort(404);
    }

    return response()->file($filePath, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline'
    ]);
})->name('pdf.download');
