@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Dashboard
    </p>
@endsection
@section('top-navbar-right')
    <a href="{{ url('export-dashboard/' . $month) }}"
        class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
        Excel</a>
@endsection
@section('content')
    <div class="bg-white w-full rounded-xl p-6">
        <p class="font-24 font-dark-2 font-semibold">Kehadiran</p>
        <p class="font-18 font-dark-2 font-normal mt-1 mb-10">Rekam kehadiran Anda</p>
        <div class="border border-gray-300 rounded-xl divide-y">
            <div class="flex flex-wrap p-5 justify-between items-center mx-auto">
                <div>
                    <p class="font-20 font-dark-2 font-semibold">Shift Regular</p>
                    <p class="font-16 font-dark-2 font-normal mt-1">{{ date_format(new DateTime('now'), 'l, d F Y') }}</p>
                </div>
                @isset($shift->kategori)
                    @switch($shift->kategori)
                        @case('Baik')
                            <p class="background-purple-low-3 py-3 px-5 rounded-lg font-purple-2 font-12 font-medium mt-5 xl:mt-0">Baik
                            </p>
                        @break

                        @case('Kurang')
                            <p class="background-red-2 py-3 px-5 rounded-lg font-red font-12 font-medium mt-5 xl:mt-0">Kurang</p>
                        @break

                        @case('Cukup')
                            <p class="background-orange-low py-3 px-5 rounded-lg font-orange-3 font-12 font-medium mt-5 xl:mt-0">Cukup
                            </p>
                        @break

                        @case('Sangat Baik')
                            <p class="background-forest-5 py-3 px-5 rounded-lg font-forest-2 font-12 font-medium mt-5 xl:mt-0">Sangat Baik</p>
                        @break

                        @default
                    @endswitch
                @else
                    <p class="font-dark-2 font-12 font-medium mt-5 xl:mt-0">-
                    </p>
                @endisset

            </div>
            <div class="grid lg:grid-cols-2 p-5">
                <div class="flex flex-wrap">
                    <div class="flex-shrink-0">
                    @isset($shift->url_image_in)
                        <img src="{{ url($shift->url_image_in) }}" class="rounded-full" alt="selaras" width="50" height="50" />
                    @else
                        <img src="{{ url('icons/admin/Icon(1).svg') }}" class="rounded-full" alt="selaras"  width="50" height="50"/>
                    @endisset 
                    </div>
                    <div class="flex-1 min-w-0 ml-3">
                        <p class="font-16 font-dark-2 font-normal">Jam Masuk</p>
                        <p class="font-20 font-dark-2 font-bold mt-1">
                            @isset($shift->clock_in)
                                {{ date_format($shift->clock_in, 'H:i:s') }}
                            @else
                                -- : --
                            @endisset
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap mt-10 md:mt-0">
                    <div class="flex-shrink-0">
                        @isset($shift->url_image_out)
                            <img src="{{ url($shift->url_image_out) }}" class="rounded-full" alt="selaras" width="50" height="50" />
                        @else
                            <img src="{{ url('icons/admin/Icon(1).svg') }}" class="rounded-full" alt="selaras"  width="50" height="50"/>
                        @endisset 
                    </div>
                    <div class="flex-1 min-w-0 ml-3">
                        <p class="font-16 font-dark-2 font-normal">Jam Keluar</p>
                        <p class="font-20 font-dark-2 font-bold mt-1">
                            @isset($shift->clock_out)
                                {{ date_format($shift->clock_out, 'H:i:s') }}
                            @else
                                -- : --
                            @endisset
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid lg:grid-cols-2 p-5 mt-10">
            <div>
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div>
                        <p class="font-20 font-dark-2 font-semibold">Ringkasan Kehadiran</p>
                        <p class="font-16 font-gray font-medium mt-2">Bulan
                            {{ date('F Y', strtotime(date('Y') . $month . date('d'))) }}</p>
                    </div>
                    <div>
                        <select id="month-present"
                            class="p-2 w-36 rounded-xl border-0 background-purple-low-2 background-select font-12 font-medium font-dark-2 block mt-5 md:mt-0">
                            <option value="01" @if ($month == '01') selected @endif>Januari</option>
                            <option value="02" @if ($month == '02') selected @endif>Februari</option>
                            <option value="03" @if ($month == '03') selected @endif>Maret</option>
                            <option value="04" @if ($month == '04') selected @endif>April</option>
                            <option value="05" @if ($month == '05') selected @endif>Mei</option>
                            <option value="06" @if ($month == '06') selected @endif>Juni</option>
                            <option value="07" @if ($month == '07') selected @endif>Juli</option>
                            <option value="08" @if ($month == '08') selected @endif>Agustus</option>
                            <option value="09" @if ($month == '09') selected @endif>September</option>
                            <option value="10" @if ($month == '10') selected @endif>Oktober</option>
                            <option value="11" @if ($month == '11') selected @endif>November</option>
                            <option value="12" @if ($month == '12') selected @endif>Desember</option>
                        </select>
                    </div>
                </div>
                <div class="grid lg:grid-cols-2 mt-5">
                    <div class="xl:pr-10 w-44 lg:w-full relative m-auto">
                        <canvas id="chartPresent"></canvas>
                    </div>
                    <ul role="list" class="xl:pt-14">
                        <li class="py-2">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <i class="fa-solid fa-circle font-16 font-forest-1"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-16 font-gray font-medium">
                                        Sangat Baik
                                    </p>
                                </div>
                                <div>
                                    <p class="font-18 font-dark-2 font-semibold">{{ $dataPersen['sangat_baik'] }}%</p>
                                </div>
                            </div>
                        </li>
                        <li class="py-2">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <i class="fa-solid fa-circle font-16 font-forest-2"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-16 font-gray font-medium">
                                        Baik
                                    </p>
                                </div>
                                <div>
                                    <p class="font-18 font-dark-2 font-semibold">{{ $dataPersen['baik'] }}%</p>
                                </div>
                            </div>
                        </li>
                        <li class="py-2">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <i class="fa-solid fa-circle font-16 font-forest-3"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-16 font-gray font-medium">
                                        Cukup
                                    </p>
                                </div>
                                <div>
                                    <p class="font-18 font-dark-2 font-semibold">{{ $dataPersen['cukup'] }}%</p>
                                </div>
                            </div>
                        </li>
                        <li class="py-2">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <i class="fa-solid fa-circle font-16 font-forest-4"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-16 font-gray font-medium">
                                        Kurang
                                    </p>
                                </div>
                                <div>
                                    <p class="font-18 font-dark-2 font-semibold">{{ $dataPersen['kurang'] }}%</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $('#month-present').change(function(e) {
                e.preventDefault();
                location.href = "{{ url('dashboard') }}/" + $(this).val();
            });
            const labelsPresent = [
                'Sangat Baik',
                'Baik',
                'Cukup',
                'Kurang',
            ];

            const dataPresent = {
                labels: labelsPresent,
                datasets: [{
                    label: 'My First dataset hn',
                    backgroundColor: ['#406026', '#82C03B', '#A9D968', '#C7EC89'],
                    data: [parseInt("{{ $dataPersen['sangat_baik'] }}"), parseInt("{{ $dataPersen['baik'] }}"),
                        parseInt("{{ $dataPersen['cukup'] }}"), parseInt("{{ $dataPersen['kurang'] }}")
                    ],
                }]
            };

            let delayedPresent;

            const configPresent = {
                type: 'pie',
                data: dataPresent,
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false,
                        },
                    },
                    scales: {
                        xAxis: {
                            display: false,
                        },
                        yAxis: {
                            display: false,
                        },
                    },
                    animation: {
                        onComplete: () => {
                            delayedPresent = true;
                        },
                        delay: (context) => {
                            let delay = 0;
                            if (context.type === 'data' && context.mode === 'default' && !delayedPresent) {
                                delay = context.dataIndex * 100 + context.datasetIndex * 100;
                            }
                            return delay;
                        },
                    },
                    elements: {
                        line: {
                            tension: 0.4
                        }
                    }
                }
            };

            const chartPresent = new Chart(
                document.getElementById('chartPresent'),
                configPresent
            );
        </script>
    @endpush
@endsection
