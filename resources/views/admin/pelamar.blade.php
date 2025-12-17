@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Dashboard <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Hiring</span>
    </p>
@endsection
{{-- @section('top-navbar-right')
    <div class="block">
        <ul class="flex space-x-2">
            <li>
                <select id="rating"
                    class="p-2 w-28 rounded-lg border-blue-4 background-blue-4 background-select font-13 font-medium font-blue-2 block">
                    <option selected>Rating</option>
                    <option value="Tes">Tes</option>
                </select>
            </li>
            <li>
                <select id="bagian"
                    class="p-2 w-28 rounded-lg border-blue-4 background-blue-4 background-select font-13 font-medium font-blue-2 block">
                    <option selected>Bagian</option>
                    <option value="Tes">Tes</option>
                </select>
            </li>
            <li>
                <select id="proses"
                    class="p-2 w-28 rounded-lg border-blue-4 background-blue-4 background-select font-13 font-medium font-blue-2 block">
                    <option selected>Proses</option>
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
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold" data-modal-toggle="denied-modal">Export
                    Excel</button>
            </li>
        </ul>
    </div>
@endsection --}}
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Pelamar</p>
                <p class="font-16 font-gray font-medium">Terdapat <span
                        class="font-semibold font-blue-2">{{ count($pelamar) }}
                        Pelamar</span></p>
            </div>
            {{-- <button type="button"
                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</button> --}}
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Nama Pelamar</th>
                        {{-- <th scope="col">Rating</th> --}}
                        {{-- <th scope="col">Proses</th> --}}
                        <th scope="col">Jabatan yang Dilamar</th>
                        <th scope="col">tanggal Pengajuan</th>
                        <th scope="col">No. HP</th>
                        <th scope="col">Alamat</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pelamar as $item)
                        @isset($item->karir)
                            <tr>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->karir->nama }}</td>
                                <td>{{ date_format(new DateTime($item->created_at), 'l, d F Y') }}</td>
                                <td>{{ $item->no_hp }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td><a href="{{ url('pelamar-download/' . $item->id) }}"
                                        class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Download
                                        PDF</a></td>
                            </tr>
                        @endisset
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="denied-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold text-center">Hapus Data Pelamar</p>
                    <hr class="my-5" />
                    <form action="" method="post">
                        <div class="mb-8">
                            <p class="font-14 font-dark-2 font-normal text-center">Apakah kamu yakin menghapus data ini ?
                            </p>
                        </div>
                        <div class="flex flex-wrap justify-end">
                            <button type="button"
                                class="font-dark-2 background-gray font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="denied-modal">Batal</button>
                            <button type="submit"
                                class="font-red background-red-2 font-semibold font-14 rounded-lg py-3 px-5">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="detail-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-md h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-toggle="detail-modal">
                    <i class="fa-solid fa-xmark font-20 font-dark-2"></i>
                </button>
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold">Detail Pelamar</p>
                    <hr class="my-5" />
                    <ul>
                        <li class="py-2 w-full font-dark-2 font-14 font-normal"><i
                                class="fa-solid fa-envelope text-lg mr-3"></i> Email Pelamar</li>
                        <li class="py-2 w-full font-dark-2 font-14 font-normal"><i
                                class="fa-brands fa-whatsapp text-lg mr-3"></i> Whatsapp Pelamar</li>
                        <li class="py-2 w-full font-dark-2 font-14 font-normal"><i
                                class="fa-solid fa-pen-to-square text-lg mr-3"></i> Detail Pelamar</li>
                        <li class="py-2 w-full font-dark-2 font-14 font-normal"><i
                                class="fa-solid fa-trash-can text-lg mr-3"></i> Hapus</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div id="detail-progress-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-md h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-toggle="detail-progress-modal">
                    <i class="fa-solid fa-xmark font-20 font-dark-2"></i>
                </button>
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold">Detail Proses</p>
                    <hr class="my-5" />
                    <ul>
                        <li class="py-2 w-full font-dark-2 font-14 font-normal"><i
                                class="fa-solid fa-circle-check text-2xl mr-3 font-green"></i> New Applied</li>
                        <li class="py-2 w-full font-dark-2 font-14 font-normal"><i
                                class="fa-solid fa-circle-check text-2xl mr-3 font-green"></i> Screening</li>
                        <li class="py-2 w-full font-forest-1 font-14 font-normal"><span
                                class="circle background-forest-1 text-white p-1 mr-2">3</span> Design Chellange</li>
                        <li class="py-2 w-full font-gray font-14 font-normal"><span
                                class="circle background-gray-3 text-white p-1 mr-2">4</span> Interview</li>
                        <li class="py-2 w-full font-gray font-14 font-normal"><span
                                class="circle background-gray-3 text-white p-1 mr-2">5</span> Test</li>
                        <li class="py-2 w-full font-gray font-14 font-normal"><span
                                class="circle background-gray-3 text-white p-1 mr-2">6</span> Hire</li>
                    </ul>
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
                    fixedColumns: true,
                    'aaSorting': []
                });

                $('#dropdown-hiring').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
