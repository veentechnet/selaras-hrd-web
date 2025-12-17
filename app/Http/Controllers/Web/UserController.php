<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

use App\Models\absensi;
use App\Models\jabatan;
use App\Models\divisi;
use App\Models\User;
use App\Models\lembur;
use App\Models\IzinKategori;
use App\Models\izin;
use App\Models\CutiKategori;
use App\Models\cuti;
use App\Models\shift;
use App\Models\jadwal;
use App\Models\area;
use App\Models\jenis_kontrak;
use App\Models\detail_user;
use App\Models\feedback;
use App\Models\resign;
use App\Models\Karir;
use App\Models\DaftarPelamar;
use App\Models\kontrak;
use App\Models\gaji;
use App\Models\notifikasi;
use App\Models\penilaian;
use App\Models\pinjaman;
use App\Models\role;
use App\Models\Demosi;
use App\Models\Agenda;

use App\Exports\DashboardExport;
use App\Exports\ShiftExport;
use App\Exports\OvertimeExport;
use App\Exports\IzinExport;
use App\Exports\CutiExport;
use App\Exports\KehadiranAplikasiExport;
use App\Exports\KehadiranAplikasiDetailExport;
use App\Exports\KehadiranChecklogExport;
use App\Exports\KehadiranChecklogDetailExport;
use App\Exports\KehadiranResumeExport;
use App\Exports\KehadiranResumeDetailExport;
use App\Exports\FeedbackExport;
use App\Exports\ResignExport;
use App\Exports\SlipGajiExport;

use Auth;
use Excel;
use Validator;
use Storage;

class UserController extends Controller
{
    private function convertTimeTo24Hour($hours, $minutes, $meridiem)
    {
        $hours = sprintf('%02d',(int) $hours);
        $minutes = sprintf('%02d',(int) $minutes);
        $meridiem = (strtolower($meridiem)=='AM') ? 'AM' : 'PM';

        return date('H:i:s', strtotime("{$hours}:{$minutes}:00 {$meridiem}"));
    }

    private function getTime($time)
    {
        $chooseTime = explode(':', $time);
        $chooseConvert = explode(' ', $chooseTime[1]);
        $chooseHour = $chooseTime[0];
        $chooseMinute = $chooseConvert[0];
        $chooseMeridiem = $chooseConvert[1];

        return $this->convertTimeTo24Hour($chooseHour, $chooseMinute, $chooseMeridiem);
    }

    private function getJabatan()
    {
        return jabatan::all(['id', 'nama']);
    }

    private function getDivisi()
    {
        return divisi::all(['id', 'nama']);
    }

    private function getUser()
    {
        return User::where('id', '!=', Auth::user()->id)->where('status_persetujuan', 1)->get(['id', 'nama']);
    }

    public function dashboardAdmin($month = 'today')
    {
        $shift = absensi::where('id_user', Auth::user()->id)->whereDate('created_at', date('Y-m-d'))->first(['clock_in', 'clock_out']);
        $careers = Karir::orderBy('created_at', 'desc')->limit(5)->get();

        if ($month != 'today') {
            $absen = absensi::whereMonth('created_at', $month)->whereYear('created_at', date('Y'))->get();
            $lembur = lembur::whereMonth('created_at', $month)->whereYear('created_at', date('Y'))->get();
            $demosi = demosi::whereMonth('created_at', $month)->whereYear('created_at', date('Y'))->get();
            $resign = resign::whereMonth('created_at', $month)->whereYear('created_at', date('Y'))->get();
            $kontrak = kontrak::whereMonth('created_at', $month)->whereYear('created_at', date('Y'))->get();
            $feedback = feedback::whereMonth('created_at', $month)->whereYear('created_at', date('Y'))->get();
            $cuti = cuti::whereMonth('created_at', $month)->whereYear('created_at', date('Y'))->get();
            $totalLoan = pinjaman::where('status', 1)->where('acc_hrd', 1)->where('acc_direksi', 1)->whereMonth('created_at', $month)->whereYear('created_at', date('Y'))->sum('jumlah_pinjaman');
            $lambat = absensi::where('kategori', 'Kurang')->whereMonth('created_at', $month)->whereYear('created_at', date('Y'))->get();
        } else {
            $month = date('m');
            $absen = absensi::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->get();
            $lembur = lembur::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->get();
            $demosi = demosi::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->get();
            $resign = resign::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->get();
            $kontrak = kontrak::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->get();
            $feedback = feedback::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->get();
            $cuti = cuti::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->get();
            $totalLoan = pinjaman::where('status', 1)->where('acc_hrd', 1)->where('acc_direksi', 1)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('jumlah_pinjaman');
            $lambat = absensi::where('kategori', 'Kurang')->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->get();
        }

        $totalCuti = count($cuti);
        $totalLembur = count($lembur);
        $totalLambat = count($lambat);
        $totalEmp = count(User::all());
        $totalArea = count(area::all());
        $totalApplicant = count(DaftarPelamar::all());

        $sangatBaik = $baik = $cukup = $kurang = 0;

        foreach ($absen as $key => $value) {
            if ($value->kategori == 'Sangat Baik') {
                $sangatBaik++;
            } elseif ($value->kategori == 'Baik') {
                $baik++;
            } elseif ($value->kategori == 'Cukup') {
                $cukup++;
            } elseif ($value->kategori == 'Kurang') {
                $kurang++;
            }
        }

        $dataPersen['sangat_baik'] = count($absen) > 0 ? ($sangatBaik/count($absen))*100 : 0;
        $dataPersen['baik'] = count($absen) > 0 ? ($baik/count($absen))*100 : 0;
        $dataPersen['cukup'] = count($absen) > 0 ? ($cukup/count($absen))*100 : 0;
        $dataPersen['kurang'] = count($absen) > 0 ? ($kurang/count($absen))*100 : 0;

        return view('admin.dashboard', compact('shift', 'dataPersen', 'month', 'totalCuti', 'totalLembur', 'totalLambat', 'totalEmp', 'totalLoan', 'careers', 'totalApplicant', 'totalArea', 'demosi', 'resign', 'kontrak', 'feedback'));
    }

    public function dashboard($month = 'today')
    {
        $shift = absensi::where('id_user', Auth::user()->id)->whereDate('created_at', date('Y-m-d'))->first(['clock_in', 'clock_out', 'kategori','url_image_in','url_image_out']);
        $jumlah = 0;
        if($shift!=null){
            $jumlah = 1;  
            if($shift->url_image_in!=null){
                $shift->url_image_in = Auth::user()->id.'/'.'absensi_login/'.$shift->url_image_in;
            }
            if($shift->url_image_out!=null){
                $shift->url_image_out = Auth::user()->id.'/'.'absensi_logout/'.$shift->url_image_out;
            }
        }

        if ($month != 'today') {
            $absen = absensi::where('id_user', Auth::user()->id)->whereMonth('created_at', $month)->whereYear('created_at', date('Y'))->get();
        } else {
            $month = date('m');
            $absen = absensi::where('id_user', Auth::user()->id)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->get();
        }

        $sangatBaik = $baik = $cukup = $kurang = 0;

        foreach ($absen as $key => $value) {
            if ($value->kategori == 'Sangat Baik') {
                $sangatBaik++;
            } elseif ($value->kategori == 'Baik') {
                $baik++;
            } elseif ($value->kategori == 'Cukup') {
                $cukup++;
            } elseif ($value->kategori == 'Kurang') {
                $kurang++;
            }
        }

        $dataPersen['sangat_baik'] = count($absen) > 0 ? ($sangatBaik/count($absen))*100 : 0;
        $dataPersen['baik'] = count($absen) > 0 ? ($baik/count($absen))*100 : 0;
        $dataPersen['cukup'] = count($absen) > 0 ? ($cukup/count($absen))*100 : 0;
        $dataPersen['kurang'] = count($absen) > 0 ? ($kurang/count($absen))*100 : 0;

        return view('admin.dashboard-employee', compact('shift', 'dataPersen', 'month'));
    }

    public function exportDashboard($month = 'today')
    {
        return (new DashboardExport($month))->download('Dashboard - PT Selaras Husada.xlsx');
    }

    public function dailyShift($date = 'today', $to = 'today', $position = 'all')
    {
        if ($date != 'today') {
            if (Auth::user()->role_web == 3) {
                $shift = absensi::where('id_user', Auth::user()->id)->whereBetween('created_at', [date('Y-m-d', strtotime($date)), date('Y-m-d', strtotime($to.' + 1 days'))])->get();
            } else {
                $shift = absensi::whereBetween('created_at', [date('Y-m-d', strtotime($date)), date('Y-m-d', strtotime($to.' + 1 days'))])->get();
            }
        } else {
            if (Auth::user()->role_web == 3) {
                $shift = absensi::where('id_user', Auth::user()->id)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
            } else {
                $shift = absensi::whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
            }
        }

        $jumlah = 0;
        if($shift!=null){
            $jumlah = count($shift);
        }
        for($i=0;$i<$jumlah;$i++){
            if($shift[$i]['url_image_in']!=null){
                $shift[$i]['url_image_in'] = $shift[$i]['id_user'].'/'.'absensi_login/'.$shift[$i]['url_image_in'];
            }
            if($shift[$i]['url_image_out']!=null){
                $shift[$i]['url_image_out'] = $shift[$i]['id_user'].'/'.'absensi_logout/'.$shift[$i]['url_image_out'];
            }
        }

        $jabatan = $this->getJabatan();

        return view('admin.kehadiran-harian', compact('shift', 'jabatan', 'date', 'position', 'to'));
    }

    public function exportDailyShift($date = 'today', $to = 'today', $position = 'all')
    {
        return (new ShiftExport($date, $to, $position))->download('Kehadiran Harian - PT Selaras Husada.xlsx');
    }

    public function overtime($date = 'today', $to = 'today', $position = 'all')
    {
        if ($date != 'today') {
            $overtime = lembur::where('id_user', Auth::user()->id)->whereBetween('created_at', [date('Y-m-d', strtotime($date)), date('Y-m-d', strtotime($to.' + 1 days'))])->get();
        } else {
            $overtime = lembur::where('id_user', Auth::user()->id)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
        }

        $jabatan = $this->getJabatan();

        return view('admin.lembur-pengajuan', compact('overtime', 'jabatan', 'date', 'position', 'to'));
    }

    public function overtimeSubmission()
    {
        $users = $this->getUser();

        return view('admin.lembur-pengajuan-form', compact('users'));
    }

    public function overtimeAgreement($date = 'today', $to = 'today', $position = 'all')
    {
        if ($date != 'today') {
            $overtime = lembur::whereBetween('created_at', [date('Y-m-d', strtotime($date)), date('Y-m-d', strtotime($to.' + 1 days'))])->get();
        } else {
            $overtime = lembur::whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
        }

        $jabatan = $this->getJabatan();

        return view('admin.lembur', compact('overtime', 'jabatan', 'date', 'position', 'to'));
    }

    public function overtimeSubmit(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'tanggal_form' => 'required',
            'penanggung_jawab' => 'required',
            'mulai_jam' => 'required',
            'sampai_jam' => 'required',
            'catatan' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        try {
            lembur::create([
                'id_user' => Auth::user()->id,
                'tgl' => date('Y-m-d H:i:s', strtotime($request->tanggal_form)),
                'jam_mulai' => $this->getTime($request->mulai_jam),
                'jam_akhir' => $this->getTime($request->sampai_jam),
                'catatan' => htmlspecialchars(trim($request->catatan)),
                'deskripsi' => htmlspecialchars(trim($request->deskripsi)),
                'status' => 0,
                'penanggung_jawab' => $request->penanggung_jawab
            ]);

            $request->session()->flash('success-submit', 'Pengajuan Lembur Berhasil Dikirim!');

            return redirect('pengajuan-lembur');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Pengajuan Lembur Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function overtimeCanceled(Request $request, $overtimeID)
    {
        $validator = Validator::make($request->all(),[
            'user_id' => 'required',
            'status' => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        try {
            lembur::where('id', $overtimeID)->where('id_user', $request->user_id)->update([
                'status' => $request->status,
                'alasan_ditolak' => $request->description
            ]);

            $request->session()->flash('success-submit', 'Penolakan Lembur Berhasil Dikirim!');

            return redirect('lembur');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Penolakan Lembur Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function overtimeUpdateStatus($overtimeID, $status, $userId)
    {
        try {
            lembur::where('id', $overtimeID)->where('id_user', $userId)->update(['status' => $status]);

            return redirect()->back();
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function exportOvetimeSubmission($date = 'today', $to = 'today', $position = 'all', $mode = 'private')
    {
        return (new OvertimeExport($date, $to, $position, $mode))->download('Pengajuan Lembur - PT Selaras Husada.xlsx');
    }

    public function permission($date = 'today', $category = 'all')
    {
        if ($date != 'today') {
            $permission = izin::where('id_user', Auth::user()->id)->whereDate('created_at', date('Y-m-d', strtotime($date)))->get();
        } else {
            $permission = izin::where('id_user', Auth::user()->id)->whereDate('created_at', date('Y-m-d'))->get();
        }

        $jabatan = $this->getJabatan();
        $categories = IzinKategori::all(['id', 'nama']);

        return view('admin.pengajuan-izin', compact('permission', 'jabatan', 'date', 'category', 'categories'));
    }

    public function permissionSubmission()
    {
        $categories = IzinKategori::all(['id', 'nama']);
        $users = $this->getUser();

        return view('admin.pengajuan-izin-form', compact('categories', 'users'));
    }

    public function permissionSubmit(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'tanggal_form' => 'required',
            'penanggung_jawab' => 'required',
            'lama_izin' => 'required',
            'kategori' => 'required',
            'alasan' => 'required',
            'lampiran' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        try {
            $file = $request->file('lampiran');
            $file_name = date('YmdHis').'.'.$request->file('lampiran')->getClientOriginalExtension();

            izin::create([
                'id_user' => Auth::user()->id,
                'tgl_mulai' => date('Y-m-d H:i:s', strtotime($request->tanggal_form)),
                'lama_izin' => $request->lama_izin,
                'alasan_izin' => $request->alasan,
                'url_lampiran' => $file_name,
                'status_izin' => 0,
                'penanggung_jawab' => $request->penanggung_jawab,
                'id_kategori_izin' => $request->kategori,
                'acc_direksi' => 0,
                'acc_hrd' => 0
            ]);

            $file->move(Auth::user()->id.'/izin',$file_name);

            $request->session()->flash('success-submit', 'Pengajuan Izin Berhasil Dikirim!');

            return redirect('pengajuan-izin');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Pengajuan Izin Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function permissionCanceled(Request $request, $permissionID)
    {
        $validator = Validator::make($request->all(),[
            'user_id' => 'required',
            'status' => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        try {
            izin::where('id', $permissionID)->where('id_user', $request->user_id)->update([
                'status_izin' => $request->status,
                'alasan_ditolak' => $request->description,
                'acc_direksi' => 0,
                'acc_hrd' => 0
            ]);

            $request->session()->flash('success-submit', 'Penolakan Izin Berhasil Dikirim!');

            return redirect('persetujuan-izin');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Penolakan Izin Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function permissionUpdateStatus($permissionID, $status, $userId)
    {
        try {
            if ($status == 3) {
                if (Auth::user()->role_web == 1) {
                    izin::where('id', $permissionID)->where('id_user', $userId)->update(['status_izin' => $status, 'acc_direksi' => 1]);
                } elseif (Auth::user()->role_web == 2 || Auth::user()->role_web == 4) {
                    izin::where('id', $permissionID)->where('id_user', $userId)->update(['status_izin' => $status, 'acc_hrd' => 1]);
                }
            } else {
                izin::where('id', $permissionID)->where('id_user', $userId)->update(['status_izin' => $status]);
            }

            return redirect()->back();
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function permissionDownloadFile(Request $request, $permissionID, $userId)
    {
        try {
            $izin = izin::where('id', $permissionID)->where('id_user', $userId)->first(['url_lampiran']);
            return Storage::download($izin->url_lampiran);
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Gagal Download Lampiran');

            return redirect()->back();
        }
    }

    public function permissionAgreement($date = 'today', $category = 'all')
    {
        if ($date != 'today') {
            $permission = izin::whereDate('created_at', date('Y-m-d', strtotime($date)))->get();
        } else {
            $permission = izin::whereDate('created_at', date('Y-m-d'))->get();
        }

        $jabatan = $this->getJabatan();
        $categories = IzinKategori::all(['id', 'nama']);

        return view('admin.persetujuan-izin', compact('permission', 'jabatan', 'date', 'category', 'categories'));
    }

    public function exportPermissionSubmission($date = 'today', $category = 'all', $mode = 'private')
    {
        return (new IzinExport($date, $category, $mode))->download('Pengajuan Izin - PT Selaras Husada.xlsx');
    }

    public function leave($date = 'today', $to = 'today', $category = 'all')
    {
        if ($date != 'today') {
            $leave = cuti::where('id_user', Auth::user()->id)->whereBetween('created_at', [date('Y-m-d', strtotime($date)), date('Y-m-d', strtotime($to.' + 1 days'))])->get();
        } else {
            $leave = cuti::where('id_user', Auth::user()->id)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
        }
        
        $used = cuti::where('id_user', Auth::user()->id)->whereYear('created_at', date('Y'))->where('id_kategori_cuti', 3)->where('status', 3)->sum('lama_cuti');

        $jabatan = $this->getJabatan();
        $categories = CutiKategori::all(['id', 'nama']);

        return view('admin.cuti-pengajuan', compact('leave', 'jabatan', 'date', 'category', 'categories', 'used', 'to'));
    }

    public function leaveSubmission()
    {
        $categories = CutiKategori::all();
        $users = $this->getUser();
        $totalPaidLeave = $leaveCount = [];
        foreach ($categories as $key => $category) {
            if ($categoryUser = cuti::whereYear('created_at', date('Y'))->where('id_user', Auth::user()->id)->where('id_kategori_cuti', $category->id)->where('acc_hrd', 1)->where('acc_direksi', 1)->sum('lama_cuti')) {
                $totalPaidLeave[$category->id] = isset($category->jatah_cuti) ? $category->nama.': '.intval($category->jatah_cuti) - $categoryUser.' Hari' : $category->nama.': Tanpa Limit';
            } else {
                $totalPaidLeave[$category->id] = isset($category->jatah_cuti) ? $category->nama.': '.intval($category->jatah_cuti).' Hari' : $category->nama.': Tanpa Limit';
            }
        }

        return view('admin.cuti-pengajuan-form', compact('categories', 'users', 'totalPaidLeave'));
    }

    public function leaveSubmit(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'tanggal_form' => 'required',
            // 'penanggung_jawab' => 'required',
            'lama_cuti' => 'required',
            'kategori' => 'required',
            // 'catatan' => 'required',
            // 'pengganti' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        try {
            $leaveCategory = CutiKategori::find($request->kategori);
            if (isset($leaveCategory->jatah_cuti)) {
                if ($request->lama_cuti > $leaveCategory->jatah_cuti) {
                    $request->session()->flash('failure-submit', 'Pengajuan Cuti Gagal Dikirim! Jatah Cuti tidak mencukupi');

                    return redirect()->back();
                } else {
                    $categoryUser = cuti::whereYear('created_at', date('Y'))->where('id_user', Auth::user()->id)->where('id_kategori_cuti', $leaveCategory->id)->where('acc_hrd', 1)->where('acc_direksi', 1)->sum('lama_cuti');

                    $leaveRemain = $leaveCategory->jatah_cuti - $categoryUser;
                    if ($request->lama_cuti > $leaveRemain) {
                        $request->session()->flash('failure-submit', 'Pengajuan Cuti Gagal Dikirim! Jatah Cuti tidak mencukupi');
    
                        return redirect()->back();
                    }
                }
            }

            if ($request->kategori == 4) {
                if ($request->file('lampiran') == NULL) {
                    $request->session()->flash('failure-submit', 'Pengajuan Cuti Gagal Dikirim! Wajib menyertakan Lampiran!');
    
                    return redirect()->back();
                }
            }

            if ($request->file('lampiran') != NULL) {
                $file = $request->file('lampiran');
                $file_name = date('YmdHis').'.'.$request->file('lampiran')->getClientOriginalExtension();
                $file->move(Auth::user()->id.'/cuti',$file_name);
            }

            cuti::create([
                'id_user' => Auth::user()->id,
                'tanggal_mulai' => date('Y-m-d H:i:s', strtotime($request->tanggal_form)),
                'lama_cuti' => $request->lama_cuti,
                'catatan' => isset($request->catatan) ? $request->catatan : NULL,
                'id_user_pengganti' => isset($request->pengganti) ? $request->pengganti : NULL,
                'status' => 0,
                // 'penanggung_jawab_id' => $request->penanggung_jawab,
                'id_kategori_cuti' => $request->kategori,
                'acc_direksi' => 0,
                'acc_hrd' => 0,
                'url_lampiran' => $request->file('lampiran') != NULL ? $file_name : NULL,
            ]);

            $request->session()->flash('success-submit', 'Pengajuan Cuti Berhasil Dikirim!');

            return redirect('pengajuan-cuti');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Pengajuan Cuti Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function leaveCanceled(Request $request, $leaveID)
    {
        $validator = Validator::make($request->all(),[
            'user_id' => 'required',
            'status' => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        try {
            cuti::where('id', $leaveID)->where('id_user', $request->user_id)->update([
                'status' => $request->status,
                'alasan_ditolak' => $request->description,
                'acc_direksi' => 0,
                'acc_hrd' => 0
            ]);

            $request->session()->flash('success-submit', 'Penolakan Cuti Berhasil Dikirim!');

            return redirect('cuti');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Penolakan Cuti Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function leaveUpdateStatus($leaveID, $status, $userId)
    {
        try {
            if ($status == 3) {
                if (Auth::user()->role_web == 1) {
                    cuti::where('id', $leaveID)->where('id_user', $userId)->update(['status' => $status, 'acc_direksi' => 1]);
                } elseif (Auth::user()->role_web == 2 || Auth::user()->role_web == 4) {
                    cuti::where('id', $leaveID)->where('id_user', $userId)->update(['status' => $status, 'acc_hrd' => 1]);
                }
            } else {
                cuti::where('id', $leaveID)->where('id_user', $userId)->update(['status' => $status]);
            }

            return redirect()->back();
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function exportLeaveSubmission($date = 'today', $to = 'today', $category = 'all', $mode = 'private')
    {
        return (new CutiExport($date, $to, $category, $mode))->download('Pengajuan Cuti - PT Selaras Husada.xlsx');
    }

    public function leaveAgreement($date = 'today', $to = 'today', $category = 'all')
    {
        if ($date != 'today') {
            $leave = cuti::whereBetween('created_at', [date('Y-m-d', strtotime($date)), date('Y-m-d', strtotime($to.' + 1 days'))])->get();
        } else {
            $leave = cuti::whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
        }

        $jabatan = $this->getJabatan();
        $categories = CutiKategori::all(['id', 'nama']);

        return view('admin.cuti', compact('leave', 'jabatan', 'date', 'category', 'categories', 'to'));
    }

    public function employeeAgreement()
    {
        $jadwals = jadwal::all();
        $areas = area::all();
        $roles = role::all();
        $kontraks = jenis_kontrak::all();
        $users = User::orderBy('status_persetujuan', 'asc')->get();

        return view('admin.user-new', compact('areas', 'jadwals', 'kontraks', 'users','roles'));
    }

    public function addEmployeeAgreement(Request $request, $userID)
    {
        $validator = Validator::make($request->all(),[
            'jenis_kontrak' => 'required',
            'area' => 'required',
            'jadwal' => 'required',
            'lama_kontrak' => 'required',
            'gaji_pokok' => 'required',
            'no_rek' => 'required',
            'nip' => 'required',
            'nik' => 'required',
            'npwp' => 'required',
            'nama_rek' => 'required',
            'role_web' => 'required',
            'role_aplikasi' => 'required',
            'tanggal_aktif' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Persetujuan Karyawan Gagal Dikirim! Terdapat Form yang belum di lengkapi');

            return redirect()->back()->withErrors($validator);
        }

        try {
            detail_user::create([
                'id_user' => $userID,
                'id_kontrak' => $request->jenis_kontrak,
                'lama_kontrak' => $request->lama_kontrak,
                'id_area' => $request->area,
                'gaji_pokok' => $request->gaji_pokok,
                'tgl_aktif' => date('Y-m-d H:i:s', strtotime($request->tanggal_aktif)),
                'no_rekening' => $request->no_rek,
                'nama_rekening' => $request->nama_rek,
                'nip' => $request->nip,
                'nik' => $request->nik,
                'npwp' => $request->npwp,
                'id_jadwal' => $request->jadwal
            ]);

            User::where('id', $userID)->update([
                'status_persetujuan' => 1,
                'jatah_cuti' => 12,
                'role_web' => $request->role_web,
                'role_aplikasi' => $request->role_aplikasi,
            ]);

            $request->session()->flash('success-submit', 'Persetujuan Karyawan Berhasil Dikirim!');

            return redirect()->back();
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Persetujuan Karyawan Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function setShift()
    {
        $shift = shift::all(['id', 'nama']);
        $jadwals = jadwal::all();

        return view('admin.pengaturan', compact('shift', 'jadwals'));
    }

    public function addShift(Request $request)
    {
        try {
            $input_senin = $request->input('mulai-senin');
            $input_selasa = $request->input('mulai-selasa');
            $input_rabu = $request->input('mulai-rabu');
            $input_kamis = $request->input('mulai-kamis');
            $input_jumat = $request->input('mulai-jumat');
            $input_sabtu = $request->input('mulai-sabtu');
            $input_minggu = $request->input('mulai-minggu');

            $output_senin = $request->input('sampai-senin');
            $output_selasa = $request->input('sampai-selasa');
            $output_rabu = $request->input('sampai-rabu');
            $output_kamis = $request->input('sampai-kamis');
            $output_jumat = $request->input('sampai-jumat');
            $output_sabtu = $request->input('sampai-sabtu');
            $output_minggu = $request->input('sampai-minggu');

            $in_senin = ($request->has('select-senin') && isset($input_senin)) ? $this->getTime($input_senin) : NULL;
            $in_selasa = ($request->has('select-selasa') && isset($input_selasa)) ? $this->getTime($input_selasa) : NULL;
            $in_rabu = ($request->has('select-rabu') && isset($input_rabu)) ? $this->getTime($input_rabu) : NULL;
            $in_kamis = ($request->has('select-kamis') && isset($input_kamis)) ? $this->getTime($input_kamis) : NULL;
            $in_jumat = ($request->has('select-jumat') && isset($input_jumat)) ? $this->getTime($input_jumat) : NULL;
            $in_sabtu = ($request->has('select-sabtu') && isset($input_sabtu)) ? $this->getTime($input_sabtu) : NULL;
            $in_minggu = ($request->has('select-minggu') && isset($input_minggu)) ? $this->getTime($input_minggu) : NULL;

            $out_senin = ($request->has('select-senin') && isset($output_senin)) ? $this->getTime($output_senin) : NULL;
            $out_selasa = ($request->has('select-selasa') && isset($output_selasa)) ? $this->getTime($output_selasa) : NULL;
            $out_rabu = ($request->has('select-rabu') && isset($output_rabu)) ? $this->getTime($output_rabu) : NULL;
            $out_kamis = ($request->has('select-kamis') && isset($output_kamis)) ? $this->getTime($output_kamis) : NULL;
            $out_jumat = ($request->has('select-jumat') && isset($output_jumat)) ? $this->getTime($output_jumat) : NULL;
            $out_sabtu = ($request->has('select-sabtu') && isset($output_sabtu)) ? $this->getTime($output_sabtu) : NULL;
            $out_minggu = ($request->has('select-minggu') && isset($output_minggu)) ? $this->getTime($output_minggu) : NULL;

            jadwal::create([
                'id_shift' => $request->nama,
                'senin_clock_in' => $in_senin,
                'selasa_clock_in' => $in_selasa,
                'rabu_clock_in' => $in_rabu,
                'kamis_clock_in' => $in_kamis,
                'jumat_clock_in' => $in_jumat,
                'sabtu_clock_in' => $in_sabtu,
                'minggu_clock_in' => $in_minggu,
                'senin_clock_out' => $out_senin,
                'selasa_clock_out' => $out_selasa,
                'rabu_clock_out' => $out_rabu,
                'kamis_clock_out' => $out_kamis,
                'jumat_clock_out' => $out_jumat,
                'sabtu_clock_out' => $out_sabtu,
                'minggu_clock_out' => $out_minggu,
            ]);

            $request->session()->flash('success-submit', 'Berhasil menambah Jadwal Shift!');

            return redirect('pengaturan');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Gagal menambah Jadwal Shift!');

            return redirect()->back();
        }
    }

    public function editShift(Request $request, $shiftID)
    {
        try {
            $input_senin = $request->input('mulai-senin');
            $input_selasa = $request->input('mulai-selasa');
            $input_rabu = $request->input('mulai-rabu');
            $input_kamis = $request->input('mulai-kamis');
            $input_jumat = $request->input('mulai-jumat');
            $input_sabtu = $request->input('mulai-sabtu');
            $input_minggu = $request->input('mulai-minggu');

            $output_senin = $request->input('sampai-senin');
            $output_selasa = $request->input('sampai-selasa');
            $output_rabu = $request->input('sampai-rabu');
            $output_kamis = $request->input('sampai-kamis');
            $output_jumat = $request->input('sampai-jumat');
            $output_sabtu = $request->input('sampai-sabtu');
            $output_minggu = $request->input('sampai-minggu');

            $in_senin = ($request->has('select-senin') && isset($input_senin)) ? $this->getTime($input_senin) : NULL;
            $in_selasa = ($request->has('select-selasa') && isset($input_selasa)) ? $this->getTime($input_selasa) : NULL;
            $in_rabu = ($request->has('select-rabu') && isset($input_rabu)) ? $this->getTime($input_rabu) : NULL;
            $in_kamis = ($request->has('select-kamis') && isset($input_kamis)) ? $this->getTime($input_kamis) : NULL;
            $in_jumat = ($request->has('select-jumat') && isset($input_jumat)) ? $this->getTime($input_jumat) : NULL;
            $in_sabtu = ($request->has('select-sabtu') && isset($input_sabtu)) ? $this->getTime($input_sabtu) : NULL;
            $in_minggu = ($request->has('select-minggu') && isset($input_minggu)) ? $this->getTime($input_minggu) : NULL;

            $out_senin = ($request->has('select-senin') && isset($output_senin)) ? $this->getTime($output_senin) : NULL;
            $out_selasa = ($request->has('select-selasa') && isset($output_selasa)) ? $this->getTime($output_selasa) : NULL;
            $out_rabu = ($request->has('select-rabu') && isset($output_rabu)) ? $this->getTime($output_rabu) : NULL;
            $out_kamis = ($request->has('select-kamis') && isset($output_kamis)) ? $this->getTime($output_kamis) : NULL;
            $out_jumat = ($request->has('select-jumat') && isset($output_jumat)) ? $this->getTime($output_jumat) : NULL;
            $out_sabtu = ($request->has('select-sabtu') && isset($output_sabtu)) ? $this->getTime($output_sabtu) : NULL;
            $out_minggu = ($request->has('select-minggu') && isset($output_minggu)) ? $this->getTime($output_minggu) : NULL;

            jadwal::where('id', $shiftID)->update([
                'id_shift' => $request->nama,
                'senin_clock_in' => $in_senin,
                'selasa_clock_in' => $in_selasa,
                'rabu_clock_in' => $in_rabu,
                'kamis_clock_in' => $in_kamis,
                'jumat_clock_in' => $in_jumat,
                'sabtu_clock_in' => $in_sabtu,
                'minggu_clock_in' => $in_minggu,
                'senin_clock_out' => $out_senin,
                'selasa_clock_out' => $out_selasa,
                'rabu_clock_out' => $out_rabu,
                'kamis_clock_out' => $out_kamis,
                'jumat_clock_out' => $out_jumat,
                'sabtu_clock_out' => $out_sabtu,
                'minggu_clock_out' => $out_minggu,
            ]);

            $request->session()->flash('success-submit', 'Berhasil edit Jadwal Shift!');

            return redirect('pengaturan');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Gagal edit Jadwal Shift!');

            return redirect()->back();
        }
    }

    public function removeShift($shiftID)
    {
        try {
            jadwal::destroy($shiftID);

            return redirect('pengaturan');
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function presence($from = 'today', $to = 'today')
    {
        if ($from != 'today' && $to != 'today') {
            $users = User::with(['lembur' => function($query) use($from, $to) {
                $query->whereBetween('created_at', [date('Y-m-d', strtotime($from)), date('Y-m-d', strtotime($to.' + 1 days'))]);
            }, 'absensi' => function($query) use($from, $to) {
                $query->whereBetween('created_at', [date('Y-m-d', strtotime($from)), date('Y-m-d', strtotime($to.' + 1 days'))])->where('sumber_absensi', 1);
            }])->where('status_persetujuan', 1)->get();
        } else {
            $users = User::with(['lembur' => function($query) {
                $query->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))]);
            }, 'absensi' => function($query){
                $query->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->where('sumber_absensi', 1);
            }])->where('status_persetujuan', 1)->get();
        }

        $dataUsers = [];

        foreach ($users as $key => $value) {
            $dataUsers[$value->id]['userID'] = $value->id;
            $dataUsers[$value->id]['nama'] = $value->nama;
            if($value->url_image!=null){
                $dataUsers[$value->id]['url_image'] = $value->url_image;
            }
            $dataUsers[$value->id]['jabatan'] = $value->jabatan->nama;
            $dataUsers[$value->id]['hari_kerja'] = count($value->absensi);
            $dataUsers[$value->id]['lembur'] = count($value->lembur);
            $dataUsers[$value->id]['early'] = 0;
            $dataUsers[$value->id]['telat'] = 0;
            $dataKategori['sangat_baik'] = $dataKategori['baik'] = $dataKategori['cukup'] = $dataKategori['kurang'] = 0;
            foreach ($value->absensi as $keys => $values) {
                if ($values->kategori == 'Sangat Baik') {
                    $dataUsers[$value->id]['early']++;
                    $dataKategori['sangat_baik']++;
                } elseif ($values->kategori == 'Kurang') {
                    $dataUsers[$value->id]['telat']++;
                    $dataKategori['kurang']++;
                } elseif ($values->kategori == 'Cukup') {
                    $dataKategori['cukup']++;
                } elseif ($values->kategori == 'Baik') {
                    $dataKategori['baik']++;
                }
            }
            $dataUsers[$value->id]['kategori'] = array_search(max($dataKategori), $dataKategori);
        }

        return view('admin.kehadiran-aplikasi', compact('dataUsers', 'from', 'to'));
    }

    public function exportPresence($from = 'today', $to = 'today')
    {
        return (new KehadiranAplikasiExport($from, $to))->download('Kehadiran Aplikasi - PT Selaras Husada.xlsx');
    }

    public function presenceDetail($userID, $from = 'today', $to = 'today')
    {
        if ($from != 'today' && $to != 'today') {
            $presence = absensi::where('id_user', $userID)->whereBetween('created_at', [date('Y-m-d', strtotime($from)), date('Y-m-d', strtotime($to.' + 1 days'))])->where('sumber_absensi', 1)->get();
            $presenceValue = absensi::select('kategori')->where('id_user', $userID)->whereBetween('created_at', [date('Y-m-d', strtotime($from)), date('Y-m-d', strtotime($to.' + 1 days'))])->where('sumber_absensi', 1)->groupBy('kategori')->orderByRaw('COUNT(*) DESC')->limit(1)->get();
        } else {
            $presence = absensi::where('id_user', $userID)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->where('sumber_absensi', 1)->get();
            $presenceValue = absensi::select('kategori')->where('id_user', $userID)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->where('sumber_absensi', 1)->groupBy('kategori')->orderByRaw('COUNT(*) DESC')->limit(1)->get();
        }

        $jumlah = 0;
        if($presence!=null){
            $jumlah = count($presence);
        }
        for($i=0;$i<$jumlah;$i++){
            if($presence[$i]['url_image_in']!=null){
                $presence[$i]['url_image_in'] = Auth::user()->id.'/'.'absensi_login/'.$presence[$i]['url_image_in'];
            }
            if($presence[$i]['url_image_out']!=null){
                $presence[$i]['url_image_out'] = Auth::user()->id.'/'.'absensi_logout/'.$presence[$i]['url_image_out'];
            }
        }

        $userData = User::find($userID);

        return view('admin.kehadiran-aplikasi-detail', compact('userID', 'presence', 'from', 'to', 'userData', 'presenceValue'));
    }

    public function exportPresenceDetail($userID, $from = 'today', $to = 'today')
    {
        return (new KehadiranAplikasiDetailExport($userID, $from, $to))->download('Kehadiran Aplikasi - PT Selaras Husada.xlsx');
    }

    public function presenceChecklog($from = 'today', $to = 'today')
    {
        if ($from != 'today' && $to != 'today') {
            $users = User::with(['lembur' => function($query) use($from, $to) {
                $query->whereBetween('created_at', [date('Y-m-d', strtotime($from)), date('Y-m-d', strtotime($to.' + 1 days'))]);
            }, 'absensi' => function($query) use($from, $to) {
                $query->whereBetween('created_at', [date('Y-m-d', strtotime($from)), date('Y-m-d', strtotime($to.' + 1 days'))])->where('sumber_absensi', 0);
            }])->where('status_persetujuan', 1)->get();
        } else {
            $users = User::with(['lembur' => function($query) {
                $query->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))]);
            }, 'absensi' => function($query){
                $query->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->where('sumber_absensi', 0);
            }])->where('status_persetujuan', 1)->get();
        }

        $dataUsers = [];

        foreach ($users as $key => $value) {
            $dataUsers[$value->id]['userID'] = $value->id;
            $dataUsers[$value->id]['nama'] = $value->nama;
            $dataUsers[$value->id]['jabatan'] = $value->jabatan->nama;
            $dataUsers[$value->id]['hari_kerja'] = count($value->absensi);
            $dataUsers[$value->id]['lembur'] = count($value->lembur);
            $dataUsers[$value->id]['early'] = 0;
            $dataUsers[$value->id]['telat'] = 0;
            $dataKategori['sangat_baik'] = $dataKategori['baik'] = $dataKategori['cukup'] = $dataKategori['kurang'] = 0;
            foreach ($value->absensi as $keys => $values) {
                if ($values->kategori == 'Sangat Baik') {
                    $dataUsers[$value->id]['early']++;
                    $dataKategori['sangat_baik']++;
                } elseif ($values->kategori == 'Kurang') {
                    $dataUsers[$value->id]['telat']++;
                    $dataKategori['kurang']++;
                } elseif ($values->kategori == 'Cukup') {
                    $dataKategori['cukup']++;
                } elseif ($values->kategori == 'Baik') {
                    $dataKategori['baik']++;
                }
            }
            $dataUsers[$value->id]['kategori'] = array_search(max($dataKategori), $dataKategori);
        }

        return view('admin.kehadiran-checklog', compact('dataUsers', 'from', 'to'));
    }

    public function exportPresenceChecklog($from = 'today', $to = 'today')
    {
        return (new KehadiranChecklogExport($from, $to))->download('Kehadiran Checklog - PT Selaras Husada.xlsx');
    }

    public function presenceChecklogDetail($userID, $from = 'today', $to = 'today')
    {
        if ($from != 'today' && $to != 'today') {
            $presence = absensi::where('id_user', $userID)->whereBetween('created_at', [date('Y-m-d', strtotime($from)), date('Y-m-d', strtotime($to.' + 1 days'))])->where('sumber_absensi', 0)->get();
            $presenceValue = absensi::select('kategori')->where('id_user', $userID)->whereBetween('created_at', [date('Y-m-d', strtotime($from)), date('Y-m-d', strtotime($to.' + 1 days'))])->where('sumber_absensi', 0)->groupBy('kategori')->orderByRaw('COUNT(*) DESC')->limit(1)->get();
        } else {
            $presence = absensi::where('id_user', $userID)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->where('sumber_absensi', 0)->get();
            $presenceValue = absensi::select('kategori')->where('id_user', $userID)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->where('sumber_absensi', 0)->groupBy('kategori')->orderByRaw('COUNT(*) DESC')->limit(1)->get();
        }

        $userData = User::find($userID);

        return view('admin.kehadiran-checklog-detail', compact('userID', 'presence', 'from', 'to', 'userData', 'presenceValue'));
    }

    public function exportPresenceChecklogDetail($userID, $from = 'today', $to = 'today')
    {
        return (new KehadiranChecklogDetailExport($userID, $from, $to))->download('Kehadiran Checklog - PT Selaras Husada.xlsx');
    }

    public function presenceResume($from = 'today', $to = 'today')
    {
        if ($from != 'today' && $to != 'today') {
            $users = User::with(['lembur' => function($query) use($from, $to) {
                $query->whereBetween('created_at', [date('Y-m-d', strtotime($from)), date('Y-m-d', strtotime($to.' + 1 days'))]);
            }, 'absensi' => function($query) use($from, $to) {
                $query->whereBetween('created_at', [date('Y-m-d', strtotime($from)), date('Y-m-d', strtotime($to.' + 1 days'))]);
            }])->where('status_persetujuan', 1)->get();
        } else {
            $users = User::with(['lembur' => function($query) {
                $query->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))]);
            }, 'absensi' => function($query){
                $query->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))]);
            }])->where('status_persetujuan', 1)->get();
        }

        $dataUsers = [];

        foreach ($users as $key => $value) {
            $dataUsers[$value->id]['userID'] = $value->id;
            $dataUsers[$value->id]['nama'] = $value->nama;
            $dataUsers[$value->id]['jabatan'] = $value->jabatan->nama;
            $dataUsers[$value->id]['hari_kerja'] = count($value->absensi);
            $dataUsers[$value->id]['lembur'] = count($value->lembur);
            $dataUsers[$value->id]['early'] = 0;
            $dataUsers[$value->id]['telat'] = 0;
            $dataKategori['sangat_baik'] = $dataKategori['baik'] = $dataKategori['cukup'] = $dataKategori['kurang'] = 0;
            foreach ($value->absensi as $keys => $values) {
                if ($values->kategori == 'Sangat Baik') {
                    $dataUsers[$value->id]['early']++;
                    $dataKategori['sangat_baik']++;
                } elseif ($values->kategori == 'Kurang') {
                    $dataUsers[$value->id]['telat']++;
                    $dataKategori['kurang']++;
                } elseif ($values->kategori == 'Cukup') {
                    $dataKategori['cukup']++;
                } elseif ($values->kategori == 'Baik') {
                    $dataKategori['baik']++;
                }
            }
            $dataUsers[$value->id]['kategori'] = array_search(max($dataKategori), $dataKategori);
        }

        return view('admin.ringkasan-kehadiran', compact('dataUsers', 'from', 'to'));
    }

    public function exportPresenceResume($from = 'today', $to = 'today')
    {
        return (new KehadiranResumeExport($from, $to))->download('Ringkasan Kehadiran - PT Selaras Husada.xlsx');
    }

    public function presenceResumeDetail($userID, $from = 'today', $to = 'today')
    {
        if ($from != 'today' && $to != 'today') {
            $presence = absensi::where('id_user', $userID)->whereBetween('created_at', [date('Y-m-d', strtotime($from)), date('Y-m-d', strtotime($to.' + 1 days'))])->get();
            $presenceValue = absensi::select('kategori')->where('id_user', $userID)->whereBetween('created_at', [date('Y-m-d', strtotime($from)), date('Y-m-d', strtotime($to.' + 1 days'))])->groupBy('kategori')->orderByRaw('COUNT(*) DESC')->limit(1)->get();
        } else {
            $presence = absensi::where('id_user', $userID)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
            $presenceValue = absensi::select('kategori')->where('id_user', $userID)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->groupBy('kategori')->orderByRaw('COUNT(*) DESC')->limit(1)->get();
        }

        $userData = User::find($userID);

        return view('admin.ringkasan-kehadiran-detail', compact('userID', 'presence', 'from', 'to', 'userData', 'presenceValue'));
    }

    public function exportResumeDetail($userID, $from = 'today', $to = 'today')
    {
        return (new KehadiranResumeDetailExport($userID, $from, $to))->download('Ringkasan Kehadiran - PT Selaras Husada.xlsx');
    }

    public function feedback($date = 'today', $to = 'today')
    {
        if ($date != 'today') {
            if (Auth::user()->role_web == 3) {
                $feedback = feedback::where('id_user', Auth::user()->id)->whereBetween('created_at', [date('Y-m-d', strtotime($date)), date('Y-m-d', strtotime($to.' + 1 days'))])->get();
            } else {
                $feedback = feedback::whereBetween('created_at', [date('Y-m-d', strtotime($date)), date('Y-m-d', strtotime($to.' + 1 days'))])->get();
            }
        } else {
            if (Auth::user()->role_web == 3) {
                $feedback = feedback::where('id_user', Auth::user()->id)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
            } else {
                $feedback = feedback::whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
            }
        }

        return view('admin.feedback', compact('feedback', 'date', 'to'));
    }

    public function feedbackSubmission()
    {
        $users = $this->getDivisi();

        return view('admin.feedback-form', compact('users'));
    }

    public function sendFeedback(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'kritik' => 'required',
            'saran' => 'required',
            'ditujukan_untuk' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Gagal Mengirim Feedback! Terdapat Form yang belum di lengkapi');

            return redirect()->back()->withErrors($validator);
        }

        try {
            feedback::create([
                'id_user' => Auth::user()->id,
                'kritik' => htmlspecialchars(trim($request->kritik)),
                'saran' => htmlspecialchars(trim($request->saran)),
                'ditujukan_kepada' => $request->ditujukan_untuk
            ]);

            $request->session()->flash('success-submit', 'Berhasil Mengirim Feedback!');

            return redirect('feedback');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Gagal Mengirim Feedback! Terdapat Form yang belum di lengkapi');
        }
    }

    public function exportFeedback($date = 'today', $to = 'today',)
    {
        return (new FeedbackExport($date, $to))->download('Feedback - PT Selaras Husada.xlsx');
    }

    public function area()
    {
        $areas = area::all();

        return view('admin.area', compact('areas'));
    }

    public function areaSubmission(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'nama' => 'required',
            'alamat' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Tambah Area Gagal! Terdapat Form yang belum di lengkapi');

            return redirect()->back()->withErrors($validator);
        }

        try {
            area::create([
                'nama' => htmlspecialchars(trim($request->nama)),
                'alamat' => htmlspecialchars(trim($request->alamat)),
                'lang' => isset($request->lang) ? htmlspecialchars(trim($request->lang)) : NULL,
                'lat' => isset($request->lat) ? htmlspecialchars(trim($request->lat)) : NULL,
            ]);

            $request->session()->flash('success-submit', 'Tambah Area Berhasil!');

            return redirect()->back();
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Tambah Area Gagal!');

            return redirect()->back();
        }
    }

    public function areaUpdate(Request $request, $areaID)
    {
        $validator = Validator::make($request->all(),[
            'nama' => 'required',
            'alamat' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Tambah Area Gagal! Terdapat Form yang belum di lengkapi');

            return redirect()->back()->withErrors($validator);
        }

        try {
            area::where('id', $areaID)->update([
                'nama' => htmlspecialchars(trim($request->nama)),
                'alamat' => htmlspecialchars(trim($request->alamat)),
                'lang' => isset($request->lang) ? htmlspecialchars(trim($request->lang)) : NULL,
                'lat' => isset($request->lat) ? htmlspecialchars(trim($request->lat)) : NULL,
            ]);

            $request->session()->flash('success-submit', 'Edit Area Berhasil!');

            return redirect()->back();
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Edit Area Gagal!');

            return redirect()->back();
        }
    }

    public function areaRemove(Request $request, $areaID)
    {
        try {
            area::destroy($areaID);

            $request->session()->flash('success-submit', 'Hapus Area Berhasil!');

            return redirect()->back();
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Hapus Area Gagal!');

            return redirect()->back();
        }
    }

    public function resign($date = 'today', $to = 'today')
    {
        if ($date != 'today') {
            $resign = resign::whereBetween('created_at', [date('Y-m-d', strtotime($date)), date('Y-m-d', strtotime($to.' + 1 days'))])->get();
        } else {
            $resign = resign::whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
        }

        return view('admin.resign', compact('resign', 'date', 'to'));
    }

    public function resignSubmission()
    {
        $users = $this->getUser();

        return view('admin.resign-form', compact('users'));
    }

    public function resignSubmit(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'tanggal_gabung' => 'required',
            'nama_ganti' => 'required',
            'fasilitas_dikembalikan' => 'required',
            'alasan_mundur' => 'required',
            'lampiran' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Pengajuan Resign Gagal Dikirim!');

            return redirect()->back()->withErrors($validator);
        }

        try {
            $resign = resign::where('id_user', Auth::user()->id)->where('status', 0)->first();

            if ($resign) {
                $request->session()->flash('failure-submit', 'Pengajuan Resign Gagal Dikirim! Pengajuan Resign Sebelumnya masih pending');

                return redirect()->back();
            }

            $file = $request->file('lampiran');
            $file_name = date('YmdHis').'.'.$request->file('lampiran')->getClientOriginalExtension();

            resign::create([
                'id_user' => Auth::user()->id,
                'tgl' => date('Y-m-d H:i:s', strtotime($request->tanggal_gabung)),
                'alasan' => $request->alasan_mundur,
                'fasilitas_dikembalikan' => $request->fasilitas_dikembalikan,
                'url_surat_pengunduran' => $file_name,
                'id_pengganti' => $request->nama_ganti,
                'status' => 0,
            ]);

            $file->move(Auth::user()->id.'/resign',$file_name);

            $request->session()->flash('success-submit', 'Pengajuan Resign Berhasil Dikirim!');

            return redirect('resign');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Pengajuan Resign Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function resignCanceled(Request $request, $resignID)
    {
        $validator = Validator::make($request->all(),[
            'user_id' => 'required',
            'status' => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        try {
            resign::where('id', $resignID)->where('id_user', $request->user_id)->update([
                'status' => $request->status,
                'alasan_ditolak' => $request->description
            ]);

            $request->session()->flash('success-submit', 'Penolakan Resign Berhasil Dikirim!');

            return redirect('resign');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Penolakan Resign Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function resignUpdateStatus($resignID, $status, $userId)
    {
        try {
            resign::where('id', $resignID)->where('id_user', $userId)->update(['status' => $status]);

            return redirect()->back();
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function resignDownloadFile(Request $request, $resignID, $userId)
    {
        try {
            $resign = resign::where('id', $resignID)->where('id_user', $userId)->first(['url_surat_pengunduran']);
            return Storage::download($resign->url_surat_pengunduran);
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Gagal Download Lampiran');

            return redirect()->back();
        }
    }

    public function exportResign($date = 'today', $to = 'today')
    {
        return (new ResignExport($date, $to))->download('Resign - PT Selaras Husada.xlsx');
    }

    public function job()
    {
        $careers = Karir::all();
        $areas = area::all();
        $kontraks = jenis_kontrak::all();

        return view('admin.job', compact('careers', 'areas', 'kontraks'));
    }

    public function slipGaji($id_user)
    {
        $careers = Karir::all();
        $areas = area::all();
        $kontraks = jenis_kontrak::all();

        return view('admin.slip_gaji', compact('careers', 'areas', 'kontraks'));
    }

    public function jobEdit(Request $request, $jobID)
    {
        $career = Karir::find($jobID);

        if (!$career) {
            $request->session()->flash('failure-submit', 'Karir tidak ditemukan!');

            return redirect()->back();
        }

        $areas = area::all();
        $kontraks = jenis_kontrak::all();

        return view('admin.job-edit', compact('areas', 'kontraks', 'career'));
    }

    public function jobQrCode(Request $request, $jobID)
    {
        $career = Karir::find($jobID);

        if (!$career) {
            $request->session()->flash('failure-submit', 'Karir tidak ditemukan!');

            return redirect()->back();
        }

        return view('export.qrcode', compact('career'));
    }

    public function jobSubmission()
    {
        $areas = area::all();
        $kontraks = jenis_kontrak::all();

        return view('admin.job-form', compact('areas', 'kontraks'));
    }

    public function jobSubmit(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'area' => 'required',
            'kontrak' => 'required',
            'nama' => 'required',
            'min' => 'required',
            'maks' => 'required',
            'job_desc' => 'required',
            'job_req' => 'required',
            'lampiran' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Iklan Karir Gagal Dikirim!');

            return redirect()->back()->withErrors($validator);
        }

        try {
            $file = $request->file('lampiran');
            $file_name = date('YmdHis').'.'.$request->file('lampiran')->getClientOriginalExtension();

            Karir::create([
                'id_area' => $request->area,
                'id_jenis_kerja' => $request->kontrak,
                'nama' => htmlspecialchars(trim($request->nama)),
                'min_pengalaman' => $request->min,
                'max_pengalaman' => $request->maks,
                'job_desc' => $request->job_desc,
                'job_rec' => $request->job_req,
                'url_image' => $file_name
            ]);

            $file->move('Karir',$file_name);

            return redirect('job');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Iklan Karir Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function jobUpdate(Request $request, $jobID)
    {
        $validator = Validator::make($request->all(),[
            'area' => 'required',
            'kontrak' => 'required',
            'nama' => 'required',
            'min' => 'required',
            'maks' => 'required',
            'job_desc' => 'required',
            'job_req' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Iklan Karir Gagal Dikirim!');

            return redirect()->back()->withErrors($validator);
        }

        try {

            if ($request->hasFile('lampiran')) {
                $file = $request->file('lampiran');
                $file_name = date('YmdHis').'.'.$request->file('lampiran')->getClientOriginalExtension();
                $file->move('Karir',$file_name);
            }

            Karir::where('id', $jobID)->update([
                'id_area' => $request->area,
                'id_jenis_kerja' => $request->kontrak,
                'nama' => htmlspecialchars(trim($request->nama)),
                'min_pengalaman' => $request->min,
                'max_pengalaman' => $request->maks,
                'job_desc' => $request->job_desc,
                'job_rec' => $request->job_req,
                'url_image' => $request->hasFile('lampiran') ? $file_name : $request->old_image
            ]);

            return redirect('job');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Iklan Karir Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function jobRemove($jobID)
    {
        try {
            $career = Karir::find($jobID);

            File::delete('Karir/'.$career->url_image);

            Karir::destroy($jobID);

            return redirect()->back();
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Iklan Karir Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function applicant()
    {
        $pelamar = DaftarPelamar::all();

        return view('admin.pelamar', compact('pelamar'));
    }

    public function contract()
    {
        $contracts = kontrak::all();

        return view('admin.kontrak', compact('contracts'));
    }

    public function contractSubmission()
    {
        $types = jenis_kontrak::all();
        $users = $this->getUser();

        return view('admin.kontrak-form', compact('types', 'users'));
    }

    public function contractSubmit(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'jenis' => 'required',
            'lama' => 'required',
            'gaji' => 'required',
            'lain_lain' => 'required',
            'pengirim' => 'required',
            'penerima' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Kontrak Gagal Dikirim!');

            return redirect()->back()->withErrors($validator);
        }

        try {
            kontrak::create([
                'id_user' => Auth::user()->id,
                'id_kontrak' => $request->jenis,
                'lama_kontrak' => $request->lama,
                'gaji_pokok' => $request->gaji,
                'lain_lain' => $request->lain_lain,
                'id_pengirim' => $request->pengirim,
                'id_penerima' => $request->penerima,
                'pulsa' => isset($request->voucher) ? $request->voucher : NULL,
                'sewa_motor' => isset($request->sewa_motor) ? $request->sewa_motor : NULL,
                'duty_cost' => isset($request->duty_cost) ? $request->duty_cost : NULL,
                'status' => 0,
            ]);

            return redirect('kontrak');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Kontrak Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function contractCanceled(Request $request, $kontrakID)
    {
        $validator = Validator::make($request->all(),[
            'user_id' => 'required',
            'status' => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        try {
            kontrak::where('id', $kontrakID)->where('id_user', $request->user_id)->update([
                'status' => $request->status,
                'alasan_ditolak' => $request->description
            ]);

            $request->session()->flash('success-submit', 'Penolakan Kontrak Berhasil Dikirim!');

            return redirect('kontrak');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Penolakan Kontrak Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function contractUpdateStatus($kontrakID, $status, $userId)
    {
        try {
            kontrak::where('id', $kontrakID)->where('id_user', $userId)->update(['status' => $status]);

            return redirect()->back();
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function salary($month = 'today', $emp = 'all')
    {
        if (Auth::user()->role_web == 3) {
            if ($month != 'today') {
                $theMonth = explode('-', $month);
                $salaries = gaji::whereMonth('tgl_gajian', $theMonth[1])->where('id_user', Auth::user()->id)->where('status', 3)->get();
            } else {
                $salaries = gaji::whereMonth('tgl_gajian', date('m'))->where('id_user', Auth::user()->id)->where('status', 3)->get();
            }
        } else {
            if ($month != 'today' && $emp != 'all') {
                $theMonth = explode('-', $month);
                $salaries = gaji::whereMonth('tgl_gajian', $theMonth[1])->whereYear('tgl_gajian', $theMonth[0])->where('id_user', $emp)->get();
            } elseif ($month != 'today' && $emp == 'all') {
                $theMonth = explode('-', $month);
                $salaries = gaji::whereMonth('tgl_gajian', $theMonth[1])->whereYear('tgl_gajian', $theMonth[0])->get();
            } elseif ($month == 'today' && $emp != 'all') {
                $salaries = gaji::whereMonth('tgl_gajian', date('m'))->where('id_user', $emp)->get();
            } else {
                $salaries = gaji::whereMonth('tgl_gajian', date('m'))->get();
            }
        }

        $users = User::all();

        return view('admin.slipgaji', compact('salaries', 'users', 'month', 'emp'));
    }

    public function exportSalary($month = 'today', $emp = 'all')
    {
        return (new SlipGajiExport($month, $emp))->download('Slip Gaji - PT Selaras Husada.xlsx');
    }

    public function salarySubmission()
    {
        $users = User::with(['detail', 'lembur' => function($query) {
            $query->selectRaw('*, (TIME_TO_SEC(jam_akhir) - TIME_TO_SEC(jam_mulai))/60 AS total_lembur')->whereMonth('tgl', date('m'));
        }, 'pinjaman' => function($query) {
            $query->with(['bayarpinjaman' => function($query) {
                $query->where('status', 0);
            }])->whereMonth('tanggal', date('m'));
        }, 'absensi' => function($query) {
            $query->whereMonth('created_at', date('m'))->where('kategori', 'Kurang');
        }, 'gaji' => function($query) {
            $query->whereMonth('created_at', date('m'));
        }])->get();

        $dataUsers = [];

        foreach ($users as $value) {
            $dataUsers[$value->id]['id_user'] = $value->id;
            $dataUsers[$value->id]['nama'] = $value->nama;
            $dataUsers[$value->id]['jabatan'] = $value->jabatan->nama;
            $dataUsers[$value->id]['gaji_pokok'] = isset($value->detail->gaji_pokok) ? floatval($value->detail->gaji_pokok) : 0;
            $dataUsers[$value->id]['total_lembur'] = $dataUsers[$value->id]['total_cicilan']= 0;
            $indexCicilan = 0;

            foreach ($value->lembur as $values) {
                $dataUsers[$value->id]['total_lembur'] += abs(intval(explode('.', $values->total_lembur)[0]));
            }
            
            if (isset($value->pinjaman->first()->bayarpinjaman)) {
                foreach ($value->pinjaman->first()->bayarpinjaman as $id => $valuex) {
                    if ($valuex->status == 0) {
                        $dataUsers[$value->id]['total_cicilan'] += floatval($valuex->nominal_cicilan);
                    }
                }
            }

            $dataUsers[$value->id]['keterlambatan'] = count($value->absensi);
            $dataUsers[$value->id]['slip_gaji'] = -1;

            if (isset($value->gaji->first()->status)) {
                $dataUsers[$value->id]['slip_gaji'] = $value->gaji->first()->status;
            }
        }

        return view('admin.slipgaji-form', compact('dataUsers'));
    }

    public function salarySend(Request $request)
    {
        // try {
            $salary = gaji::where('id_user', $request->userID)->where('status', '!=', 3)->first();
    
            if ($salary) {
                $salary->gaji_pokok = $request->salary;
                $salary->lembur = $request->overtime;
                $salary->denda = $request->late;
                $salary->cicilan = $request->loan;
                $salary->total_gaji = ($request->salary + $request->overtime) - ($request->late + $request->loan);
                $salary->tgl_gajian = date('Y-m-d H:i:s');
                $salary->status = 0;
            } else {
                gaji::create([
                    'id_user' => $request->userID,
                    'gaji_pokok' => $request->salary,
                    'lembur' => $request->overtime,
                    'denda' => $request->late,
                    'cicilan' => $request->loan,
                    'total_gaji' => ($request->salary + $request->overtime) - ($request->late + $request->loan),
                    'tgl_gajian' => date('Y-m-d H:i:s'),
                    'status' => 0,
                ]);
            }
    
            $request->session()->flash('success-submit', 'Slip Gaji Berhasil Dikirim!');
    
            return redirect()->back();
        // } catch (\Throwable $th) {
        //     $request->session()->flash('failure-submit', 'Slip Gaji Gagal Dikirim!');

        //     return redirect()->back();
        // }
    }

    public function salarySubmit(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'tanggal' => 'required',
            'nama' => 'required',
            'gaji_pokok' => 'required',
            'uang_lembur' => 'required',
            'keterlambatan' => 'required',
            'cicilan' => 'required',
            'total_gaji' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Slip Gaji Gagal Dikirim!');

            return redirect()->back()->withErrors($validator);
        }

        try {
            gaji::create([
                'id_user' => $request->nama,
                'gaji_pokok' => $request->gaji_pokok,
                'lembur' => $request->uang_lembur,
                'denda' => $request->keterlambatan,
                'cicilan' => $request->cicilan,
                'total_gaji' => $request->total_gaji,
                'tgl_gajian' => date('Y-m-d H:i:s', strtotime($request->tanggal)),
                'status' => 0,
            ]);

            return redirect('slipgaji');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Slip Gaji Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function salaryCanceled(Request $request, $gajiID)
    {
        $validator = Validator::make($request->all(),[
            'user_id' => 'required',
            'status' => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        try {
            gaji::where('id', $gajiID)->where('id_user', $request->user_id)->update([
                'status' => $request->status,
                'alasan_ditolak' => $request->description
            ]);

            $request->session()->flash('success-submit', 'Penolakan Slip Gaji Berhasil Dikirim!');

            return redirect('slipgaji');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Penolakan Slip Gaji Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function salaryUpdateStatus($gajiID, $status, $userId)
    {
        try {
            gaji::where('id', $gajiID)->where('id_user', $userId)->update(['status' => $status]);

            return redirect()->back();
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function salaryInvoice(Request $request, $gajiID)
    {
        try {
            $salary = gaji::find($gajiID);

            if ($salary->status != 3) {
                $request->session()->flash('failure-submit', 'Slip Gaji belum Dikirim!');

                return redirect()->back();
            }

            return view('admin.slipgaji-invoice', compact('salary'));
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function salaryInvoiceExport($gajiID)
    {
        try {
            $salary = gaji::find($gajiID)->toArray();
            $user = User::find($salary['id_user'])->toArray();
            $jabatan = jabatan::find($user['id_jabatan'])->toArray();

            $salary['karyawan'] = $user['nama'];
            $salary['jabatan'] = $jabatan['nama'];

            $pdf = Pdf::loadView('export.slipgaji', $salary);
            return $pdf->download('Slip Gaji '.$user['nama'].' - Selaras Husada.pdf');
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function applicantExport($applicantID)
    {
        try {
            $applicant = DaftarPelamar::with('karir', 'family', 'language', 'training', 'education', 'experience', 'reference', 'questioner')->find($applicantID)->toArray();

            $pdf = Pdf::loadView('export.pelamar', $applicant);
            return $pdf->download('Data Pelamar_'.$applicant['karir']['nama'].' - '.$applicant['nama'].' - Selaras Husada.pdf');
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function notification()
    {
        $notif = notifikasi::where('to_user', Auth::user()->id)->orderBy('created_at', 'desc')->get();

        return view('admin.notifikasi', compact('notif'));
    }

    public function notificationAsRead(Request $request, $notifID)
    {
        if ($request->ajax()) {
            $notif = notifikasi::where('to_user', Auth::user()->id)->where('id', $notifID)->where('read', 0)->update([
                'read' => 1
            ]);
        
            return 1; //Success
        }
    }

    public function notificationCount(Request $request)
    {
        if ($request->ajax()) {
            $notif = notifikasi::where('to_user', Auth::user()->id)->where('read', 0)->get();
        
            return count($notif);
        }
    }
    
    public function eval()
    {
        $eval = penilaian::all();

        return view('admin.karyawan-penilaian', compact('eval'));
    }

    public function evalSubmission()
    {
        $users = $this->getUser();

        return view('admin.karyawan-penilaian-form', compact('users'));
    }

    public function evalUserTotalPresent(Request $request, $userID)
    {
        if ($request->ajax()) {
            $userPresentTimes = array();
    
            $satu = $this->getMonthPresent('01', $userID);
            $satu = $this->getTotalPresent($satu);
            $satu = intdiv($satu, 60).':'. ($satu % 60);
            $userPresentTimes['01'] = $satu;
    
            $dua = $this->getMonthPresent('02', $userID);
            $dua = $this->getTotalPresent($dua);
            $dua = intdiv($dua, 60).':'. ($dua % 60);
            $userPresentTimes['02'] = $dua;
    
            $tiga = $this->getMonthPresent('03', $userID);
            $tiga = $this->getTotalPresent($tiga);
            $tiga = intdiv($tiga, 60).':'. ($tiga % 60);
            $userPresentTimes['03'] = $tiga;
    
            $empat = $this->getMonthPresent('04', $userID);
            $empat = $this->getTotalPresent($empat);
            $empat = intdiv($empat, 60).':'. ($empat % 60);
            $userPresentTimes['04'] = $empat;
    
            $lima = $this->getMonthPresent('05', $userID);
            $lima = $this->getTotalPresent($lima);
            $lima = intdiv($lima, 60).':'. ($lima % 60);
            $userPresentTimes['05'] = $lima;
    
            $enam = $this->getMonthPresent('06', $userID);
            $enam = $this->getTotalPresent($enam);
            $enam = intdiv($enam, 60).':'. ($enam % 60);
            $userPresentTimes['06'] = $enam;
    
            $tujuh = $this->getMonthPresent('07', $userID);
            $tujuh = $this->getTotalPresent($tujuh);
            $tujuh = intdiv($tujuh, 60).':'. ($tujuh % 60);
            $userPresentTimes['07'] = $tujuh;
    
            $delapan = $this->getMonthPresent('08', $userID);
            $delapan = $this->getTotalPresent($delapan);
            $delapan = intdiv($delapan, 60).':'. ($delapan % 60);
            $userPresentTimes['08'] = $delapan;
    
            $sembilan = $this->getMonthPresent('09', $userID);
            $sembilan = $this->getTotalPresent($sembilan);
            $sembilan = intdiv($sembilan, 60).':'. ($sembilan % 60);
            $userPresentTimes['09'] = $sembilan;
    
            $sepuluh = $this->getMonthPresent('10', $userID);
            $sepuluh = $this->getTotalPresent($sepuluh);
            $sepuluh = intdiv($sepuluh, 60).':'. ($sepuluh % 60);
            $userPresentTimes['10'] = $sepuluh;
    
            $sebelas = $this->getMonthPresent('11', $userID);
            $sebelas = $this->getTotalPresent($sebelas);
            $sebelas = intdiv($sebelas, 60).':'. ($sebelas % 60);
            $userPresentTimes['11'] = $sebelas;
    
            $duabelas = $this->getMonthPresent('12', $userID);
            $duabelas = $this->getTotalPresent($duabelas);
            $duabelas = intdiv($duabelas, 60).':'. ($duabelas % 60);
            $userPresentTimes['12'] = $duabelas;
    
            return json_encode($userPresentTimes);
        }

        return abort(404);
    }

    private function getMonthPresent($monthNumber, $userID)
    {
        return absensi::where('id_user', $userID)->whereYear('created_at', date('Y'))->whereMonth('created_at', $monthNumber)->selectRaw('(TIME_TO_SEC(clock_out) - TIME_TO_SEC(clock_in))/60 AS total_time')->get();
    }

    private function getTotalPresent($dataOfMonth)
    {
        $totalTime = 0;
        
        foreach ($dataOfMonth as $key => $value) {
            $totalTime += $value->total_time;
        }

        return $totalTime;
    }

    public function evalSubmit(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'masa_coba' => 'required',
            'karyawan' => 'required',
            'penanggung_jawab' => 'required',
            'standar_pend' => 'required',
            'hasil_pend' => 'required',
            'standar_peng' => 'required',
            'hasil_peng' => 'required',
            'standar_latih' => 'required',
            'hasil_latih' => 'required',
            'standar_terampil' => 'required',
            'hasil_terampil' => 'required',
            'standar_komp' => 'required',
            'hasil_komp' => 'required',
            'rekomendasi' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Penilaian Karyawan Gagal Dikirim!');

            return redirect()->back()->withErrors($validator);
        }

        $dataHadir = array(
            'bulan-1' => array('jam' => intval($request->jam_1), 'menit' => intval($request->menit_1)),
            'bulan-2' => array('jam' => intval($request->jam_2), 'menit' => intval($request->menit_2)),
            'bulan-3' => array('jam' => intval($request->jam_3), 'menit' => intval($request->menit_3)),
            'bulan-4' => array('jam' => intval($request->jam_4), 'menit' => intval($request->menit_4)),
            'bulan-5' => array('jam' => intval($request->jam_5), 'menit' => intval($request->menit_5)),
            'bulan-6' => array('jam' => intval($request->jam_6), 'menit' => intval($request->menit_6)),
            'bulan-7' => array('jam' => intval($request->jam_7), 'menit' => intval($request->menit_7)),
            'bulan-8' => array('jam' => intval($request->jam_8), 'menit' => intval($request->menit_8)),
            'bulan-9' => array('jam' => intval($request->jam_9), 'menit' => intval($request->menit_9)),
            'bulan-10' => array('jam' => intval($request->jam_10), 'menit' => intval($request->menit_10)),
            'bulan-11' => array('jam' => intval($request->jam_11), 'menit' => intval($request->menit_11)),
            'bulan-12' => array('jam' => intval($request->jam_12), 'menit' => intval($request->menit_12)),
        );

        try {
            penilaian::create([
                'id_user' => $request->karyawan,
                'standart_pendidikan' => $request->standar_pend,
                'hasil_penilaian_pendidikan' => $request->hasil_pend,
                'standart_pengalaman' => $request->standar_peng,
                'hasil_penilaian_pengalaman' => $request->hasil_peng,
                'standart_pelatihan' => $request->standar_latih,
                'hasil_penilaian_pelatihan' => $request->hasil_latih,
                'standart_ketrampilan' => $request->standar_terampil,
                'hasil_penilaian_ketrampilan' => $request->hasil_terampil,
                'standart_kompetensi' => $request->standar_komp,
                'hasil_penilaian_kompetensi' => $request->hasil_komp,
                'hasil_kehadiran' => json_encode($dataHadir),
                'sp1' => $request->sp_1 != NULL ? 1 : 0,
                'alasan_sp1' => $request->sp_1,
                'sp2' => $request->sp_2 != NULL ? 1 : 0,
                'alasan_sp2' => $request->sp_2,
                'sp3' => $request->sp_3 != NULL ? 1 : 0,
                'alasan_sp3' => $request->sp_3,
                'tgl_selesai_training' => date('Y-m-d H:i:s', strtotime($request->masa_coba)),
                'rekomendasi' => $request->rekomendasi,
                'penanggung_jawab' => $request->penanggung_jawab,
                'id_pengirim' => Auth::user()->id,
                'status' => 0,
            ]);

            return redirect('karyawan-penilaian');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Penilaian Karyawan Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function evalUpdateStatus($evalID, $status, $userId)
    {
        try {
            penilaian::where('id', $evalID)->where('id_user', $userId)->update(['status' => $status]);

            return redirect()->back();
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function evalDetail($evalID)
    {
        try {
            $eval = penilaian::find($evalID);

            return view('admin.karyawan-penilaian-detail', compact('eval'));
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function employee($empFilter = 'all')
    {
        $jadwals = jadwal::all();
        $areas = area::all();
        $roles = role::all();
        $kontraks = jenis_kontrak::all();
        $divisis = divisi::all();
        $jabatans = jabatan::all();
        $users = User::with(['detail', 'resign'])->where('id', '!=', Auth::user()->id)->get();

        return view('admin.karyawan-list', compact('users', 'empFilter', 'jadwals', 'areas', 'roles', 'kontraks','divisis','jabatans'));
    }

    public function removeEmployee(Request $request, $empID)
    {
        try {
            $user = User::find($empID);
            $user->lembur()->delete();
            $user->absensi()->delete();
            $user->detail()->delete();
            $user->pinjaman()->delete();
            $user->gaji()->delete();
            $user->resign()->delete();
            $user->delete();

            $request->session()->flash('success-submit', 'Karyawan Berhasil Dihapus!');
            return redirect()->back();
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Karyawan Gagal Dihapus!');
            return redirect()->back();
        }
    }

    public function editEmployee(Request $request, $empID)
    {
        try {
            User::where('id', $empID)->update([
                'nama' => $request->nama,
                'email' => $request->email,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'role_web' => $request->role_web,
                'role_aplikasi' => $request->role_aplikasi,
                'id_divisi' => $request->id_divisi,
                'id_jabatan' => $request->id_jabatan,
            ]);

            if (detail_user::where('id_user', $empID)->first()) {
                detail_user::where('id_user', $empID)->update([
                    'tgl_aktif' => date('Y-m-d H:i:s', strtotime($request->tanggal_aktif)),
                    'id_kontrak' => $request->jenis_kontrak,
                    'id_area' => $request->area,
                    'id_jadwal' => $request->jadwal,
                    'lama_kontrak' => $request->lama_kontrak,
                    'gaji_pokok' => $request->gaji_pokok,
                    'nama_rekening' => $request->nama_rek,
                    'no_rekening' => $request->no_rek,
                    'nip' => $request->nip,
                    'nik' => $request->nik,
                    'npwp' => $request->npwp
                ]);
            }

            $request->session()->flash('success-submit', 'Karyawan Berhasil Di Edit!');
            return redirect()->back();
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Karyawan Gagal Di Edit!');
            return redirect()->back();
        }
    }

    public function downloadEmployee(Request $request, $empID)
    {
        try {
            $users = User::with(['detail' => function($query) {
                $query->with(['kontrak', 'area', 'jadwal' => function($query) {
                    $query->with(['shift']);
                }]);
            }, 'resign', 'jabatan', 'divisi', 'role_web', 'role_aplikasi'])->where('id', $empID)->first()->toArray();
            $pdf = Pdf::loadView('export.karyawan', ['user' => $users])->setPaper('a4');
            // return $pdf->stream();
            return $pdf->download('Daftar Karyawan - Selaras Husada.pdf');
        } catch (\Throwable $th) {
            // return $th;
            $request->session()->flash('failure-submit', 'Karyawan tidak Ditemukan!');
            return redirect()->back();
        }
    }

    public function employeePDF($empFilter = 'all')
    {
        $users = User::with(['detail', 'resign', 'jabatan', 'divisi'])->get()->toArray();

        $pdf = Pdf::loadView('export.daftar_karyawan', ['users' => $users, 'empFilter' => $empFilter])->setPaper('a4', 'landscape');

        return $pdf->download('Daftar Karyawan - Selaras Husada.pdf');
    }

    public function loan()
    {
        $loan = pinjaman::with('bayarpinjaman')->where('id_user', Auth::user()->id)->get();

        return view('admin.pinjaman-daftar', compact('loan'));
    }

    public function loanApprovement()
    {
        $loan = pinjaman::with('bayarpinjaman')->get();

        return view('admin.pinjaman', compact('loan'));
    }

    public function loadSubmission()
    {
        $users = $this->getUser();
        $loanTotal = 0;
        $pinjaman = pinjaman::with(['bayarpinjaman' => function($query) {
            $query->where('status', 0);
        }])->where('id_user', Auth::user()->id)->get();

        foreach ($pinjaman as $key => $value) {
            foreach ($value->bayarpinjaman as $id => $valuex) {
                if ($valuex->status == 0) {
                    $loanTotal += floatval($valuex->nominal_cicilan);
                }
            }
        }

        return view('admin.pinjaman-form', compact('users', 'loanTotal'));
    }

    public function loanSubmit(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'tanggal' => 'required',
            'nominal_pinjam' => 'required',
            'untuk_bayar' => 'required',
            'cicilan' => 'required',
            // 'pengawas_1' => 'required',
            // 'pengawas_2' => 'required',
            // 'pengawas_3' => 'required',
            // 'penanggung_jawab' => 'required',
            'gaji_bersih' => 'required',
            'hutang' => 'required',
            // 'lampiran' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Pengajuan Pinjaman Gagal Dikirim!');
            return redirect()->back()->withErrors($validator);
        }

        try {
            // $file = $request->file('lampiran');
            // $file_name = date('YmdHis').'.'.$request->file('lampiran')->getClientOriginalExtension();

            pinjaman::create([
                'tanggal' => date('Y-m-d H:i:s', strtotime($request->tanggal)),
                'id_user' => Auth::user()->id,
                'jumlah_pinjaman' => $request->nominal_pinjam,
                'no_pinjaman' => Auth::user()->id.'-'.date('YmdHis'),
                'lama_cicilan' => $request->cicilan,
                'status' => 0,
                'hutang' => $request->hutang,
                'untuk_pembayaran' => $request->untuk_bayar,
                'gaji_bersih' => $request->gaji_bersih,
                // 'penanggung_jawab_id' => $request->penanggung_jawab,
                // 'pengawas_1' => $request->pengawas_1,
                // 'pengawas_2' => $request->pengawas_2,
                // 'pengawas_3' => $request->pengawas_3,
                // 'url_lampiran' => $file_name,
                'acc_direksi' => 0,
                'acc_hrd' => 0
            ]);

            // $file->move(Auth::user()->id.'/pinjaman',$file_name);

            return redirect('pinjaman-list');
        } catch (\Throwable $th) {
            // return $th;
            $request->session()->flash('failure-submit', 'Pengajuan Pinjaman Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function loanUpdateStatus($loanID, $status, $userId)
    {
        try {
            if ($status == 1) {
                if (Auth::user()->role_web == 1) {
                    pinjaman::where('id', $loanID)->where('id_user', $userId)->update(['status' => $status, 'acc_direksi' => 1]);
                } elseif (Auth::user()->role_web == 2 || Auth::user()->role_web == 4) {
                    pinjaman::where('id', $loanID)->where('id_user', $userId)->update(['status' => $status, 'acc_hrd' => 1]);
                }
            } else {
                pinjaman::where('id', $loanID)->where('id_user', $userId)->update(['status' => $status]);
            }

            return redirect()->back();
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function loanCanceled(Request $request, $loanID)
    {
        $validator = Validator::make($request->all(),[
            'user_id' => 'required',
            'status' => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        try {
            pinjaman::where('id', $loanID)->where('id_user', $request->user_id)->update([
                'status' => $request->status,
                'alasan_ditolak' => $request->description,
                'acc_direksi' => 0,
                'acc_hrd' => 0
            ]);

            $request->session()->flash('success-submit', 'Penolakan Pinjaman Berhasil Dikirim!');

            return redirect('pinjaman');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Penolakan Pinjaman Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function loanExport($loanID)
    {
        try {
            $loan = pinjaman::with('bayarpinjaman')->find($loanID)->toArray();
            $user = User::find($loan['id_user'])->toArray();
            $jabatan = jabatan::find($user['id_jabatan'])->toArray();
            $divisi = divisi::find($user['id_divisi'])->toArray();

            $loan['karyawan'] = $user['nama'];
            $loan['jabatan'] = $jabatan['nama'];
            $loan['divisi'] = $divisi['nama'];

            $pdf = Pdf::loadView('export.pinjaman', $loan);
            return $pdf->download('Pinjaman '.$user['nama'].' - Selaras Husada.pdf');
        } catch (\Throwable $th) {
            // return $th;
            return redirect()->back();
        }
    }

    public function demotion()
    {
        $demotions = Demosi::all();

        return view('admin.demosi', compact('demotions'));
    }

    public function demotionSubmission()
    {
        $users = User::all();
        $areas = area::all();
        $jabatan = $this->getJabatan();
        $divisi = $this->getDivisi();

        return view('admin.demosi-form', compact('users', 'areas', 'jabatan', 'divisi'));
    }

    public function demotionSubmit(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'karyawan' => 'required',
            'area' => 'required',
            'alasan' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Tambah Demosi Gagal! Terdapat Form yang belum di lengkapi');

            return redirect()->back()->withErrors($validator);
        }

        try {
            Demosi::create([
                'id_user_mutasi' => $request->karyawan,
                'id_pembuat' => Auth::user()->id,
                'id_cabang' => $request->area,
                'acc_direksi' => 0,
                'alasan_mutasi' => $request->alasan,
                'id_jabatan' => $request->jabatan,
                'id_divisi' => $request->divisi,
                'mode' => $request->mode
            ]);

            $request->session()->flash('success-submit', 'Tambah Demosi Berhasil!');

            return redirect('demosi');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Tambah Demosi Gagal!');

            return redirect()->back();
        }
    }

    public function demotionUpdateStatus($demotionID, $status, $userId)
    {
        try {
            Demosi::where('id', $demotionID)->where('id_user_mutasi', $userId)->update(['acc_direksi' => $status]);

            return redirect()->back();
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function demotionCanceled(Request $request, $demotionID)
    {
        $validator = Validator::make($request->all(),[
            'user_id' => 'required',
            'status' => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        try {
            Demosi::where('id', $demotionID)->where('id_user_mutasi', $request->user_id)->update([
                'alasan_ditolak' => $request->description,
                'acc_direksi' => 2,
            ]);

            $request->session()->flash('success-submit', 'Penolakan Demosi Berhasil Dikirim!');

            return redirect('demosi');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Penolakan Demosi Gagal Dikirim!');

            return redirect()->back();
        }
    }

    public function agenda()
    {
        $agendas = Agenda::all();

        return view('admin.agenda', compact('agendas'));
    }

    public function agendaSubmission()
    {
        $users = DaftarPelamar::all();
        $areas = area::all();

        return view('admin.agenda-form', compact('users', 'areas'));
    }

    public function agendaSubmit(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'pelamar' => 'required',
            'area' => 'required',
            'jam' => 'required',
            'tanggal' => 'required',
        ]);

        if ($validator->fails()) {
            $request->session()->flash('failure-submit', 'Tambah Agenda Gagal! Terdapat Form yang belum di lengkapi');

            return redirect()->back()->withErrors($validator);
        }

        try {
            Agenda::create([
                'jam_interview' => $this->getTime($request->jam),
                'id_user_pembuat' => Auth::user()->id,
                'id_user_interview' => $request->pelamar,
                'id_area' => $request->area,
                'status' => 0,
                'tanggal' => date('Y-m-d H:i:s', strtotime($request->tanggal))
            ]);

            $request->session()->flash('success-submit', 'Tambah Agenda Berhasil!');

            return redirect('agenda');
        } catch (\Throwable $th) {
            $request->session()->flash('failure-submit', 'Tambah Agenda Gagal!');

            return redirect()->back();
        }
    }

    public function agendaUpdateStatus($agendaID, $status, $userId)
    {
        try {
            Agenda::where('id', $agendaID)->where('id_user_interview', $userId)->update(['status' => $status]);

            return redirect()->back();
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function deniedUser($userID)
    {
        try {
            User::find($userID)->update(['status_persetujuan' => 2]);

            return redirect()->back();
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }

    public function saveToken(Request $request)
    {
        Auth::user()->update(['device_token'=>$request->token]);
        return response()->json(['token saved successfully.']);
    }

    public function sendNotification(Request $request)
    {
        $firebaseToken = User::whereNotNull('device_token')->pluck('device_token')->all();
          
        $SERVER_API_KEY = 'AAAA01rweBc:APA91bFBjJ7KWUjynC_48yZU9unTYZ4qbUlpS47f685SU2aDa5EhV-9dbQ1JJtYbz9rkLautIv2L7wcVnhbMBCUQqb4EbkFVdPNBnfIEGbDBGohNGTYxIV2QoqURTRq7rgHhJhD-m_Or';
  
        $data = [
            "registration_ids" => $firebaseToken,
            "notification" => [
                "title" => $request->title,
                "body" => $request->body,  
            ]
        ];
        $dataString = json_encode($data);
    
        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];
    
        $ch = curl_init();
      
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
               
        $response = curl_exec($ch);
  
        dd($response);
    }
}
