@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Slip Gaji
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <p class="font-29-5 font-dark font-bold mb-10">Slip Gaji</p>
            <div>
                <p align="right"><img src="{{ url('images/LOGO SH NEW PUTIH 3.png') }}" alt="selaras" /></p>
                <p class="font-12 font-dark-2 font-medium text-right mt-3">Jl. Menur Pumpungan No.82, Menur Pumpungan, Kec.
                    Sukolilo, Kota SBY, Jawa Timur 60118</p>
            </div>
        </div>
        <hr class="my-7" />
        <div class="flex flex-wrap justify-between items-center mx-auto mb-10">
            <div>
                <p class="font-14 font-dark font-medium mb-3">Tanggal</p>
                <p class="font-13 font-dark font-medium">{{ date_format(new DateTime($salary->created_at), 'l, d F Y') }}
                </p>
            </div>
            <div>
                <p class="font-14 font-dark-2 font-medium mb-3" align="right">{{ $salary->user->nama }}</p>
                <p class="font-13 font-gray-2 font-medium" align="right">{{ $salary->user->jabatan->nama }}</p>
            </div>
        </div>
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <p class="font-13 font-gray font-medium">Keterangan</p>
            <p class="font-13 font-gray font-medium">Jumlah</p>
        </div>
        <hr class="my-7" />
        <div class="flex flex-wrap justify-between items-center mx-auto mb-3">
            <p class="font-12 font-dark-2 font-medium">Gaji Pokok</p>
            <p class="font-13 font-dark-2 font-medium">Rp {{ number_format($salary->gaji_pokok, 2, ',', '.') }}</p>
        </div>
        <div class="flex flex-wrap justify-between items-center mx-auto mb-3">
            <p class="font-12 font-dark-2 font-medium">Uang Lembur</p>
            <p class="font-13 font-dark-2 font-medium">Rp {{ number_format($salary->lembur, 2, ',', '.') }}</p>
        </div>
        <div class="flex flex-wrap justify-between items-center mx-auto mb-3">
            <p class="font-12 font-dark-2 font-medium">Denda Keterlambatan</p>
            <p class="font-13 font-orange-2 font-medium">Rp {{ number_format($salary->denda, 2, ',', '.') }}</p>
        </div>
        <div class="flex flex-wrap justify-between items-center mx-auto mb-3">
            <p class="font-12 font-dark-2 font-medium">Cicilan</p>
            <p class="font-13 font-orange-2 font-medium">Rp {{ number_format($salary->cicilan, 2, ',', '.') }}</p>
        </div>
        <div class="background-gray-2 rounded-xl px-3 py-7 my-10">
            <div class="flex flex-wrap justify-between items-center mx-auto">
                <p class="font-13 font-gray font-medium">Tanggal</p>
                <p class="font-13 font-gray font-medium">TOTAL JUMLAH</p>
            </div>
            <hr class="my-5" />
            <div class="flex flex-wrap justify-between items-center mx-auto">
                <p class="font-13 font-dark-2 font-medium">{{ date_format(new DateTime($salary->tgl_gajian), 'l, d F Y') }}
                </p>
                <p class="font-20 font-dark-2 font-semibold">Rp {{ number_format($salary->total_gaji, 2, ',', '.') }}</p>
            </div>
        </div>
        <div class="flex justify-end flex-wrap mt-10">
            {{-- <button type="button"
                class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2">Kembali</button> --}}
            <a href="{{ url('slipgaji-download/' . $salary->id) }}"
                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Unduh</a>
        </div>
    </div>
@endsection
