<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;

use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;

use App\Models\absensi;

use Auth;

class DashboardExport implements FromView, WithColumnWidths
{
    use Exportable;

    public function __construct($month = 'today')
    {
        $this->month = $month;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 30,
            'C' => 30,
            'D' => 30,
            'E' => 30           
        ];
    }

    public function view(): View
    {
        $shift = absensi::where('id_user', Auth::user()->id)->whereDate('created_at', date('Y-m-d'))->first(['clock_in', 'clock_out']);

        if ($this->month != 'today') {
            $absen = absensi::whereMonth('created_at', $this->month)->whereYear('created_at', date('Y'))->get();
        } else {
            $this->month = date('m');
            $absen = absensi::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->get();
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

        return view('export.dashboard', [
            'shift' => $shift, 'month' => $this->month, 'dataPersen' => $dataPersen
        ]);
    }
}
