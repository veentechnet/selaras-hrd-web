<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/jabatan/all', [App\Http\Controllers\api\jabatan_controller::class, 'getAllJabatan']);
Route::get('/divisi/all', [App\Http\Controllers\api\divisi_controller::class, 'getAllDivisi']);
Route::get('/area/all', [App\Http\Controllers\api\area_controller::class, 'getAllArea']);
Route::get('/kontrak/all', [App\Http\Controllers\api\kontrak_controller::class, 'getAllKontrak']);
Route::get('/kategoriIzin/all', [App\Http\Controllers\api\kategoriIzin_controller::class, 'getAllKetegori']);
Route::get('/kategoriCuti/all', [App\Http\Controllers\api\kategoriCuti_controller::class, 'getAllKetegori']);
Route::post('/kategoriIzin/create', [App\Http\Controllers\api\kategoriIzin_controller::class, 'create_kategoriIzin']);
Route::post('/kategoriCuti/create', [App\Http\Controllers\api\kategoriCuti_controller::class, 'create_kategoriCuti']);
Route::get('/jadwal/all', [App\Http\Controllers\api\jadwal_controller::class, 'getAllJadwal']);
Route::get('/shift/all', [App\Http\Controllers\api\shift_controller::class, 'getAllShift']);
Route::post('/create/persetujuan', [App\Http\Controllers\api\user_controller::class, 'register']);
Route::post('/login', [App\Http\Controllers\api\user_controller::class, 'login']);
Route::post('/divisi/add', [App\Http\Controllers\api\divisi_controller::class, 'create_divisi']);
Route::post('/area/add', [App\Http\Controllers\api\area_controller::class, 'create_area']);
Route::post('/jabatan/add', [App\Http\Controllers\api\jabatan_controller::class, 'create_jabatan']);
Route::post('/kontrak/add', [App\Http\Controllers\api\jenis_kontrak_controller::class, 'create_kontrak']);
Route::post('/jadwal/add', [App\Http\Controllers\api\jadwal_controller::class, 'create_jadwal']);
Route::post('/shift/add', [App\Http\Controllers\api\shift_controller::class, 'create_shift']);
Route::get('/gaji/karyawan/{gajiId}', [App\Http\Controllers\api\gaji_controller::class, 'salaryInvoiceExport']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('/feedback/all', [App\Http\Controllers\api\feedback_controller::class, 'getAllFeedback']);
    Route::get('/absensi/all', [App\Http\Controllers\api\absensi_controller::class, 'getAllAbsensi']);
    Route::post('/absensi/byDate', [App\Http\Controllers\api\absensi_controller::class, 'getAllAbsensiByDate']);
    Route::post('/izin/all', [App\Http\Controllers\api\izin_controller::class, 'getAllIzin']);
    Route::post('/izin/pengajuan', [App\Http\Controllers\api\izin_controller::class, 'getPengajuanIzin']);
    Route::post('/izin/create', [App\Http\Controllers\api\izin_controller::class, 'create_izin']);
    Route::post('/izin/update', [App\Http\Controllers\api\izin_controller::class, 'update_izin']);
    Route::post('/cuti/all', [App\Http\Controllers\api\cuti_controller::class, 'getAllCuti']);
    Route::post('/cuti/pengajuan', [App\Http\Controllers\api\cuti_controller::class, 'getPengajuanCuti']);
    Route::post('/cuti/create', [App\Http\Controllers\api\cuti_controller::class, 'create_cuti']);
    Route::post('/cuti/update', [App\Http\Controllers\api\cuti_controller::class, 'update_cuti']);
    Route::post('/lembur/all', [App\Http\Controllers\api\lembur_controller::class, 'getAllLembur']);
    Route::post('/lembur/pengajuan', [App\Http\Controllers\api\lembur_controller::class, 'getPengajuanLembur']);
    Route::post('/lembur/create', [App\Http\Controllers\api\lembur_controller::class, 'create_lembur']);
    Route::post('/lembur/update', [App\Http\Controllers\api\lembur_controller::class, 'update_lembur']);
    Route::post('/absensi/masuk', [App\Http\Controllers\api\absensi_controller::class, 'clockIn']);
    Route::post('/absensi/keluar', [App\Http\Controllers\api\absensi_controller::class, 'clockOut']);
    Route::get('/absensi/aktif', [App\Http\Controllers\api\absensi_controller::class, 'cekAbsensiAktif']);
    Route::post('/absensi/ringkasan', [App\Http\Controllers\api\absensi_controller::class, 'getRingkasanKehadiran']);
    Route::get('/kategoriCuti/all/detail', [App\Http\Controllers\api\kategoriCuti_controller::class, 'getAllKetegoriDetail']);
    Route::get('/user/divisi', [App\Http\Controllers\api\user_controller::class, 'getStaffDivisi']);
    Route::get('/user/all', [App\Http\Controllers\api\user_controller::class, 'getUserAll']);
    Route::get('/user/pending', [App\Http\Controllers\api\user_controller::class, 'getUserPending']);
    Route::post('/update/profile', [App\Http\Controllers\api\user_controller::class, 'updateProfile']);
    Route::post('/update/password', [App\Http\Controllers\api\user_controller::class, 'updatePassword']);
    Route::post('/resign/all', [App\Http\Controllers\api\resign_controller::class, 'getAllResign']);
    Route::post('/resign/create', [App\Http\Controllers\api\resign_controller::class, 'create_resign']);
    Route::post('/resign/update', [App\Http\Controllers\api\resign_controller::class, 'update_resign']);
    Route::post('/job/all', [App\Http\Controllers\api\job_controller::class, 'getAllJob']);
    Route::post('/job/create', [App\Http\Controllers\api\job_controller::class, 'create_job']);
    Route::post('/job/update', [App\Http\Controllers\api\job_controller::class, 'update_job']);
    Route::get('/kontrak/all', [App\Http\Controllers\api\kontrak_controller::class, 'getAllKontrak']);
    Route::post('/kontrak/update', [App\Http\Controllers\api\kontrak_controller::class, 'update_kontrak']);
    Route::post('/feedback/create', [App\Http\Controllers\api\feedback_controller::class, 'create_feedback']);
    Route::post('/pinjaman/create', [App\Http\Controllers\api\pinjaman_controller::class, 'create_pinjaman']);
    Route::post('/pinjaman/update', [App\Http\Controllers\api\pinjaman_controller::class, 'update_pinjaman']);
    Route::post('/pinjaman/list', [App\Http\Controllers\api\pinjaman_controller::class, 'list_pinjaman']);
    Route::post('/pinjaman/list/staff', [App\Http\Controllers\api\pinjaman_controller::class, 'list_pinjaman_perStaff']);
    Route::post('/pinjaman/bayar', [App\Http\Controllers\api\pinjaman_controller::class, 'bayar_pinjaman']);
    Route::post('/penundaan/add', [App\Http\Controllers\api\pinjaman_controller::class, 'create_penundaan']);
    Route::post('/penundaan/update', [App\Http\Controllers\api\pinjaman_controller::class, 'update_penundaan']);
    Route::post('/penundaan/list', [App\Http\Controllers\api\pinjaman_controller::class, 'list_penundaan']);
    Route::post('/penundaan/list/staff', [App\Http\Controllers\api\pinjaman_controller::class, 'list_penundaan_perStaff']);
    Route::post('/ambil/notif', [App\Http\Controllers\api\notifikasi_controller::class, 'getAllNotif']);
    Route::post('/read/notif', [App\Http\Controllers\api\notifikasi_controller::class, 'readNotif']);
    Route::post('/slip_gaji/all', [App\Http\Controllers\api\gaji_controller::class, 'getSlipGaji']);
    Route::post('/slip_gaji/update', [App\Http\Controllers\api\gaji_controller::class, 'update_slip_gaji']);
    Route::post('/penilaian_karyawan/all', [App\Http\Controllers\api\penilaian_controller::class, 'getPenilaianKaryawan']);
    Route::post('/penilaian_karyawan/update', [App\Http\Controllers\api\penilaian_controller::class, 'update_penilaian_karyawan']);
    Route::post('/send/notif', [App\Http\Controllers\Web\UserController::class, 'sendNotification']);
    Route::post('/agenda/create', [App\Http\Controllers\api\agenda_controller::class, 'create_agenda']);
    Route::post('/agenda', [App\Http\Controllers\api\agenda_controller::class, 'getAgenda']);
    Route::post('/biaya', [App\Http\Controllers\api\biaya_controller::class, 'getAllBiaya']);
    Route::post('/biaya/pengajuan', [App\Http\Controllers\api\biaya_controller::class, 'getPengajuanBiaya']);
    Route::post('/biaya/create', [App\Http\Controllers\api\biaya_controller::class, 'createBiaya']);
    Route::post('/biaya/update', [App\Http\Controllers\api\biaya_controller::class, 'updateBiaya']);
    Route::post('/customer', [App\Http\Controllers\api\customer_controller::class, 'getAllCustomer']);
    Route::post('/customer/create', [App\Http\Controllers\api\customer_controller::class, 'createCustomer']);
    Route::post('/customer/update', [App\Http\Controllers\api\customer_controller::class, 'updateCustomer']);
    Route::post('/kunjungan', [App\Http\Controllers\api\kunjungan_controller::class, 'getAllKunjungan']);
    Route::post('/kunjungan/create', [App\Http\Controllers\api\kunjungan_controller::class, 'createKunjungan']);
    Route::post('/kunjungan/pengajuan', [App\Http\Controllers\api\kunjungan_controller::class, 'getPengajuanKunjungan']);
    Route::post('/travel_itenary', [App\Http\Controllers\api\travel_itenary_controller::class, 'getAllTravelItenary']);
    Route::post('/travel_itenary/create', [App\Http\Controllers\api\travel_itenary_controller::class, 'createrTravelItenary']);
    Route::post('/travel_itenary/pengajuan', [App\Http\Controllers\api\travel_itenary_controller::class, 'getPengajuanTravelItenary']);
    Route::post('/travel_itenary/update', [App\Http\Controllers\api\travel_itenary_controller::class, 'updateTravelItenary']);
});
