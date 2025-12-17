@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Report Interview
    </p>
@endsection
@section('top-navbar-right')
    <button type="button" class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
        Excel</button>
@endsection
@section('content')
    <div class="grid grid-cols-4 gap-7">
        <div class="w-full rounded-xl border-0 bg-white p-6">
            <div class="flex flex-wrap justify-between items-center mx-auto">
                <div>
                    <p class="font-14 font-gray font-medium mb-2">Pending</p>
                    <p class="font-dark-2 font-24 font-bold">20</p>
                </div>
                <button type="button" class="background-blue-2 py-3 px-5 rounded-lg text-white font-13 font-semibold">Lihat
                    Detail</button>
            </div>
        </div>
        <div class="w-full rounded-xl border-0 bg-white p-6">
            <div class="flex flex-wrap justify-between items-center mx-auto">
                <div>
                    <p class="font-14 font-gray font-medium mb-2">Approved</p>
                    <p class="font-dark-2 font-24 font-bold">20</p>
                </div>
                <button type="button" class="background-green py-3 px-5 rounded-lg text-white font-13 font-semibold">Lihat
                    Detail</button>
            </div>
        </div>
        <div class="w-full rounded-xl border-0 bg-white p-6">
            <div class="flex flex-wrap justify-between items-center mx-auto">
                <div>
                    <p class="font-14 font-gray font-medium mb-2">Rejected</p>
                    <p class="font-dark-2 font-24 font-bold">20</p>
                </div>
                <button type="button" class="background-orange py-3 px-5 rounded-lg text-white font-13 font-semibold">Lihat
                    Detail</button>
            </div>
        </div>
        <div class="w-full rounded-xl border-0 bg-white p-6">
            <div class="flex flex-wrap justify-between items-center mx-auto">
                <div>
                    <p class="font-14 font-gray font-medium mb-2">Withdrawn</p>
                    <p class="font-dark-2 font-24 font-bold">20</p>
                </div>
                <button type="button" class="background-orange-2 py-3 px-5 rounded-lg text-white font-13 font-semibold">Lihat
                    Detail</button>
            </div>
        </div>
    </div>
    <div class="w-full rounded-xl border-0 p-12 bg-white mt-7">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-2 font-semibold">Open Recruitment</p>
                <p class="font-12 font-gray-2 font-medium mt-2">Lebih dari 50 lowongan yang telah dibuka</p>
            </div>
            <div>
                <ul class="flex flex-wrap text-center">
                    <li>
                        <a href="#" class="inline-block py-3 px-4 rounded-lg font-12 font-gray font-semibold">Hari</a>
                    </li>
                    <li class="mx-1">
                        <a href="#"
                            class="inline-block py-3 px-4 rounded-lg font-12 font-gray font-semibold">Bulan</a>
                    </li>
                    <li>
                        <a href="#"
                            class="inline-block py-3 px-4 background-blue text-white font-12 rounded-lg active"
                            aria-current="page">Tahun</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="pt-5">
            <canvas id="chartRecruitment"></canvas>
        </div>
    </div>
    @push('scripts')
        <script src="{{ url('/js/chart/dashboard/openrecruitment.js') }}"></script>
    @endpush
@endsection
