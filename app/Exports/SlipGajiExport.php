<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;

use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;

use App\Models\gaji;

use Auth;

class SlipGajiExport implements FromView, WithColumnWidths
{
    use Exportable;

    public function __construct($month = 'today', $emp = 'all')
    {
        $this->month = $month;
        $this->emp = $emp;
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
        if (Auth::user()->role_web != 3) {
            if ($this->month != 'today' && $this->emp != 'all') {
                $theMonth = explode('-', $this->month);
                $salaries = gaji::whereMonth('tgl_gajian', $theMonth[1])->whereYear('tgl_gajian', $theMonth[0])->where('id_user', $this->emp)->get();
            } elseif ($this->month != 'today' && $this->emp == 'all') {
                $theMonth = explode('-', $this->month);
                $salaries = gaji::whereMonth('tgl_gajian', $theMonth[1])->whereYear('tgl_gajian', $theMonth[0])->get();
            } elseif ($this->month == 'today' && $this->emp != 'all') {
                $salaries = gaji::whereMonth('tgl_gajian', date('m'))->where('id_user', $this->emp)->get();
            } else {
                $salaries = gaji::whereMonth('tgl_gajian', date('m'))->get();
            }

            return view('export.slipgaji-user', [
                'salaries' => $salaries
            ]);
        }
    }
}
