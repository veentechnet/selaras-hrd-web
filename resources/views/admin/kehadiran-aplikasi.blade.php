@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Kehadiran <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Kehadiran Aplikasi</span>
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
                <a href="{{ url('export-kehadiran-aplikasi/' . $from . '/' . $to) }}"
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
                    Excel</a>
            </li>
        </ul>
    </div>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold">Daftar Kehadiran Aplikasi</p>
        <p class="font-16 font-gray font-normal mt-2">Semua data yang otomatis dari inputan karyawan</p>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Karyawan</th>
                        <th scope="col">hari kerja</th>
                        <th scope="col">telat</th>
                        <th scope="col">early</th>
                        <th scope="col">lembur</th>
                        <th scope="col">kategori</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dataUsers as $user)
                        @if ($user['hari_kerja'] == 0)
                            @continue
                        @endif
                        <tr>
                        @isset($user['url_image'])
                            <td>
                                 <div class="flex flex-wrap mt-10 md:mt-0">
                                        <div class="flex-shrink-0">
                                            <img src="{{ url($user['userID'].'/'.'profile/'.$user['url_image']) }}" class="rounded-full" alt="selaras" width="50" height="50" />
                                        </div>
                                        <div class="flex-1 min-w-0 ml-3">
                                            <p>
                                                {{ $user['nama'] }} <br /> <span
                                                class="font-gray font-14 font-medium">{{ $user['jabatan'] }}</span>
                                            </p>
                                        </div>
                                    </div>  
                            </td>
                        @else
                            <td> {{ $user['nama'] }} <br /> <span
                                    class="font-gray font-14 font-medium">{{ $user['jabatan'] }}</span></td>
                        @endisset
                            <td>{{ $user['hari_kerja'] }} Hari</td>
                            <td>{{ $user['telat'] }} Hari</td>
                            <td>{{ $user['early'] }} Hari</td>
                            <td>{{ $user['lembur'] }} Hari</td>
                            <td>
                                @switch($user['kategori'])
                                    @case('baik')
                                        <span
                                            class="background-purple-low-3 p-3 rounded-lg font-purple-2 font-12 font-medium block text-center">
                                            Baik</span>
                                    @break

                                    @case('kurang')
                                        <span
                                            class="background-red-2 p-3 rounded-lg font-red font-12 font-medium block text-center">
                                            Kurang</span>
                                    @break

                                    @case('cukup')
                                        <span
                                            class="background-orange-low p-3 rounded-lg font-orange-3 font-12 font-medium block text-center">
                                            Dibatalkan</span>
                                    @break

                                    @case('sangat_baik')
                                        <span
                                            class="background-forest-5 p-3 rounded-lg font-forest-2 font-12 font-medium block text-center">
                                            Sangat Baik</span>
                                    @break

                                    @default
                                @endswitch
                            </td>
                            <td><a href="{{ url('kehadiran-aplikasi-detail/'.$user['userID'].'/'.$from.'/'.$to) }}"
                                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Detail</a>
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
                @if ($from == 'today' && $to == 'today')
                    var start = moment().subtract(29, 'days');
                    var end = moment();
                @else
                    var start = moment('{{ $from }}');
                    var end = moment('{{ $to }}');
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
                    location.href = "{{ url('kehadiran-aplikasi') }}/" + picker.startDate.format('YYYY-MM-DD') +
                        '/' + picker.endDate.format('YYYY-MM-DD');
                });

                $('#dropdown-present').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
