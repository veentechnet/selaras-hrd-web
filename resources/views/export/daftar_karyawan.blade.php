<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Karyawan</title>
</head>

<body>
    <p align="right">FHR-09a Daftar Karyawan</p>
    <p align="right"><img src="{{ public_path('images/LOGO SH NEW PUTIH 3.png') }}" alt="selaras" /></p>
    <p align="right">Jl. Menur Pumpungan No.82, Menur Pumpungan, Kec.
        Sukolilo, Kota SBY, Jawa Timur 60118</p>
    <hr />
    <h2 align="center">Daftar Karyawan</h2>
    <table style="margin-top: 20px; width: 100%; border-collapse: collapse; border: 1px solid;">
        <thead>
            <tr>
                <th align="left" style="border: 1px solid;">Nama</th>
                <th align="left" style="border: 1px solid;">Jenis Kelamin</th>
                <th align="left" style="border: 1px solid;">Email</th>
                <th align="left" style="border: 1px solid;">No. HP</th>
                <th align="left" style="border: 1px solid;">Jabatan</th>
                <th align="left" style="border: 1px solid;">Divisi</th>
                <th align="left" style="border: 1px solid;">Tanggal aktif</th>
                <th align="left" style="border: 1px solid;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $item)
                @if ($empFilter == 'resign')
                    @isset($item['resign'])
                        @if ($item['resign']['status'] == 3)
                            <tr>
                                <td style="border: 1px solid;">{{ $item['nama'] }}</td>
                                <td style="border: 1px solid;">{{ $item['jenis_kelamin'] }}</td>
                                <td style="border: 1px solid;">{{ $item['email'] }}</td>
                                <td style="border: 1px solid;">{{ $item['no_hp'] }}</td>
                                <td style="border: 1px solid;">{{ $item['jabatan']['nama'] }}</td>
                                <td style="border: 1px solid;">{{ $item['divisi']['nama'] }}</td>
                                <td style="border: 1px solid;">
                                    @isset($item['detail']['tgl_aktif'])
                                        {{ date_format(new DateTime($item['detail']['tgl_aktif']), 'd F Y') }}
                                    @endisset
                                </td>
                                <td style="border: 1px solid;">
                                    @isset($item['resign'])
                                        @if ($item['resign']['status'] == 3)
                                            Resign
                                        @else
                                            Aktif
                                        @endif
                                    @else
                                        Aktif
                                    @endisset
                                </td>
                            </tr>
                        @endif
                    @else
                        @continue
                    @endisset
                @elseif($empFilter == 'aktif')
                    @isset($item['resign'])
                        @if ($item['resign']['status'] == 3)
                            @continue
                        @endif
                    @endisset
                    <tr>
                        <td style="border: 1px solid;">{{ $item['nama'] }}</td>
                        <td style="border: 1px solid;">{{ $item['jenis_kelamin'] }}</td>
                        <td style="border: 1px solid;">{{ $item['email'] }}</td>
                        <td style="border: 1px solid;">{{ $item['no_hp'] }}</td>
                        <td style="border: 1px solid;">{{ $item['jabatan']['nama'] }}</td>
                        <td style="border: 1px solid;">{{ $item['divisi']['nama'] }}</td>
                        <td style="border: 1px solid;">
                            @isset($item['detail']['tgl_aktif'])
                                {{ date_format(new DateTime($item['detail']['tgl_aktif']), 'd F Y') }}
                            @endisset
                        </td>
                        <td style="border: 1px solid;">
                            @isset($item['resign'])
                                @if ($item['resign']['status'] == 3)
                                    Resign
                                @else
                                    Aktif
                                @endif
                            @else
                                Aktif
                            @endisset
                        </td>
                    </tr>
                @else
                    <tr>
                        <td style="border: 1px solid;">{{ $item['nama'] }}</td>
                        <td style="border: 1px solid;">{{ $item['jenis_kelamin'] }}</td>
                        <td style="border: 1px solid;">{{ $item['email'] }}</td>
                        <td style="border: 1px solid;">{{ $item['no_hp'] }}</td>
                        <td style="border: 1px solid;">{{ $item['jabatan']['nama'] }}</td>
                        <td style="border: 1px solid;">{{ $item['divisi']['nama'] }}</td>
                        <td style="border: 1px solid;">
                            @isset($item['detail']['tgl_aktif'])
                                {{ date_format(new DateTime($item['detail']['tgl_aktif']), 'd F Y') }}
                            @endisset
                        </td>
                        <td style="border: 1px solid;">
                            @isset($item['resign'])
                                @if ($item['resign']['status'] == 3)
                                    Resign
                                @else
                                    Aktif
                                @endif
                            @else
                                Aktif
                            @endisset
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</body>

</html>
