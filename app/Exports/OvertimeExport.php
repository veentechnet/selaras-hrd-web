<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;

use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;

use App\Models\lembur;

use Auth;

class OvertimeExport implements FromView, WithColumnWidths
{
    use Exportable;

    public function __construct($date = 'today', $to = 'today', $position = 'all', $mode = 'private')
    {
        $this->date = $date;
        $this->to = $to;
        $this->position = $position;
        $this->mode = $mode;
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
        if ($this->date != 'today') {
            if ($this->mode != 'private') {
                $overtime = lembur::whereBetween('created_at', [date('Y-m-d', strtotime($this->date)), date('Y-m-d', strtotime($this->to.' + 1 days'))])->get();
            } else {
                $overtime = lembur::where('id_user', Auth::user()->id)->whereBetween('created_at', [date('Y-m-d', strtotime($this->date)), date('Y-m-d', strtotime($this->to.' + 1 days'))])->get();
            }
        } else {
            if ($this->mode != 'private') {
                $overtime = lembur::whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
            } else {
                $overtime = lembur::where('id_user', Auth::user()->id)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
            }
        }

        return view('export.pengajuan-lembur', [
            'overtime' => $overtime, 'date' => $this->date, 'position' => $this->position
        ]);
    }
}
