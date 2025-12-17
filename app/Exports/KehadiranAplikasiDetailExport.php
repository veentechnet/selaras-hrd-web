<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;

use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;

use App\Models\User;
use App\Models\absensi;

use Auth;

class KehadiranAplikasiDetailExport implements FromView, WithColumnWidths
{
    use Exportable;

    public function __construct($userID, $from = 'today', $to = 'today')
    {
        $this->from = $from;
        $this->to = $to;
        $this->userID = $userID;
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
        ];
    }

    public function view(): View
    {
        if ($this->from != 'today' && $this->to != 'today') {
            $presence = absensi::where('id_user', $this->userID)->whereBetween('created_at', [date('Y-m-d', strtotime($this->from)), date('Y-m-d', strtotime($this->to.' + 1 days'))])->where('sumber_absensi', 1)->get();
            $presenceValue = absensi::select('kategori')->where('id_user', $this->userID)->whereBetween('created_at', [date('Y-m-d', strtotime($this->from)), date('Y-m-d', strtotime($this->to.' + 1 days'))])->where('sumber_absensi', 1)->groupBy('kategori')->orderByRaw('COUNT(*) DESC')->limit(1)->get();
        } else {
            $presence = absensi::where('id_user', $this->userID)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->where('sumber_absensi', 1)->get();
            $presenceValue = absensi::select('kategori')->where('id_user', $this->userID)->whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->where('sumber_absensi', 1)->groupBy('kategori')->orderByRaw('COUNT(*) DESC')->limit(1)->get();
        }

        $userData = User::find($this->userID);

        return view('export.kehadiran-aplikasi-detail', ['presence' => $presence, 'userData' => $userData]);
    }
}
