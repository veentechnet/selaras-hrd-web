<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <p align="right">FHR-09a Daftar Karyawan</p>
    <p align="right"><img src="{{ public_path('images/LOGO SH NEW PUTIH 3.png') }}" alt="selaras" /></p>
    <p align="right">Jl. Menur Pumpungan No.82, Menur Pumpungan, Kec.
        Sukolilo, Kota SBY, Jawa Timur 60118</p>
    <hr />
    <h2 align="center">Daftar Karyawan</h2>
    @isset($user['url_image'])
    <img src="{{ public_path($user['id'].'/profile/'.$user['url_image']) }}" alt="selaras" width="100px" /><br/><br/>
    @else
    <h4>Tidak Ada Data Foto</h4>
    @endisset
    <table>
        <tbody>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>{{ $user['jabatan']['nama'] }}</td>
            </tr>
            <tr>
                <td>Divisi</td>
                <td>:</td>
                <td>{{ $user['divisi']['nama'] }}</td>
            </tr>
            <tr>
                <td>Nama Lengkap</td>
                <td>:</td>
                <td>{{ $user['nama'] }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>:</td>
                <td>{{ $user['email'] }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>{{ $user['alamat'] }}</td>
            </tr>
            <tr>
                <td>No. HP</td>
                <td>:</td>
                <td>{{ $user['no_hp'] }}</td>
            </tr>
            <tr>
                <td>Tanggal Aktif</td>
                <td>:</td>
                <td>@isset($user['detail']['tgl_aktif']) {{ date('d-m-Y', strtotime($user['detail']['tgl_aktif'])) }} @else - @endisset</td>
            </tr>
            <tr>
                <td>Jenis Kontrak</td>
                <td>:</td>
                <td>@isset($user['detail']['id_kontrak']) {{ $user['detail']['kontrak']['nama'] }} @else - @endisset</td>
            </tr>
            <tr>
                <td>Area</td>
                <td>:</td>
                <td>@isset($user['detail']['id_area']) {{ $user['detail']['area']['nama'] }} @else - @endisset</td>
            </tr>
            <tr>
                <td>Role Web</td>
                <td>:</td>
                <td>{{ $user['role_web']['nama_role'] }}</td>
            </tr>
            <tr>
                <td>Role Aplikasi</td>
                <td>:</td>
                <td>{{ $user['role_aplikasi']['nama_role'] }}</td>
            </tr>
            <tr>
                <td>Jadwal</td>
                <td>:</td>
                <td>@isset($user['detail']['id_jadwal']) {{ $user['detail']['jadwal']['shift']['nama'] }} @else - @endisset</td>
            </tr>
            <tr>
                <td>Lama Kontrak</td>
                <td>:</td>
                <td>@isset($user['detail']['lama_kontrak']) {{ $user['detail']['lama_kontrak'] }} Bulan @else - @endisset</td>
            </tr>
            <tr>
                <td>Gaji Pokok</td>
                <td>:</td>
                <td>@isset($user['detail']['gaji_pokok']) Rp {{ number_format($user['detail']['gaji_pokok'], 2,  ',', '.') }} @else - @endisset</td>
            </tr>
            <tr>
                <td>Nama Rekening</td>
                <td>:</td>
                <td>@isset($user['detail']['nama_rekening']) {{ $user['detail']['nama_rekening'] }} @else - @endisset</td>
            </tr>
            <tr>
                <td>No. Rekening</td>
                <td>:</td>
                <td>@isset($user['detail']['no_rekening']) {{ $user['detail']['no_rekening'] }} @else - @endisset</td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>:</td>
                <td>@isset($user['detail']['nip']) {{ $user['detail']['nip'] }} @else - @endisset</td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>:</td>
                <td>@isset($user['detail']['nik']) {{ $user['detail']['nik'] }} @else - @endisset</td>
            </tr>
            <tr>
                <td>NPWP</td>
                <td>:</td>
                <td>@isset($user['detail']['no_rekening']) {{ $user['detail']['no_rekening'] }} @else - @endisset</td>
            </tr>
        </tbody>
    </table>
</body>
</html>