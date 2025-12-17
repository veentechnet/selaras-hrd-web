<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\FrontController;

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\AdminDireksi;
use App\Http\Middleware\ManagerStaff;
use App\Http\Middleware\Admin;
use App\Http\Middleware\Manager;
use App\Http\Middleware\Direksi;
use App\Http\Middleware\Staff;
use App\Http\Middleware\NonDireksi;
use App\Http\Middleware\NonStaff;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::middleware([RedirectIfAuthenticated::class])->group(function () {
    Route::get('/', function () {
        return view('front.login');
    })->name('login');
    Route::post('/login_user', [AuthController::class, 'submitLogin']);
    
    Route::get('/register', [AuthController::class, 'register']);
    Route::post('/register_user', [AuthController::class, 'submitRegister']);
});

Route::post('/save-token', [UserController::class, 'saveToken'])->name('save-token');
Route::post('/send-notification', [UserController::class, 'sendNotification'])->name('send.notification');

Route::get('/career', [FrontController::class, 'index']);
Route::get('/career/detail/{id}', [FrontController::class, 'show']);
Route::get('/career/daftar', [FrontController::class, 'applicant']);
Route::post('/career_register', [FrontController::class, 'registerApplicant']);
Route::get('/slip-gaji/{id}', [UserController::class, 'slipGaji']);

Route::middleware([Authenticate::class])->group(function () {
    Route::get('/logout_user', [AuthController::class, 'logout']);

    Route::middleware([AdminDireksi::class])->group(function () {
        Route::get('/dashboard-admin/{month?}', [UserController::class, 'dashboardAdmin']);
        Route::get('/pelamar', [UserController::class, 'applicant']);
        Route::get('/pelamar-download/{pelamarID}', [UserController::class, 'applicantExport']);
        Route::get('/pelamar/form', function () {
            return view('admin.pelamar-tambah');
        });
        Route::get('/pelamar/detail', function () {
            return view('admin.pelamar-detail');
        });
        Route::get('/job', [UserController::class, 'job']);
        Route::get('/job-edit/{id}', [UserController::class, 'jobEdit']);
        Route::get('/job-qrcode/{id}', [UserController::class, 'jobQrCode']);
        Route::get('/job/form', [UserController::class, 'jobSubmission']);
        Route::post('/job-submit', [UserController::class, 'jobSubmit']);
        Route::post('/job-update/{id}', [UserController::class, 'jobUpdate']);
        Route::get('/job-remove/{id}', [UserController::class, 'jobRemove']);

        Route::get('/ringkasan-kehadiran/{from?}/{to?}', [UserController::class, 'presenceResume']);
        Route::get('/export-kehadiran-resume/{from?}/{to?}', [UserController::class, 'exportPresenceResume']);
        Route::get('/ringkasan-kehadiran-detail/{userId}/{from?}/{to?}', [UserController::class, 'presenceResumeDetail']);
        Route::get('/export-kehadiran-resume-detail/{userId}/{from?}/{to?}', [UserController::class, 'exportResumeDetail']);



        Route::get('/acc-user', [UserController::class, 'employeeAgreement']);
        Route::post('/approve-user/{userID}', [UserController::class, 'addEmployeeAgreement']);
        Route::get('/denied-user/{userID}', [UserController::class, 'deniedUser']);

        Route::get('/karyawan-penilaian', [UserController::class, 'eval']);
    });

    Route::get('/lembur/{date?}/{from?}/{position?}', [UserController::class, 'overtimeAgreement']);

    Route::get('/resign/{date?}/{from?}', [UserController::class, 'resign']);

    Route::middleware([ManagerStaff::class])->group(function () {
        Route::get('/dashboard/{month?}', [UserController::class, 'dashboard']);
        Route::get('/export-dashboard/{month?}', [UserController::class, 'exportDashboard']);

        // Route::get('/pengajuan-izin/form', [UserController::class, 'permissionSubmission']);
        // Route::get('/pengajuan-izin/{date?}/{category?}', [UserController::class, 'permission']);
        // Route::post('/ajukan-izin', [UserController::class, 'permissionSubmit']);
    });

    Route::get('/pengajuan-lembur/form', [UserController::class, 'overtimeSubmission']);
    Route::get('/pengajuan-lembur/{date?}/{from?}/{position?}', [UserController::class, 'overtime']);
    Route::post('/ajukan-lembur', [UserController::class, 'overtimeSubmit']);

    Route::get('/pengajuan-cuti/form', [UserController::class, 'leaveSubmission']);
    Route::post('/ajukan-cuti', [UserController::class, 'leaveSubmit']);
    Route::get('/pengajuan-cuti/{date?}/{from?}/{position?}', [UserController::class, 'leave']);

    Route::get('/pinjaman/form', [UserController::class, 'loadSubmission']);
    Route::post('/ajukan-pinjaman', [UserController::class, 'loanSubmit']);
    Route::get('/pinjaman-list', [UserController::class, 'loan']);

    Route::get('/resign-form', [UserController::class, 'resignSubmission']);
    Route::post('/ajukan-resign', [UserController::class, 'resignSubmit']);

    Route::post('/ajukan-feedback', [UserController::class, 'sendFeedback']);
    Route::get('/feedback/form', [UserController::class, 'feedbackSubmission']);

    Route::get('/pinjaman-download/{loanID}', [UserController::class, 'loanExport']);

    Route::middleware([Manager::class])->group(function () {
        
    });

    Route::middleware([Direksi::class])->group(function () {
        Route::get('/update-pengajuan-gaji/{id}/{status}/{userId}', [UserController::class, 'salaryUpdateStatus']);
        Route::post('/cancel-gaji/{gajiId}', [UserController::class, 'salaryCanceled']);

        Route::get('/update-pengajuan-demosi/{id}/{status}/{userId}', [UserController::class, 'demotionUpdateStatus']);
        Route::post('/cancel-demosi/{demosiId}', [UserController::class, 'demotionCanceled']);

        Route::get('/update-pengajuan-agenda/{id}/{status}/{userId}', [UserController::class, 'agendaUpdateStatus']);
    });

    Route::get('/notifikasi', [UserController::class, 'notification']);
    Route::get('/read_notifikasi/{notifID}', [UserController::class, 'notificationAsRead']);
    Route::get('/total_notifikasi', [UserController::class, 'notificationCount']);
    // Route::get('/agenda-interview', function () {
    //     return view('admin.agenda-interview');
    // });
    // Route::get('/report-interview', function () {
    //     return view('admin.report-interview');
    // });

    Route::middleware([NonDireksi::class])->group(function () {
        Route::get('/kehadiran-harian/{date?}/{from?}/{position?}', [UserController::class, 'dailyShift']);
        Route::get('/export-kehadiran-harian/{date?}/{from?}/{position?}', [UserController::class, 'exportDailyShift']);
    });

    Route::middleware([Admin::class])->group(function () {
        Route::get('/kehadiran-aplikasi/{from?}/{to?}', [UserController::class, 'presence']);
        Route::get('/export-kehadiran-aplikasi/{from?}/{to?}', [UserController::class, 'exportPresence']);
        Route::get('/kehadiran-aplikasi-detail/{userId}/{from?}/{to?}', [UserController::class, 'presenceDetail']);
        Route::get('/export-kehadiran-aplikasi-detail/{userId}/{from?}/{to?}', [UserController::class, 'exportPresenceDetail']);
    
        Route::get('/kehadiran-checklog/{from?}/{to?}', [UserController::class, 'presenceChecklog']);
        Route::get('/export-kehadiran-checklog/{from?}/{to?}', [UserController::class, 'exportPresenceChecklog']);
        Route::get('/kehadiran-checklog-detail/{userId}/{from?}/{to?}', [UserController::class, 'presenceChecklogDetail']);
        Route::get('/export-kehadiran-checklog-detail/{userId}/{from?}/{to?}', [UserController::class, 'exportPresenceChecklogDetail']);

        Route::get('/pengaturan', [UserController::class, 'setShift']);
        Route::post('/submit-pengaturan', [UserController::class, 'addShift']);
        Route::post('/edit-pengaturan/{id}', [UserController::class, 'editShift']);
        Route::get('/remove-pengaturan/{id}', [UserController::class, 'removeShift']);

        Route::get('/area', [UserController::class, 'area']);
        Route::post('/ajukan-area', [UserController::class, 'areaSubmission']);
        Route::post('/edit-area/{areaID}', [UserController::class, 'areaUpdate']);
        Route::get('/remove-area/{areaID}', [UserController::class, 'areaRemove']);
    });

    Route::get('/karyawan-penilaian/form', [UserController::class, 'evalSubmission']);
    Route::get('/karyawan-present-resume/{userID}', [UserController::class, 'evalUserTotalPresent']);
    Route::post('/ajukan-penilaian', [UserController::class, 'evalSubmit']);

    // Route::get('/kehadiran-checklog/import', function () {
    //     return view('admin.kehadiran-checklog-import');
    // });

    Route::middleware([NonStaff::class])->group(function () {
        // Route::get('/persetujuan-izin/{date?}/{category?}', [UserController::class, 'permissionAgreement']);
        Route::get('/karyawan-remove/{empID}', [UserController::class, 'removeEmployee']);
        Route::post('/karyawan-edit/{empID}', [UserController::class, 'editEmployee']);
        Route::get('/karyawan-download/{empID}', [UserController::class, 'downloadEmployee']);
        Route::get('/karyawan-list/{isResign?}', [UserController::class, 'employee']);
        Route::get('/karyawan-pdf/{isResign?}', [UserController::class, 'employeePDF']);
        Route::get('/cuti/{date?}/{from?}/{position?}', [UserController::class, 'leaveAgreement']);
        Route::get('/pinjaman', [UserController::class, 'loanApprovement']);
        Route::get('/export-slipgaji/{month?}/{user?}', [UserController::class, 'exportSalary']);
        Route::get('/agenda', [UserController::class, 'agenda']);
        Route::get('/slipgaji/form', [UserController::class, 'salarySubmission']);
        Route::get('/slipgaji/{month?}/{user?}', [UserController::class, 'salary']);
        Route::post('/ajukan-slipgaji', [UserController::class, 'salarySend']);
        Route::get('/agenda/form', [UserController::class, 'agendaSubmission']);
        Route::get('/demosi/form', [UserController::class, 'demotionSubmission']);
        Route::post('/ajukan-demosi', [UserController::class, 'demotionSubmit']);
        Route::post('/ajukan-agenda', [UserController::class, 'agendaSubmit']);
        Route::get('/kontrak', [UserController::class, 'contract']);
        Route::get('/kontrak/form', [UserController::class, 'contractSubmission']);
        Route::post('/ajukan-kontrak', [UserController::class, 'contractSubmit']);
    });
    
    Route::get('/demosi', [UserController::class, 'demotion']);
    // Route::get('/update-pengajuan-izin/{id}/{status}/{userId}', [UserController::class, 'permissionUpdateStatus']);
    // Route::get('/download-pengajuan-izin/{id}/{userId}', [UserController::class, 'permissionDownloadFile']);
    // Route::get('/export-pengajuan-izin/{date?}/{position?}/{mode?}', [UserController::class, 'exportPermissionSubmission']);
    // Route::post('/cancel-izin/{izinId}', [UserController::class, 'permissionCanceled']);
    
    Route::get('/export-pengajuan-lembur/{date?}/{from?}/{position?}/{mode?}', [UserController::class, 'exportOvetimeSubmission']);
    Route::get('/update-pengajuan-lembur/{id}/{status}/{userId}', [UserController::class, 'overtimeUpdateStatus']);
    Route::post('/cancel-lembur/{lemburId}', [UserController::class, 'overtimeCanceled']);
    
    Route::get('/update-pengajuan-cuti/{id}/{status}/{userId}', [UserController::class, 'leaveUpdateStatus']);
    Route::get('/export-pengajuan-cuti/{date?}/{from?}/{position?}/{mode?}', [UserController::class, 'exportLeaveSubmission']);
    Route::post('/cancel-cuti/{cutiId}', [UserController::class, 'leaveCanceled']);
    
    Route::get('/update-pinjaman/{id}/{status}/{userId}', [UserController::class, 'loanUpdateStatus']);
    Route::post('/cancel-pinjaman/{pinjamanId}', [UserController::class, 'loanCanceled']);

    Route::get('/feedback/{date?}/{from?}', [UserController::class, 'feedback']);
    Route::get('/export-feedback/{date?}/{from?}', [UserController::class, 'exportFeedback']);

    // Route::get('/karyawan', function () {
    //     return view('admin.karyawan');
    // });
    
    // Route::get('/karyawan/form', function () {
    //     return view('admin.karyawan-form');
    // });
    // Route::get('/karyawan-list/form', function () {
    //     return view('admin.karyawan-list-form');
    // });
    // Route::get('/karyawan-persetujuan', function () {
    //     return view('admin.karyawan-persetujuan');
    // });
    
    Route::get('/update-penilaian/{id}/{status}/{userId}', [UserController::class, 'evalUpdateStatus']);
    Route::get('/detail-penilaian/{id}', [UserController::class, 'evalDetail']);
    
    Route::get('/update-pengajuan-resign/{id}/{status}/{userId}', [UserController::class, 'resignUpdateStatus']);
    Route::post('/cancel-resign/{resignId}', [UserController::class, 'resignCanceled']);
    Route::get('/download-resign/{id}/{userId}', [UserController::class, 'resignDownloadFile']);
    Route::get('/export-resign/{date?}/{from?}', [UserController::class, 'exportResign']);

    
    Route::get('/slipgaji-invoice/{gajiId}', [UserController::class, 'salaryInvoice']);
    Route::get('/slipgaji-download/{gajiId}', [UserController::class, 'salaryInvoiceExport']);
    // Route::get('/slipgaji-proses', function () {
    //     return view('admin.slipgaji-proses');
    // });
    // Route::get('/slipgaji-list', function () {
    //     return view('admin.slipgaji-list');
    // });
    
    Route::get('/update-pengajuan-kontrak/{id}/{status}/{userId}', [UserController::class, 'contractUpdateStatus']);
    Route::post('/cancel-kontrak/{kontrakId}', [UserController::class, 'contractCanceled']);

    // Route::get('/job/detail', function () {
    //     return view('admin.job-detail');
    // });
    
});
