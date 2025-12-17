<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Pelamar</title>
</head>
@php
    function YesOrNot($value) {
        return $value == 1 ? 'IYA' : 'TIDAK';
    }
@endphp
<body>
    <p align="right">FHR-02b Data Pelamar</p>
    <p align="right"><img src="{{ public_path('images/LOGO SH NEW PUTIH 3.png') }}" alt="selaras" /></p>
    <p align="right">Jl. Menur Pumpungan No.82, Menur Pumpungan, Kec.
        Sukolilo, Kota SBY, Jawa Timur 60118</p>
    <hr />
    <h2 align="center">Data Pelamar - {{ $karir['nama'] }}</h2>
    <img src="{{ public_path('DaftarPelamar/' . $id . '/foto' . '/' . $url_lampiran_foto) }}" width="200px" />
    <table style="margin-top: 20px;">
        <tr>
            <td>Nama</td>
            <td>:</td>
            <td>{{ $nama }}</td>
        </tr>
        <tr>
            <td>Status Pernikahan</td>
            <td>:</td>
            <td>
                @switch($status_pernikahan)
                    @case(0)
                        Belum Menikah
                    @break

                    @case(1)
                        Sudah Menikah
                    @break

                    @case(2)
                        Cerai
                    @break

                    @default
                @endswitch
            </td>
        </tr>
        <tr>
            <td>Kewarganegaraan</td>
            <td>:</td>
            <td>{{ $kewarganegaraan }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $alamat }}</td>
        </tr>
        <tr>
            <td>No. HP</td>
            <td>:</td>
            <td>{{ $no_hp }}</td>
        </tr>
        <tr>
            <td>SIM</td>
            <td>:</td>
            <td>{{ $sim }}</td>
        </tr>
        <tr>
            <td>Jenis SIM</td>
            <td>:</td>
            <td>
                @switch($jenis_sim)
                    @case(0)
                        Perseorangan
                    @break

                    @case(1)
                        Umum
                    @break

                    @default
                @endswitch
            </td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>:</td>
            <td>
                @switch($jenis_kelamin)
                    @case(0)
                        Laki-laki
                    @break

                    @case(1)
                        Perempuan
                    @break

                    @default
                @endswitch
            </td>
        </tr>
        <tr>
            <td>Agama</td>
            <td>:</td>
            <td>
                @switch($agama)
                    @case(0)
                        Islam
                    @break

                    @case(1)
                        Kristen
                    @break

                    @case(2)
                        Hindu
                    @break

                    @case(3)
                        Buddha
                    @break

                    @case(4)
                        Lainnya
                    @break

                    @default
                @endswitch
            </td>
        </tr>
        <tr>
            <td>Tempat Lahir</td>
            <td>:</td>
            <td>{{ $tempat_lahir }}</td>
        </tr>
        <tr>
            <td>Tanggal Lahir</td>
            <td>:</td>
            <td>{{ $tgl_lahir }}</td>
        </tr>
        <tr>
            <td>No. KTP</td>
            <td>:</td>
            <td>{{ $no_ktp }}</td>
        </tr>
    </table>
    <h3>Data Keluarga</h3>
    <table style="width: 100%; border-collapse: collapse; border: 1px solid;">
        <thead>
            <tr>
                <th align="left" style="border: 1px solid;">No</th>
                <th align="left" style="border: 1px solid;">Nama</th>
                <th align="left" style="border: 1px solid;">Umur</th>
                <th align="left" style="border: 1px solid;">Hubungan Keluarga</th>
                <th align="left" style="border: 1px solid;">Pekerjaan</th>
                <th align="left" style="border: 1px solid;">No. Telp</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($family as $no => $item)
                <tr>
                    <td style="border: 1px solid;">{{ $no + 1 }}</td>
                    <td style="border: 1px solid;">{{ $item['nama'] }}</td>
                    <td style="border: 1px solid;">{{ $item['umur'] }}</td>
                    <td style="border: 1px solid;">{{ $item['hubungan_keluarga'] }}</td>
                    <td style="border: 1px solid;">{{ $item['pekerjaan'] }}</td>
                    <td style="border: 1px solid;">{{ $item['no_tlp'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <h3>Bahasa</h3>
    <table style="width: 100%; border-collapse: collapse; border: 1px solid;">
        <thead>
            <tr>
                <th align="left" style="border: 1px solid;">No</th>
                <th align="left" style="border: 1px solid;">Bahasa</th>
                <th align="left" style="border: 1px solid;">Bicara</th>
                <th align="left" style="border: 1px solid;">Menulis</th>
                <th align="left" style="border: 1px solid;">Membaca</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($language as $no => $item)
                <tr>
                    <td style="border: 1px solid;">{{ $no + 1 }}</td>
                    <td style="border: 1px solid;">{{ $item['bahasa'] }}</td>
                    <td style="border: 1px solid;">{{ $item['bicara'] }}</td>
                    <td style="border: 1px solid;">{{ $item['menulis'] }}</td>
                    <td style="border: 1px solid;">{{ $item['membaca'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <h3>Pelatihan</h3>
    <table style="width: 100%; border-collapse: collapse; border: 1px solid;">
        <thead>
            <tr>
                <th align="left" style="border: 1px solid;">No</th>
                <th align="left" style="border: 1px solid;">Jenis</th>
                <th align="left" style="border: 1px solid;">Lembaga</th>
                <th align="left" style="border: 1px solid;">Link Sertifikat</th>
                <th align="left" style="border: 1px solid;">Tahun</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($training as $no => $item)
                <tr>
                    <td style="border: 1px solid;">{{ $no + 1 }}</td>
                    <td style="border: 1px solid;">{{ $item['jenis_pelatihan'] }}</td>
                    <td style="border: 1px solid;">{{ $item['lembaga'] }}</td>
                    <td style="border: 1px solid;">{{ $item['link_sertifikat'] }}</td>
                    <td style="border: 1px solid;">{{ $item['tahun_pelatihan'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <h3>Pendidikan</h3>
    <table style="width: 100%; border-collapse: collapse; border: 1px solid;">
        <thead>
            <tr>
                <th align="left" style="border: 1px solid;">No</th>
                <th align="left" style="border: 1px solid;">Pendidikan</th>
                <th align="left" style="border: 1px solid;">Jurusan</th>
                <th align="left" style="border: 1px solid;">Tahun Masuk</th>
                <th align="left" style="border: 1px solid;">Tahun Lulus</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($education as $no => $item)
                <tr>
                    <td style="border: 1px solid;">{{ $no + 1 }}</td>
                    <td style="border: 1px solid;">{{ $item['pendidikan'] }}</td>
                    <td style="border: 1px solid;">{{ $item['jurusan'] }}</td>
                    <td style="border: 1px solid;">{{ $item['tahun_masuk'] }}</td>
                    <td style="border: 1px solid;">{{ $item['tahun_lulus'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <h3>Pengalaman Kerja</h3>
    <table style="width: 100%; border-collapse: collapse; border: 1px solid;">
        <thead>
            <tr>
                <th align="left" style="border: 1px solid;">No</th>
                <th align="left" style="border: 1px solid;">Nama Perusahaan</th>
                <th align="left" style="border: 1px solid;">Alamat Perusahaan</th>
                <th align="left" style="border: 1px solid;">Posisi</th>
                <th align="left" style="border: 1px solid;">Tahun Masuk</th>
                <th align="left" style="border: 1px solid;">Tahun Keluar</th>
                <th align="left" style="border: 1px solid;">Nama Atasan</th>
                <th align="left" style="border: 1px solid;">Alasan Keluar</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($experience as $no => $item)
                <tr>
                    <td style="border: 1px solid;">{{ $no + 1 }}</td>
                    <td style="border: 1px solid;">{{ $item['nama_perusahaan'] }}</td>
                    <td style="border: 1px solid;">{{ $item['alamat_perusahaan'] }}</td>
                    <td style="border: 1px solid;">{{ $item['posisi'] }}</td>
                    <td style="border: 1px solid;">{{ $item['tahun_masuk'] }}</td>
                    <td style="border: 1px solid;">{{ $item['tahun_keluar'] }}</td>
                    <td style="border: 1px solid;">{{ $item['nama_atasan'] }}</td>
                    <td style="border: 1px solid;">{{ $item['alasan_keluar'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <h3>Referensi</h3>
    <table style="width: 100%; border-collapse: collapse; border: 1px solid;">
        <thead>
            <tr>
                <th align="left" style="border: 1px solid;">No</th>
                <th align="left" style="border: 1px solid;">Nama</th>
                <th align="left" style="border: 1px solid;">Alamat</th>
                <th align="left" style="border: 1px solid;">No. Telp</th>
                <th align="left" style="border: 1px solid;">Pekerjaan</th>
                <th align="left" style="border: 1px solid;">Lama Mengenal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reference as $no => $item)
                <tr>
                    <td style="border: 1px solid;">{{ $no + 1 }}</td>
                    <td style="border: 1px solid;">{{ $item['nama'] }}</td>
                    <td style="border: 1px solid;">{{ $item['alamat'] }}</td>
                    <td style="border: 1px solid;">{{ $item['no_tlp'] }}</td>
                    <td style="border: 1px solid;">{{ $item['pekerjaan'] }}</td>
                    <td style="border: 1px solid;">{{ $item['lama_mengenal'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <h3>Kuesioner</h3>
    <p>Apakah anda pernah atau sedang menderita gangguan fisik
        atau penyakit?</p>
    <p><b>{{ YesOrNot($questioner['menderita_penyakit']) }}</b></p>
    <p>Apakah anda pernah diberhentikan dari pekerjaan anda
        sebelumnya ?</p>
    <p><b>{{ YesOrNot($questioner['diberhentikan_kerja']) }}</b></p>
    <p>Apakah anda pernah dihukum di pengadilan hukum di
        negara
        mana pun?</p>
    <p><b>{{ YesOrNot($questioner['di_hukum_pengadilan']) }}</b></p>
    <p>Apakah anda pernah ditahan oleh polisi?</p>
    <p><b>{{ YesOrNot($questioner['di_penjara']) }}</b></p>
    <p>Apakah anda dalam krisis keuangan? </p>
    <p><b>{{ YesOrNot($questioner['krisis_keuangan']) }}</b></p>
    <p>Apakah anda bersedia untuk kerja dinas luas kota? </p>
    <p><b>{{ YesOrNot($questioner['dinas_luar_kota']) }}</b></p>
    <p>Apakah anda bersedia ditempatkan diluar kota?</p>
    <p><b>{{ YesOrNot($questioner['bersedia_luar_kota']) }}</b></p>
    <p>Jika iya, sebutkan kota
        apa
        saja!</p>
    <p><b>{{ $questioner['rincian_kota'] }}</b></p>
    <p>Apakah masih ada ikatan/tanggungan dengan perusahaan
        anda
        saat ini?</p>
    <p><b>{{ YesOrNot($questioner['tanggungan_perusahaan']) }}</b></p>
    <p>Jika iya, berapa lama
        durasi yang tersisa?</p>
    <p><b>{{ $questioner['durasi_tanggungan'] }} Hari</b></p>
    <p>Usulan bergabung
        tanggal</p>
    <p><b>{{ $questioner['bergabung_tanggal'] }}</b></p>
    <p>Gaji yang
        diharapkan</p>
    <p><b>Rp {{ number_format($questioner['gaji_diharapkan'], 0, ',', '.') }}</b></p>
</body>

</html>
