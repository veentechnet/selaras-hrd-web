<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;

use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Carbon\Carbon;

use App\Models\absensi;

use App\Models\jabatan;
use App\Models\User;
use App\Models\divisi;

class ShiftExport implements FromView, WithColumnWidths
{
    use Exportable;

    public function __construct($date = 'today', $to = 'today', $position = 'all')
    {
        $this->date = $date;
        $this->to = $to;
        $this->position = $position;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 30,
            'C' => 30,
            'D' => 30,
            'E' => 30,
            'F' => 30,
            'G' => 30,
            'H' => 30,
            'I' => 30,
            'J' => 30,
            'K' => 30,
            'L' => 30,
            'M' => 30,
            'N' => 30,
            'O' => 30,
            'P' => 30,
            'Q' => 30,
            'R' => 30,
            'S' => 30,
            'T' => 30,
            'U' => 30,
            'V' => 30,
            'W' => 30,
            'X' => 30,
            'Y' => 30,
            'Z' => 30, 
            'AA' => 30,
            'AB' => 30,
            'AC' => 30,
            'AD' => 30,
            'AE' => 30,
            'AF' => 30,
            'AG' => 30,
            'AH' => 30,
            'AI' => 30,
            'AJ' => 30,
            'AK' => 30,
            'AL' => 30,
            'AM' => 30,
            'AN' => 30,
            'AO' => 30,
            'AP' => 30,
            'AQ' => 30,
            'AR' => 30,
            'AS' => 30,
            'AT' => 30,
            'AU' => 30,
            'AV' => 30,
            'AW' => 30,
            'AX' => 30,
            'AY' => 30,
            'AZ' => 30,
            'BA' => 30,
            'BB' => 30,
            'BC' => 30,
            'BD' => 30,
            'BE' => 30,
            'BF' => 30,
            'BG' => 30,
            'BH' => 30,
            'BI' => 30,
            'BJ' => 30,
            'BK' => 30,
            'BL' => 30,
            'BM' => 30,
            'BN' => 30,
            'BO' => 30,
            'BP' => 30,
            'BQ' => 30,
            'BR' => 30,
            'BS' => 30,
            'BT' => 30,
            'BU' => 30,
            'BV' => 30,
            'BW' => 30,
            'BX' => 30,
            'BY' => 30,
            'BZ' => 30,            
        ];
    }

    public function view(): View
    {
        $users = User::all();
        $totalEmp = count($users);

        for($j = 0; $j < $totalEmp; $j++){
            if ($this->date != 'today') {
                $shift = absensi::whereBetween('created_at', [date('Y-m-d', strtotime($this->date)), date('Y-m-d', strtotime($this->to.' + 1 days'))])->where('id_user',$users[$j]['id'])->get();
            } else {
                $shift = absensi::whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->where('id_user',$users[$j]['id'])->get();
            }
            $totalRows = $shift->count();
            $users[$j]['detail'] = $shift;
            $users[$j]['detail_count'] = $totalRows;
        }

        $now = date('M Y', strtotime($this->date));
        $kalender = CAL_GREGORIAN;
        if($this->date != 'today') {
            $bulan = date('m', strtotime($this->date));
            $tahun = date('Y', strtotime($this->date));
        }else{
            $bulan = date('m');
            $tahun = date('Y');
        }
        $banyak_hari = cal_days_in_month($kalender,$bulan,$tahun);
        return view('export.kehadiran-harian', [
            'date' => $this->date, 'position' => $this->position, 'bulan_tahun'=>$now,'banyak_hari' =>$banyak_hari, 'user' => $users,'banyak_user'=>$totalEmp,
        ]);
    }
}
