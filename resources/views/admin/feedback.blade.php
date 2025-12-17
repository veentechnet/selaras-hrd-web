@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Kritik dan Saran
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
                <a href="{{ url('export-feedback/' . $date. '/' . $to) }}"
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
                <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Kritik dan Saran</p>
                <p class="font-16 font-gray font-medium">Terdapat <span class="font-semibold font-blue-2">{{ count($feedback) }}
                        Kritik dan Saran</span></p>
            </div>
            <a href="{{ url('feedback/form') }}"
                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Ajukan
                Kritik dan Saran</a>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">subject</th>
                        <th scope="col">kritik</th>
                        <th scope="col">Saran</th>
                        <th scope="col">Ditujukan Kepada</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($feedback as $item)
                        <tr>
                            <td>{{ $item->user->nama }} <br /> <span
                                    class="font-gray font-14 font-medium">{{ $item->user->jabatan->nama }}</span></td>
                            <td>{{ $item->kritik }}</td>
                            <td>{{ $item->saran }}</td>
                            <td>@isset($item->ditujukan_kepada) {{ $item->addressed->nama }} @else - @endisset</td>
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
                    fixedColumns: true
                });

                $('#filterDate').on('apply.daterangepicker', function(ev, picker) {
                    location.href = "{{ url('feedback') }}/" + picker.startDate.format('YYYY-MM-DD') +
                        '/' + picker.endDate.format('YYYY-MM-DD');
                });
            });
        </script>
    @endpush
@endsection
