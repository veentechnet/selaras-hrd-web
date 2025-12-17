@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Cuti <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Pengajuan Cuti</span>
    </p>
@endsection
@section('top-navbar-right')
    <div class="block">
        <ul class="flex flex-wrap space-x-2">
            <li>
                <select id="kategori"
                    class="py-3 px-5 w-52  rounded-lg border-blue-4 background-blue-4 background-select font-13 font-medium font-blue-2 block">
                    <option value="" @if ($category == 'all' || $category == '') selected @endif>Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ str_replace(' ', '~', $cat->nama) }}"
                            @if (str_replace('~', ' ', $category) == $cat->nama) selected @endif>
                            {{ $cat->nama }}</option>
                    @endforeach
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
            <li class="mt-3">
                <a href="{{ url('export-pengajuan-cuti/' . $date . '/' . $to . '/' . $category) }}"
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
                    Excel</a>
            </li>
        </ul>
    </div>
@endsection
@section('content')
    <div class="grid xl:grid-cols-3 xl:gap-7">
        <div class="w-full rounded-xl border-0 p-4 bg-white">
            <div class="flex flex-wrap justify-between items-center mx-auto">
                <div>
                    <p class="font-16 font-blue font-semibold">Cuti Tahunan</p>
                    <p class="font-12 font-gray font-medium">Tahun {{ date('Y') }}</p>
                </div>
            </div>
            <div class="pt-5">
                <p class="font-24 font-dark-2 font-bold">12 <span
                        class="font-12 font-gray font-medium ml-1">hari</span></p>
                {{-- <div class="background-purple-low rounded-full h-1.5 mt-5">
                    <div class="background-purple h-1.5 rounded-full" style="width: 45%"></div>
                </div> --}}
            </div>
        </div>
        <div class="w-full rounded-xl border-0 p-4 bg-white">
            <div class="flex flex-wrap justify-between items-center mx-auto">
                <div>
                    <p class="font-16 font-lake font-semibold">Total Cuti Terpakai</p>
                    <p class="font-12 font-gray font-medium">Tahun {{ date('Y') }}</p>
                </div>
            </div>
            <div class="pt-5">
                <p class="font-24 font-dark-2 font-bold">{{ $used }} <span
                        class="font-12 font-gray font-medium ml-1">hari</span></p>
                {{-- <div class="background-blue-low rounded-full h-1.5 mt-5">
                    <div class="background-lake h-1.5 rounded-full" style="width: 45%"></div>
                </div> --}}
            </div>
        </div>
        <div class="w-full rounded-xl border-0 p-4 bg-white">
            <div class="flex flex-wrap justify-between items-center mx-auto">
                <div>
                    <p class="font-16 font-orange-3 font-semibold">Total Sisa Cuti</p>
                    <p class="font-12 font-gray font-medium">Tahun {{ date('Y') }}</p>
                </div>
            </div>
            <div class="pt-5">
                <p class="font-24 font-dark-2 font-bold">{{ 12 - $used }} <span
                        class="font-12 font-gray font-medium ml-1">hari</span></p>
                {{-- <div class="background-orange-low rounded-full h-1.5 mt-5">
                    <div class="background-orange-2 h-1.5 rounded-full" style="width: 45%"></div>
                </div> --}}
            </div>
        </div>
    </div>
    <div class="w-full rounded-xl border-0 p-10 bg-white mt-7">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Pengajuan Cuti</p>
                <p class="font-16 font-gray font-medium">Terdapat <span class="font-semibold font-blue-2"
                        id="totalCuti"></span></p>
            </div>
            <div class="mt-3 xl:mt-0">
                <a href="{{ url('pengajuan-cuti/form') }}"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5 mr-3">Ajukan Cuti</a>
            </div>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Tanggal Permintaan</th>
                        <th scope="col">tanggal cuti</th>
                        <th scope="col">Tipe cuti</th>
                        <th scope="col">digantikan oleh</th>
                        <th scope="col">Catatan</th>
                        <th scope="col">Status</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php($totalCuti = 0)
                    @foreach ($leave as $izin)
                        @if ($category != 'all' && str_replace('~', ' ', $category) != $izin->category->nama)
                            @continue
                        @endif
                        <tr>
                            <td>{{ date_format(new DateTime($izin->created_at), 'l, d F Y') }}</td>
                            <td>{{ date_format(new DateTime($izin->tanggal_mulai), 'l, d F Y') }} -
                                {{ date_format((new DateTime($izin->tanggal_mulai))->modify('+' . $izin->lama_cuti . ' day'), 'l, d F Y') }}
                            </td>
                            <td>{{ $izin->category->nama }}</td>
                            <td>
                                @isset($izin->replace->nama)
                                    {{ $izin->replace->nama }}
                                @else
                                    -
                                @endisset
                            </td>
                            <td>{{ $izin->catatan }}</td>
                            <td>
                                @switch($izin->status)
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
                                            @if ($izin->acc_direksi == 1 && $izin->acc_hrd == 0)
                                                Menunggu Approve Direksi
                                            @elseif($izin->acc_hrd == 1 && $izin->acc_direksi == 0)
                                                Menunggu Approve Direksi
                                            @elseif($izin->acc_hrd == 1 && $izin->acc_direksi == 1)
                                                Disetujui
                                            @endif
                                        </span>
                                    @break

                                    @default
                                @endswitch
                            </td>
                            <td>
                                @if ($izin->status == 0)
                                    <a href="{{ url('update-pengajuan-cuti/' . $izin->id . '/2' . '/' . $izin->id_user) }}"
                                        class="background-red py-3 px-5 rounded-lg text-white font-13 font-semibold">Batalkan</a>
                                @endif
                            </td>
                        </tr>
                        @php($totalCuti++)
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            $(function() {
                @if ($date == 'today' && $to == 'today')
                    let start = moment().subtract(29, 'days');
                    let end = moment();
                @else
                    let start = moment('{{ $date }}');
                    let end = moment('{{ $to }}');
                @endif
                function cb(start, end) {
                    $('#filterDate span').html(start.format('DD/MM/YYYY') + ' - ' + end.format('DD/MM/YYYY'));
                }
                $('#filterDate').daterangepicker({
                    startDate: start,
                    endDate: end,
                    ranges: {
                        'Today': [moment(), moment()],
                        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                        'This Month': [moment().startOf('month'), moment().endOf('month')],
                        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                            'month').endOf('month')]
                    }
                }, cb);

                cb(start, end);

                $('#table').DataTable({
                    fixedColumns: true,
                    "aaSorting": [],
                });

                $('#totalCuti').html('{{ $totalCuti }} Cuti');

                $('#filterDate').on('apply.daterangepicker', function(ev, picker) {
                    location.href = "{{ url('pengajuan-cuti') }}/" + picker.startDate.format('YYYY-MM-DD') +
                        '/' + picker.endDate.format('YYYY-MM-DD') + '/' + $('#kategori').val();
                });

                $('#kategori').change(function(e) {
                    e.preventDefault();
                    location.href = "{{ url('pengajuan-cuti') }}/" + start.format('YYYY-MM-DD') + '/' + end
                        .format('YYYY-MM-DD') + '/' + $(
                            this).val();
                });

                $('#dropdown-cuti').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
