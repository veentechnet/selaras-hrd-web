<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Slip Gaji</title>
</head>

<body>
    <div>
        <p align="right"><img src="{{ public_path('images/LOGO SH NEW PUTIH 3.png') }}" alt="selaras" /></p>
        <p align="right">Jl. Menur Pumpungan No.82, Menur Pumpungan, Kec.
            Sukolilo, Kota SBY, Jawa Timur 60118</p>
    </div>
    <p style="font-size: 20px;">Slip Gaji</p>
    <table style="width: 100%; margin-top: 30px">
        <tr>
            <td>Tanggal</td>
            <td align="right">{{ $karyawan }}</td>
        </tr>
        <tr>
            <td>{{ date_format(new DateTime($created_at), 'l, d F Y') }}</td>
            <td align="right">{{ $jabatan }}</td>
        </tr>
    </table>
    <hr />
    <table style="width: 100%">
        <tr>
            <td>Gaji Pokok</td>
            <td align="right">Rp {{ number_format($gaji_pokok, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Uang Lembur</td>
            <td align="right">Rp {{ number_format($lembur, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Denda Keterlambatan</td>
            <td align="right" style="color: #FC5F35;">Rp {{ number_format($denda, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Cicilan</td>
            <td align="right" style="color: #FC5F35;">Rp {{ number_format($cicilan, 2, ',', '.') }}</td>
        </tr>
    </table>
    <hr />
    <table style="width: 100%">
        <tr>
            <td>Tanggal</td>
            <td align="right">Total Jumlah</td>
        </tr>
        <tr>
            <td>{{ date_format(new DateTime($tgl_gajian), 'l, d F Y') }}</td>
            <td align="right">Rp {{ number_format($total_gaji, 2, ',', '.') }}</td>
        </tr>
    </table>
</body>

</html>
