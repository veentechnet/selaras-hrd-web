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
                <a href="{{ url('export-kehadiran-aplikasi-detail/' . $userID . '/' . $from . '/' . $to) }}"
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
                    Excel</a>
            </li>
        </ul>
    </div>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            {{-- <div class="flex-shrink-0">
                <img src="{{ url('icons/admin/Icon(1).svg') }}" class="rounded-full" alt="selaras" />
            </div> --}}
            <div class="flex-1 min-w-0">
                <p class="font-18 font-dark-3 font-semibold">{{ $userData->nama }}</p>
                <p class="font-16 font-gray font-normal mt-1">{{ $userData->jabatan->nama }}</p>
            </div>
            <div>
                <p class="font-18 font-dark-5 font-semibold text-right" id="chooseDate"></p>
                <p class="font-14 font-gray font-medium mt-5" align="right">Kategori :
                    @isset($presenceValue[0]->kategori)
                        @switch($presenceValue[0]->kategori)
                            @case('Baik')
                                <span class="background-purple-low-3 p-2 rounded-lg font-purple-2 font-13 font-medium">
                                    Baik</span>
                            @break

                            @case('Kurang')
                                <span class="background-red-2 p-2 rounded-lg font-red font-13 font-medium">
                                    Kurang</span>
                            @break

                            @case('Cukup')
                                <span class="background-orange-low p-2 rounded-lg font-orange-3 font-13 font-medium">
                                    Cukup</span>
                            @break

                            @case('Sangat Baik')
                                <span class="background-forest-5 p-2 rounded-lg font-forest-2 font-13 font-medium">
                                    Sangat Baik</span>
                            @break

                            @default
                        @endswitch
                    @else
                        -
                    @endisset
                </p>
            </div>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">tanggal kehadiran</th>
                        <th scope="col">Presensi masuk</th>
                        <th scope="col">Presensi keluar</th>
                        <th scope="col">KATEGORI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($presence as $absen)
                        <tr>
                            <td>{{ date_format(new DateTime($absen->created_at), 'l, d F Y') }}</td>
                            <td>
                                @isset($absen->clock_in)
                                <div class="flex flex-wrap mt-10 md:mt-0">
                                        <div class="flex-shrink-0">
                                            <img src="{{ url($absen->url_image_in) }}" class="rounded-full" alt="selaras" width="50" height="50" />
                                        </div>
                                        <div class="flex-1 min-w-0 ml-3">
                                            <p>
                                                {{ date_format($absen->clock_in, 'H:i:s') }} WIB <br />
                                                <span class="font-gray font-14 font-medium">{{ $absen->lokasi_alamat_in }}</span>
                                            </p>
                                        </div>
                                </div>  
                                @else
                                    -- : --
                                @endisset
                            </td>
                            <td>
                                @isset($absen->clock_out)
                                    <div class="flex flex-wrap mt-10 md:mt-0">
                                            <div class="flex-shrink-0">
                                                <img src="{{ url($absen->url_image_out) }}" class="rounded-full" alt="selaras" width="50" height="50" />
                                            </div>
                                            <div class="flex-1 min-w-0 ml-3">
                                                <p>
                                                    {{ date_format($absen->clock_out, 'H:i:s') }} WIB <br />
                                                    <span class="font-gray font-14 font-medium">{{ $absen->lokasi_alamat_out }}</span>
                                                </p>
                                            </div>
                                    </div>
                                @else
                                    -- : --
                                @endisset
                            </td>
                            <td>
                                @switch($absen->kategori)
                                    @case('Baik')
                                        <span
                                            class="background-purple-low-3 p-3 rounded-lg font-purple-2 font-12 font-medium block text-center">
                                            Baik</span>
                                    @break

                                    @case('Kurang')
                                        <span
                                            class="background-red-2 p-3 rounded-lg font-red font-12 font-medium block text-center">
                                            Kurang</span>
                                    @break

                                    @case('Cukup')
                                        <span
                                            class="background-orange-low p-3 rounded-lg font-orange-3 font-12 font-medium block text-center">
                                            Cukup</span>
                                    @break

                                    @case('Sangat Baik')
                                        <span
                                            class="background-forest-5 p-3 rounded-lg font-forest-2 font-12 font-medium block text-center">
                                            Sangat Baik</span>
                                    @break

                                    @default
                                @endswitch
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
                    $('#chooseDate').html(start.format('DD MMMM YYYY') + ' - ' + end.format('DD MMMM YYYY'));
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
                    location.href = "{{ url('kehadiran-aplikasi-detail') }}/" + '{{ $userID }}/' +
                        picker.startDate.format('YYYY-MM-DD') +
                        '/' + picker.endDate.format('YYYY-MM-DD');
                });

                $('#dropdown-present').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
