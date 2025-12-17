@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Lembur <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Pengajuan Lembur</span>
    </p>
@endsection
@section('top-navbar-right')
    <div class="block">
        <ul class="flex flex-wrap space-x-2">
            <li>
                <div id="filterDate"
                    class="order-blue-4 background-blue-4 py-3 px-5 rounded-lg font-blue-2 font-13 font-semibold cursor-pointer">
                    <i class="fa-solid fa-calendar-days mr-3"></i>
                    <span></span>
                    <i class="fa-solid fa-angle-down ml-3"></i>
                </div>
            </li>
            <li class="mt-3">
                <a href="{{ url('export-pengajuan-lembur/' . $date . '/' . $to . '/' . $position) }}"
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
                    Excel</a>
            </li>
        </ul>
    </div>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Pengajuan Lembur</p>
                <p class="font-16 font-gray font-medium">Terdapat <span
                        class="font-semibold font-blue-2">{{ count($overtime) }}
                        Lembur</span></p>
            </div>
            <a href="{{ url('pengajuan-lembur/form') }}"
                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</a>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Tanggal Permintaan</th>
                        <th scope="col">Tanggal LEMBUR</th>
                        <th scope="col">Penanggung Jawab</th>
                        <th scope="col">Catatan</th>
                        <th scope="col">Status</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($overtime as $lembur)
                        @if ($position != 'all' && $position != $lembur->user->jabatan->nama)
                            @continue
                        @endif
                        <tr>
                            <td>{{ date_format(new DateTime($lembur->created_at), 'l, d F Y') }}</td>
                            <td>{{ date_format(new DateTime($lembur->tgl), 'l, d F Y') }} <br /><span
                                    class="font-gray font-14 font-medium">{{ $lembur->jam_mulai }} WIB -
                                    {{ $lembur->jam_akhir }} WIB</span></td>
                            <td>
                                @isset($lembur->responsible->nama)
                                    {{ $lembur->responsible->nama }}
                                @else
                                    -
                                @endisset
                            </td>
                            <td>{{ $lembur->catatan }}</td>
                            <td>
                                @switch($lembur->status)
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
                            <td>
                                @if ($lembur->status == 0)
                                    <a href="{{ url('update-pengajuan-lembur/' . $lembur->id . '/2' . '/' . $lembur->id_user) }}"
                                        class="background-red py-3 px-5 rounded-lg text-white font-13 font-semibold">Batalkan</a>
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

                $('#filterDate').on('apply.daterangepicker', function(ev, picker) {
                    location.href = "{{ url('pengajuan-lembur') }}/" + picker.startDate.format('YYYY-MM-DD') +
                        '/' + picker.endDate.format('YYYY-MM-DD');
                });

                $('#job').change(function(e) {
                    e.preventDefault();
                    location.href = "{{ url('pengajuan-lembur') }}/" + start.format('YYYY-MM-DD') + '/' + end
                        .format('YYYY-MM-DD') + '/' + $(
                            this).val();
                });

                $('#dropdown-lembur').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
