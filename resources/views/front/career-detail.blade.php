@extends('app')
@section('content')
    @include('front.topbar')
    <div class="rounded-b-xl border-0 py-10 px-5 bg-white mx-10 my-5 xl:mx-40 xl:my-20 grid xl:grid-cols-4">
        <div class="mr-10 mt-5"><img src="{{ url('Karir/'.$career->url_image) }}" class="w-fullr" alt="Selaras Husada" /></div>
        <div class="flex-auto col-span-3">
            <div class="flex flex-wrap items-center justify-between">
                <div>
                    <p class="font-28 font-dark-2 font-semibold">{{ $career->nama }}</p>
                    {{-- <p class="font-16 font-dark-2 font-normal mt-2">Surabaya</p> --}}
                </div>
                <a href="{{ url('career/daftar') }}"
                    class="text-white background-blue font-semibold font-14 rounded-lg py-3 px-5">DAFTAR</a>
            </div>
            <hr class="my-10" />
            <div class="grid xl:grid-cols-3 xl:gap-3">
                <div>
                    <p class="font-18 font-gray-2 font-medium">Tanggal Posting</p>
                    <p class="font-20 font-dark-2 font-semibold mt-2">{{ date_format(new DateTime($career->created_at), 'l, d F Y') }}</p>
                </div>
                <div>
                    <p class="font-18 font-gray-2 font-medium">Tipe Karyawan</p>
                    <p class="font-20 font-dark-2 font-semibold mt-2">{{ $career->jenis->nama }}</p>
                </div>
                <div>
                    <p class="font-18 font-gray-2 font-medium">Rentang pengalaman</p>
                    <p class="font-20 font-dark-2 font-normal mt-2">{{ $career->min_pengalaman }} tahun - {{ $career->max_pengalaman }} tahun</p>
                </div>
            </div>
        </div>
    </div>
    <div class="rounded-b-xl border-0 p-7 bg-white xl:mx-40 mb-20">
        <p class="font-18 font-dark-2 font-medium">Job Description</p>
        <p class="font-14 font-dark-2 font-normal mt-2">{{ $career->job_desc }}</p>
        <p class="font-18 font-dark-2 font-medium mt-10">Job Requirements</p>
        <p class="font-14 font-dark-2 font-normal mt-2">{{ $career->job_rec }}</p>
    </div>
@endsection
