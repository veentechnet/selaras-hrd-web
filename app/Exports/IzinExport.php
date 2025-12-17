<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;

use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;

use App\Models\izin;

use Auth;

class IzinExport implements FromView, WithColumnWidths
{
    use Exportable;

    public function __construct($date = 'today', $category = 'all', $mode = 'private')
    {
        $this->date = $date;
        $this->category = $category;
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
                $permission = izin::whereDate('created_at', date('Y-m-d', strtotime($this->date)))->get();
            } else {
                $permission = izin::where('id_user', Auth::user()->id)->whereDate('created_at', date('Y-m-d', strtotime($this->date)))->get();
            }
        } else {
            if ($this->mode != 'private') {
                $permission = izin::whereDate('created_at', date('Y-m-d'))->get();
            } else {
                $permission = izin::where('id_user', Auth::user()->id)->whereDate('created_at', date('Y-m-d'))->get();
            }
        }

        return view('export.pengajuan-izin', [
            'permission' => $permission, 'date' => $this->date, 'category' => $this->category
        ]);
    }
}
