@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Karyawan <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Daftar Penilaian Karyawan</span>
    </p>
@endsection
{{-- @section('top-navbar-right')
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
@endsection --}}
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Penilaian Karyawan</p>
                <p class="font-16 font-gray font-medium">Terdapat <span class="font-semibold font-blue-2">{{ count($eval) }}
                        Karyawan</span></p>
            </div>
            <a href="{{ url('karyawan-penilaian/form') }}"
                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</a>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-5">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">nama</th>
                        <th scope="col">penanggung jawab</th>
                        <th scope="col">status</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($eval as $item)
                        <tr>
                            <td>{{ $item->user->nama }} <br /> <span
                                    class="font-gray font-14 font-medium">{{ $item->user->jabatan->nama }}</span></td>
                            <td>
                                @isset($item->responsible->nama)
                                    {{ $item->responsible->nama }} <br /> <span
                                        class="font-gray font-14 font-medium">{{ $item->responsible->jabatan->nama }}
                                    </span>
                                @else
                                    -
                                @endisset
                            </td>
                            <td>
                                @switch($item->status)
                                    @case(0)
                                        <span
                                            class="background-purple-low-3 p-3 rounded-lg font-purple-2 font-12 font-medium block text-center">
                                            Pending</span>
                                    @break

                                    @case(1)
                                        <span
                                            class="background-red-2 p-3 rounded-lg font-red font-12 font-medium block text-center">
                                            Tidak Disetujui</span>
                                    @break

                                    @case(2)
                                        <span
                                            class="background-orange-low p-3 rounded-lg font-orange-3 font-12 font-medium block text-center">
                                            Dibatalkan</span>
                                    @break

                                    @case(3)
                                        <span
                                            class="background-forest-5 p-3 rounded-lg font-forest-2 font-12 font-medium block text-center">
                                            Disetujui</span>
                                    @break

                                    @default
                                @endswitch
                            </td>
                            <td class="flex flex-wrap space-x-2">
                                <a href="{{ url('detail-penilaian/' . $item->id) }}"
                                    class="background-blue py-3 px-5 rounded-lg text-white font-13 font-semibold">Detail</a>
                                @if ($item->status == 0)
                                    <a href="{{ url('update-penilaian/' . $item->id . '/3' . '/' . $item->id_user) }}"
                                        class="background-blue py-3 px-5 rounded-lg text-white font-13 font-semibold">Disetujui</a>
                                    <a href="{{ url('update-penilaian/' . $item->id . '/1' . '/' . $item->id_user) }}"
                                        onclick="return confirm('Anda Yakin Menolak Penilaian?')"
                                        class="background-red py-3 px-5 rounded-lg text-white font-13 font-semibold">Ditolak</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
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
                    "aaSorting": [],
                });

                $('#dropdown-employee').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
