<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CgdRegulationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DownloadableFormController;
use App\Http\Controllers\DrugRequestController;
use App\Http\Controllers\HighCostDrugController;
use App\Http\Controllers\PatientProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware(['auth', 'role:superadmin,admin,pharmacist,phar_assist,physician,committee,executive'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // 1. เอกสารระเบียบกรมบัญชีกลาง (CGD Oncology Regulations - PDF)
    Route::prefix('regulations')->name('regulations.')->group(function () {
        Route::get('/', [CgdRegulationController::class, 'index'])->name('index');

        Route::middleware('role:superadmin,admin')->group(function () {
            Route::get('/create', [CgdRegulationController::class, 'create'])->name('create');
            Route::post('/', [CgdRegulationController::class, 'store'])->name('store');
            Route::get('/{regulation}/edit', [CgdRegulationController::class, 'edit'])->name('edit');
            Route::put('/{regulation}', [CgdRegulationController::class, 'update'])->name('update');
            Route::delete('/{regulation}', [CgdRegulationController::class, 'destroy'])->name('destroy');
        });

        Route::get('/{regulation}', [CgdRegulationController::class, 'show'])->name('show');
        Route::get('/{regulation}/view-pdf', [CgdRegulationController::class, 'viewPdf'])->name('view-pdf');
        Route::get('/{regulation}/download', [CgdRegulationController::class, 'download'])->name('download');
    });

    // 2. ระบบจัดเก็บ Profile ผู้ป่วยยารักษามะเร็งมูลค่าสูง (Manual Input - ไม่พึ่งพา HosXP)
    Route::prefix('patients')->name('patients.')->group(function () {
        Route::get('/', [PatientProfileController::class, 'index'])->name('index');
        Route::get('/export/csv', [PatientProfileController::class, 'exportCsv'])->name('export-csv');

        Route::middleware('role:superadmin,admin')->group(function () {
            Route::get('/create', [PatientProfileController::class, 'create'])->name('create');
            Route::post('/', [PatientProfileController::class, 'store'])->name('store');
            Route::get('/{patient}/edit', [PatientProfileController::class, 'edit'])->name('edit');
            Route::put('/{patient}', [PatientProfileController::class, 'update'])->name('update');
            Route::delete('/{patient}', [PatientProfileController::class, 'destroy'])->name('destroy');
            Route::post('/{patient}/medications', [PatientProfileController::class, 'storeMedicationLog'])->name('medications.store');
            Route::delete('/{patient}/medications/{log}', [PatientProfileController::class, 'destroyMedicationLog'])->name('medications.destroy');
        });

        Route::get('/{patient}', [PatientProfileController::class, 'show'])->name('show');
    });

    // 3. ศูนย์เอกสารและแบบฟอร์มสำหรับดาวน์โหลด (สปสช. / OCPA / บัญชี จ(2) / หน่วยเภสัชฯ)
    Route::prefix('forms')->name('forms.')->group(function () {
        Route::get('/', [DownloadableFormController::class, 'index'])->name('index');

        Route::middleware('role:superadmin,admin')->group(function () {
            Route::get('/create', [DownloadableFormController::class, 'create'])->name('create');
            Route::post('/', [DownloadableFormController::class, 'store'])->name('store');
            Route::get('/{form}/edit', [DownloadableFormController::class, 'edit'])->name('edit');
            Route::put('/{form}', [DownloadableFormController::class, 'update'])->name('update');
            Route::delete('/{form}', [DownloadableFormController::class, 'destroy'])->name('destroy');
        });

        Route::get('/{form}/view-pdf', [DownloadableFormController::class, 'viewPdf'])->name('view-pdf');
        Route::get('/{form}/download', [DownloadableFormController::class, 'download'])->name('download');
    });

    // 4. ทะเบียนรายการยารักษามะเร็งมูลค่าสูง (Non-OCPA & บัญชี ว.34)
    Route::prefix('high-cost-drugs')->name('high-cost-drugs.')->group(function () {
        Route::get('/', [HighCostDrugController::class, 'index'])->name('index');

        Route::middleware('role:superadmin,admin')->group(function () {
            Route::get('/create', [HighCostDrugController::class, 'create'])->name('create');
            Route::post('/', [HighCostDrugController::class, 'store'])->name('store');
            Route::get('/{drug}/edit', [HighCostDrugController::class, 'edit'])->name('edit');
            Route::put('/{drug}', [HighCostDrugController::class, 'update'])->name('update');
            Route::delete('/{drug}', [HighCostDrugController::class, 'destroy'])->name('destroy');
        });
    });

    // 5. ระบบขออนุมัติใช้ยารักษามะเร็งมูลค่าสูง (Non-OCPA) และประเมินการใช้ยา (DUE)
    Route::prefix('drug-requests')->name('drug-requests.')->group(function () {
        Route::get('/', [DrugRequestController::class, 'index'])->name('index');
        Route::get('/export/due-csv', [DrugRequestController::class, 'exportDueCsv'])->name('export-due-csv');

        Route::middleware('role:superadmin,admin,physician')->group(function () {
            Route::get('/create', [DrugRequestController::class, 'create'])->name('create');
            Route::post('/', [DrugRequestController::class, 'store'])->name('store');
            Route::get('/{drugRequest}/edit', [DrugRequestController::class, 'edit'])->name('edit');
            Route::put('/{drugRequest}', [DrugRequestController::class, 'update'])->name('update');
        });

        Route::middleware('role:superadmin,admin')->group(function () {
            Route::delete('/{drugRequest}', [DrugRequestController::class, 'destroy'])->name('destroy');
        });

        Route::post('/{drugRequest}/committee-review', [DrugRequestController::class, 'submitCommitteeReview'])
            ->middleware('role:superadmin,committee')
            ->name('committee-review');

        Route::post('/{drugRequest}/executive-decision', [DrugRequestController::class, 'submitExecutiveDecision'])
            ->middleware('role:superadmin,executive')
            ->name('executive-decision');

        Route::post('/{drugRequest}/dispatch', [DrugRequestController::class, 'markDispatched'])
            ->middleware('role:superadmin,admin,pharmacist')
            ->name('dispatch');

        Route::get('/{drugRequest}', [DrugRequestController::class, 'show'])->name('show');
        Route::get('/{drugRequest}/print', [DrugRequestController::class, 'printDocument'])->name('print');
        Route::get('/{drugRequest}/attachment', [DrugRequestController::class, 'viewAttachment'])->name('attachment');
    });

    // 6. จัดการข้อมูลผู้ใช้งานระบบ (Superadmin เท่านั้น)
    Route::prefix('users')->name('users.')->middleware('role:superadmin')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
});
