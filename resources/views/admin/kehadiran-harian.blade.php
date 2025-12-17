@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Kehadiran <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Kehadiran Harian</span>
    </p>
@endsection
@section('top-navbar-right')
    <div class="block">
        <ul class="flex flex-wrap space-x-2">
            <li>
                <select id="job"
                    class="py-3 px-5 w-52 rounded-lg border-blue-4 background-blue-4 background-select font-13 font-medium font-blue-2 block">
                    <option value="" @if ($position == 'all' || $position == '') selected @endif>Semua Jabatan</option>
                    @foreach ($jabatan as $div)
                        <option value="{{ $div->nama }}" @if ($position == $div->nama) selected @endif>
                            {{ $div->nama }}</option>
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
                <a href="{{ url('export-kehadiran-harian/' . $date . '/' . $to . '/' . $position) }}"
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
                    Excel</a>
            </li>
        </ul>
    </div>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold">Kehadiran Harian</p>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Karyawan</th>
                        <th scope="col">Tanggal Kehadiran</th>
                        <th scope="col">Presensi Masuk</th>
                        <th scope="col">Presensi Keluar</th>
                        <th scope="col">Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($shift as $absen)
                        @if ($position != 'all' && $position != $absen->user->jabatan->nama)
                            @continue
                        @endif
                        <tr>
                            <td>{{ $absen->user->nama }} <br /> <span
                                    class="font-gray font-14 font-medium">{{ $absen->user->jabatan->nama }}</span></td>
                            <td>{{ date_format($absen->clock_in, 'l, d F Y') }} <br /> <span
                                    class="font-gray font-14 font-medium">Shift Regular</span></td>
                            <td>
                                @isset($absen->clock_in)
                                    <div class="flex flex-wrap mt-10 md:mt-0">
                                        <div class="flex-shrink-0">
                                            <img src="{{ url(strval($absen->url_image_in)) }}" class="rounded-full"
                                                alt="selaras" width="50" height="50" />
                                        </div>
                                        <div class="flex-1 min-w-0 ml-3">
                                            <p>
                                                {{ date_format($absen->clock_in, 'H:i:s') }} WIB <br />
                                                <span
                                                    class="font-gray font-14 font-medium">{{ $absen->lokasi_alamat_in }}</span>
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
                                            <img src="{{ url(strval($absen->url_image_out)) }}" class="rounded-full"
                                                alt="selaras" width="50" height="50" />
                                        </div>
                                        <div class="flex-1 min-w-0 ml-3">
                                            <p>
                                                {{ date_format($absen->clock_out, 'H:i:s') }} WIB <br />
                                                <span
                                                    class="font-gray font-14 font-medium">{{ $absen->lokasi_alamat_out }}</span>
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
                                            Dibatalkan</span>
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
                    location.href = "{{ url('kehadiran-harian') }}/" + picker.startDate.format('YYYY-MM-DD') +
                        '/' + picker.endDate.format('YYYY-MM-DD') + '/' + $('#job').val();
                });

                $('#job').change(function(e) {
                    e.preventDefault();
                    location.href = "{{ url('kehadiran-harian') }}/" + start.format('YYYY-MM-DD') + '/' + end
                        .format('YYYY-MM-DD') + '/' + $(
                            this).val();
                });

                $('#dropdown-present').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
