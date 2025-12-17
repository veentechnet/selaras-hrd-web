@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Karyawan <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Persetujuan Karyawan</span>
    </p>
@endsection
@section('top-navbar-right')
    <div class="block">
        <ul class="flex space-x-2">
            <li>
                <select id="kategori"
                    class="p-2 w-28 rounded-lg border-blue-4 background-blue-4 background-select font-13 font-medium font-blue-2 block">
                    <option selected>Kategori</option>
                    <option value="Tes">Tes</option>
                </select>
            </li>
            <li>
                <select id="job"
                    class="p-2 w-44 rounded-lg border-blue-4 background-blue-4 background-select font-13 font-medium font-blue-2 block">
                    <option selected>Software Engineer</option>
                    <option value="Tes">Tes</option>
                </select>
            </li>
            <li>
                <div id="filterDate"
                    class="order-blue-4 background-blue-4 py-3 px-5 rounded-lg font-blue-2 font-13 font-semibold cursor-pointer">
                    <i class="fa-solid fa-calendar-days mr-3"></i>
                    <span></span>
                    <i class="fa-solid fa-angle-down ml-3"></i>
                </div>
            </li>
            <li>
                <button type="button" class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold"
                    data-modal-toggle="denied-modal">Export
                    Excel</button>
            </li>
        </ul>
    </div>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Persetujuan Permintaan Karyawan</p>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Divisi</th>
                        <th scope="col">Tanggal Dibutuhkan</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Permintaan</th>
                        <th scope="col">alasan</th>
                        <th scope="col">aksi</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div id="detail-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-toggle="detail-modal">
                    <i class="fa-solid fa-xmark font-20 font-dark-2"></i>
                </button>
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold">Detail Karyawan</p>
                    <hr class="my-5" />
                    <div class="flex flex-wrap justify-between items-center mx-auto">
                        <div class="flex flex-wrap">
                            <div><i class="fa-solid fa-note-sticky font-blue text-xl mt-2"></i></div>
                            <div class="ml-4">
                                <p class="font-12 font-medium font-dark-2">Membutuhkan posisi</p>
                                <p class="font-16 font-medium font-dark-2 mt-1">UI/UX Desginer</p>
                            </div>
                        </div>
                        <div
                            class="inline-flex items-center font-13 font-medium font-green-2 background-green-2 p-2 rounded">
                            Disetujui
                        </div>
                    </div>
                    <div class="flex flex-wrap justify-between items-center mx-auto mt-5">
                        <p class="font-13 font-dark-2 font-medium mb-3">Jumlah</p>
                        <p class="font-12 font-dark-2 font-medium mb-3">2 Orang</p>
                    </div>
                    <div class="flex flex-wrap justify-between items-center mx-auto">
                        <p class="font-13 font-dark-2 font-medium mb-3">Tanggal Dibutuhkan</p>
                        <p class="font-12 font-dark-2 font-medium mb-3">24/05/2019</p>
                    </div>
                    <p class="font-13 font-dark-2 font-medium mb-3">Alasan Kebutuhan Karyawan</p>
                    <p class="font-12 font-dark-2 font-medium mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Vestibulum, aliquet pharetra vel pellentesque sed malesuada. Nunc augue vitae viverra est nunc,
                        mattis magna sit pretium.</p>
                    <hr class="my-5" />
                    <p class="font-gray font-14 font-medium mb-3">Kualifikasi</p>
                    <div class="grid grid-cols-2">
                        <p class="font-14 font-dark-2 font-medium mb-4">Umur</p>
                        <p class="font-12 font-dark-2 font-medium mb-4">25 Tahun</p>
                        <p class="font-14 font-dark-2 font-medium mb-4">Pendidikan</p>
                        <p class="font-12 font-dark-2 font-medium mb-4">S1 Sistem Informasi</p>
                        <p class="font-14 font-dark-2 font-medium mb-4">Pengalaman</p>
                        <p class="font-12 font-dark-2 font-medium mb-4">Magang Tokped </p>
                        <p class="font-14 font-dark-2 font-medium mb-4">Hardskill</p>
                        <p class="font-12 font-dark-2 font-medium mb-4">Desainer</p>
                        <p class="font-14 font-dark-2 font-medium mb-4">Softskill</p>
                        <p class="font-12 font-dark-2 font-medium mb-4">Desainer</p>
                        <p class="font-14 font-dark-2 font-medium mb-4">Kemampuan Bahasa</p>
                        <p class="font-12 font-dark-2 font-medium mb-4">Bahasa Inggris</p>
                        <p class="font-14 font-dark-2 font-medium mb-4">Ruang Lingkup Pekerjaan </p>
                        <p class="font-12 font-dark-2 font-medium mb-4">Tidak Ada</p>
                    </div>
                    <p class="font-13 font-dark-2 font-medium mb-3">Uraian/Tanggung Jawab Pekerjaan</p>
                    <p class="font-12 font-dark-2 font-medium mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Vestibulum, aliquet pharetra vel pellentesque sed malesuada. Nunc augue vitae viverra est nunc,
                        mattis magna sit pretium.</p>
                    <hr class="my-5" />
                    <p class="font-gray font-14 font-medium mb-3">Persetujuan</p>
                    <div class="grid grid-cols-2">
                        <p class="font-14 font-dark-2 font-medium mb-4">Diajukan oleh</p>
                        <p class="font-12 font-dark-2 font-medium mb-4">Jessica</p>
                        <p class="font-14 font-dark-2 font-medium mb-4">Diterima oleh</p>
                        <p class="font-12 font-dark-2 font-medium mb-4">Manager HRD</p>
                        <p class="font-14 font-dark-2 font-medium mb-4">Disetujui/Ditolak</p>
                        <p class="font-12 font-dark-2 font-medium mb-4">Direktur</p>
                    </div>
                    <hr class="my-5" />
                    <div class="grid grid-cols-2 gap-x-7">
                        <button type="button"
                            class="background-blue-2 py-3 px-5 rounded-lg text-white font-13 font-semibold w-full">Disetujui</button>
                        <button type="button"
                            class="background-red py-3 px-5 rounded-lg text-white font-13 font-semibold w-full">Tolak</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="denied-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold text-center">Form Alasan Tidak Disetujui</p>
                    <hr class="my-5" />
                    <form action="" method="post">
                        <div class="mb-10">
                            <label for="description" class="font-16 font-medium font-dark-2 block mb-3">Alasan</label>
                            <textarea id="description" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                placeholder="Masukkan Alasan" required></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-7">
                            <button type="button"
                                class="font-orange-2 border-orange bg-white font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="denied-modal">Kembali</button>
                            <button type="submit"
                                class="text-white background-orange font-semibold font-14 rounded-lg py-3 px-5">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(function() {
                let start = moment();

                function cb(start) {
                    $('#filterDate span').html(start.format('DD/MM/YYYY'));
                }
                $('#filterDate').daterangepicker({
                    locale: {
                        format: 'DD/MM/YYYY',
                    },
                    singleDatePicker: true,
                    showDropdowns: true,
    
                    maxYear: parseInt(moment().format('YYYY'), 10)
                }, cb);

                cb(start);

                $('#table').DataTable({
                    fixedColumns: true
                });
            });
        </script>
    @endpush
@endsection
