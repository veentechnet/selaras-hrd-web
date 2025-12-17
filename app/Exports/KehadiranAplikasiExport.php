<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;

use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;

use App\Models\User;

use Auth;

class KehadiranAplikasiExport implements FromView, WithColumnWidths
{
    use Exportable;

    public function __construct($from = 'today', $to = 'today')
    {
        $this->from = $from;
        $this->to = $to;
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
            $dataFrom = $this->from;
            $dataTo = $this->to;
            $users = User::with(['lembur' => function($query) use($dataFrom, $dataTo) {
                $query->whereBetween('created_at', [date('Y-m-d', strtotime($this->from.' - 29 days')), date('Y-m-d', strtotime($this->to.' + 1 days'))]);
            }, 'absensi' => function($query) use($dataFrom, $dataTo) {
                $query->whereBetween('created_at', [date('Y-m-d', strtotime($this->from.' - 29 days')), date('Y-m-d', strtotime($this->to.' + 1 days'))])->where('sumber_absensi', 1);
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

        return view('export.kehadiran-aplikasi', ['dataUsers' => $dataUsers, 'from' => $this->from, 'to' => $this->to]);
    }
}
