@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Proses Penggajian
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
                <button type="button"
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
                    Excel</button>
            </li>
        </ul>
    </div>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Proses Penggajian</p>
                <p class="font-16 font-gray font-medium">Terdapat lebih dari <span class="font-semibold font-blue-2">10
                        Slip Gaji</span></p>
            </div>
            <button type="button"
                class="text-white background-blue-2 font-semibold font-14 rounded-lg py-3 px-5">Kirim Slip</button>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Karyawan</th>
                        <th scope="col">Tanggal GAJIAN</th>
                        <th scope="col">Lembur</th>
                        <th scope="col">denda</th>
                        <th scope="col">cicilan</th>
                        <th scope="col">Total GAJI</th>
                        <th scope="col">Status</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    {{-- <div id="denied-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold text-center">Alasan Mengapa Tidak Disetujui</p>
                    <hr class="my-5" />
                    <form action="" method="post">
                        <div class="mb-10">
                            <label for="description" class="font-16 font-medium font-dark-2 block mb-3">Keterangan</label>
                            <textarea id="description" rows="4" class="background-gray border border-gray-300 rounded-lg font-14 w-full"
                                placeholder="Masukkan keterangan" required></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-7">
                            <button type="button"
                                class="font-blue-2 border-blue bg-white font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="denied-modal">Kembali</button>
                            <button type="submit"
                                class="text-white background-blue-5 font-semibold font-14 rounded-lg py-3 px-5">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> --}}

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
