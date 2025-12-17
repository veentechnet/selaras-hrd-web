<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Pinjaman</title>
</head>

<body>
    <div>
        <p align="right"><img src="{{ public_path('images/LOGO SH NEW PUTIH 3.png') }}" alt="selaras" /></p>
        <p align="right">Jl. Menur Pumpungan No.82, Menur Pumpungan, Kec.
            Sukolilo, Kota SBY, Jawa Timur 60118</p>
    </div>
    <p style="font-size: 20px;">Pengajuan Pinjaman</p>
    <div style="margin-top: 30px">
        <p>Nama : {{ $karyawan }}</p>
        <p>Jabatan : {{ $jabatan }}</p>
        <p>Divisi : {{ $divisi }}</p>
        <p>No. Pinjaman : {{ $no_pinjaman }}</p>
        <p>Jumlah Pinjaman : Rp {{ number_format($jumlah_pinjaman, 2, ',', '.') }}</p>
        <p>Alasan Pinjam : {{ $untuk_pembayaran }}</p>
        <p>Tenor : {{ $lama_cicilan }} Bulan</p>
        <hr/>
        @foreach ($bayarpinjaman as $idk => $items)
        <p>Angsuran ke-{{ $idk + 1 }} - {{ date_format(new DateTime($items['created_at']), 'd F Y') }} : </p>
        <p>
            Total Pembayaran : Rp {{ number_format($items['nominal_cicilan'], 2, ',', '.') }} 
            @if ($items['status'] == 1)
                (Terbayar)
            @else
                (Belum Terbayar)
            @endif
        </p>
        <p>Tanggal Bayar : {{ date_format(new DateTime($items['created_at']), 'd F Y') }}</p>
        <p>Tanggal Jatuh Tempo : {{ date_format(new DateTime($items['jatuh_tempo']), 'd F Y') }}</p>
        <hr/>
        @endforeach
    </div>
</body>

</html>
