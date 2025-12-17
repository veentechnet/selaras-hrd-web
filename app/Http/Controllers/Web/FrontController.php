<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Karir;
use App\Models\Bahasa;
use App\Models\DaftarPelamar;
use App\Models\HubunganKeluarga;
use App\Models\Pelatihan;
use App\Models\Pendidikan;
use App\Models\Pertanyaan;
use App\Models\Refrensi;
use App\Models\RiwayatKerja;

class FrontController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $careers = Karir::all();

        return view('front.career', compact('careers'));
    }

    public function show($id)
    {
        $career = Karir::find($id);

        if (!$career) {
            return redirect('career');
        }

        return view('front.career-detail', compact('career'));
    }

    public function applicant()
    {
        $careers = Karir::all();
        return view('front.career-daftar', compact('careers'));
    }

    public function registerApplicant(Request $request)
    {
        try {
            $file_foto = $request->file('lampiran_foto');
            $file__foto_name = date('YmdHis').'.'.$request->file('lampiran_foto')->getClientOriginalExtension();

            $file_cv = $request->file('lampiran_cv');
            $file__cv_name = date('YmdHis').'.'.$request->file('lampiran_cv')->getClientOriginalExtension();

            $pelamar = DaftarPelamar::create([
                'nama' => $request->nama,
                'status_pernikahan' => $request->status_nikah,
                'kewarganegaraan' => $request->warga_negara,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'sim' => $request->sim,
                'jenis_sim' => $request->jenis_sim,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama' => $request->agama,
                'tempat_lahir' => $request->tempat_lahir,
                'tgl_lahir' => $request->tanggal_lahir,
                'no_ktp' => $request->no_ktp,
                'url_lampiran_foto' => $file__foto_name,
                'url_lampiran_cv' => $file__cv_name,
                'status' => 0,
                'id_iklan' => $request->jabatan
            ]);

            $file_foto->move('DaftarPelamar/'.$pelamar->id.'/foto', $file__foto_name);
            $file_cv->move('DaftarPelamar/'.$pelamar->id.'/cv', $file__cv_name);

            foreach ($request->name_fam as $key => $value) {
                HubunganKeluarga::create([
                    'id_pelamar' => $pelamar->id,
                    'nama' => $request->name_fam[$key],
                    'umur' => $request->age_fam[$key],
                    'hubungan_keluarga' => $request->hb_fam[$key],
                    'pekerjaan' => $request->job_fam[$key]
                ]);
            }

            foreach ($request->jenis_pel as $key => $value) {
                Pelatihan::create([
                    'id_pelamar' => $pelamar->id,
                    'jenis_pelatihan' => $request->jenis_pel[$key],
                    'lembaga' => $request->lembaga_pel[$key],
                    'link_sertifikat' => $request->sertifikat_pel[$key],
                    'tahun_pelatihan' => $request->tahun_pel[$key]
                ]);
            }

            foreach ($request->bahasa_bhs as $key => $value) {
                Bahasa::create([
                    'id_pelamar' => $pelamar->id,
                    'bahasa' => $request->bahasa_bhs[$key],
                    'bicara' => $request->bicara_bhs[$key],
                    'menulis' => $request->menulis_bhs[$key],
                    'membaca' => $request->membaca_bhs[$key]
                ]);
            }

            foreach ($request->pend_formal as $key => $value) {
                Pendidikan::create([
                    'id_pelamar' => $pelamar->id,
                    'pendidikan' => $request->pend_formal[$key],
                    'jurusan' => $request->jurusan[$key],
                    'tahun_masuk' => $request->tahun_masuk[$key],
                    'tahun_lulus' => $request->tahun_lulus[$key]
                ]);
            }

            foreach ($request->nama_perusahaan as $key => $value) {
                RiwayatKerja::create([
                    'id_pelamar' => $pelamar->id,
                    'nama_perusahaan' => $request->nama_perusahaan[$key],
                    'alamat_perusahaan' => $request->alamat_perusahaan[$key],
                    'posisi' => $request->posisi[$key],
                    'tahun_masuk' => $request->tahun_masuk_perusahaan[$key],
                    'tahun_keluar' => $request->tahun_keluar[$key],
                    'nama_atasan' => $request->nama_atasan[$key],
                    'alasan_keluar' => $request->alasan_keluar[$key],
                ]);
            }

            foreach ($request->nama_ref as $key => $value) {
                Refrensi::create([
                    'id_pelamar' => $pelamar->id,
                    'nama' => $request->nama_ref[$key],
                    'alamat' => $request->alamat_ref[$key],
                    'no_tlp' => $request->no_tel_ref[$key],
                    'pekerjaan' => $request->job_ref[$key],
                    'lama_mengenal' => $request->lama_ref[$key],
                ]);
            }

            Pertanyaan::create([
                'id_pelamar' => $pelamar->id,
                'menderita_penyakit' => $request->input('bordered-radio-sakit'),
                'diberhentikan_kerja' => $request->input('bordered-radio-stop'),
                'di_penjara' => $request->input('bordered-radio-tahan'),
                'di_hukum_pengadilan' => $request->input('bordered-radio-hukum'),
                'krisis_keuangan' => $request->input('bordered-radio-krisis'),
                'bersedia_luar_kota' => $request->input('bordered-radio-dinas'),
                'dinas_luar_kota' => $request->input('bordered-radio-luar'),
                'rincian_kota' => $request->input('luar_iya'),
                'tanggungan_perusahaan' => $request->input('bordered-radio-ikatan'),
                'durasi_tanggungan' => $request->input('ikatan_iya'),
                'bergabung_tanggal' => $request->input('tanggal_usul'),
                'gaji_diharapkan' => $request->input('harap_gaji'),
            ]);

            return redirect()->back();
        } catch (\Throwable $th) {
            return redirect()->back();
        }
    }
}
