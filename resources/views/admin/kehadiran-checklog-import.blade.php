@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Kehadiran <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Kehadiran Check Log</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-24 font-dark-6 font-semibold" align="center">Kehadiran Check Log</p>
        <div class="py-20 px-40">
            <div class="flex justify-center items-center w-full">
                <label for="import-file"
                    class="flex flex-col justify-center items-center w-full h-64 bg-white rounded-lg border-2 border-gray-300 border-dashed cursor-pointer">
                    <div class="flex flex-col justify-center items-center pt-5 pb-6">
                        <i class="fa-solid fa-upload font-gray-2 text-5xl"></i>
                        <p class="mb-2 font-20 font-semibold font-dark-6 mt-5">Import Kehadiran</p>
                        <p class="font-18 font-normal font-gray-2" id="fileImport">File kehadiran yang diimport harus berupa file excel</p>
                    </div>
                    <input id="import-file" type="file" class="hidden" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" />
                </label>
            </div>
            <div class="flex justify-center mt-20">
                <button type="submit"
                    class="background-blue-5 py-3 px-5 rounded-lg text-white font-14 font-semibold w-52">Import
                    File</button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('import-file').onchange = function() {
                $('#fileImport').html(this.value.replace(/.*[\/\\]/, ''));
            };
        </script>
    @endpush
@endsection
