@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-semibold">
        Dashboard
    </p>
@endsection
@section('content')
    <div>
        <div class="grid xl:grid-cols-3 xl:gap-7">
            <div class="w-full rounded-xl border-0 bg-white">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div class="ml-8 mt-8">
                        <img src="{{ url('icons/admin/Vector(9).svg') }}" class="p-3 background-blue-low rounded-xl"
                            alt="selaras" />
                    </div>
                    <div class="mr-8 mt-8">
                        <p class="font-28 font-dark font-bold" align="right">{{ $totalArea }}</p>
                        <p class="font-18 font-gray font-medium">Area</p>
                    </div>
                </div>
                {{-- <div>
                    <canvas id="chartOutsourcing"></canvas>
                </div> --}}
            </div>
            <div class="w-full rounded-xl border-0 bg-white">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div class="ml-8 my-8">
                        <img src="{{ url('icons/admin/Vector(10).svg') }}" class="p-3 background-purple-low rounded-xl"
                            alt="selaras" />
                    </div>
                    <div class="mr-8 my-8">
                        <p class="font-28 font-dark font-bold" align="right">{{ $totalEmp }}</p>
                        <p class="font-18 font-gray font-medium">Karyawan</p>
                    </div>
                </div>
                {{-- <div>
                    <canvas id="chartEmployee"></canvas>
                </div> --}}
            </div>
            <div class="w-full rounded-xl border-0 bg-white">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div class="ml-8 mt-8">
                        <img src="{{ url('icons/admin/Vector(11).svg') }}" class="p-3 background-orange-low rounded-xl"
                            alt="selaras" />
                    </div>
                    <div class="mr-8 mt-8">
                        <p class="font-28 font-dark font-bold" align="right">{{ $totalApplicant }}</p>
                        <p class="font-18 font-gray font-medium">Pelamar</p>
                    </div>
                </div>
                {{-- <div>
                    <canvas id="chartPKWT"></canvas>
                </div> --}}
            </div>
        </div>
        <div class="grid xl:grid-cols-2 xl:gap-7 mt-7">
            <div class="w-full rounded-xl border-0 p-6 bg-white row-span-2">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div>
                        <p class="font-20 font-dark-2 font-semibold">Ringkasan Kehadiran</p>
                        <p class="font-16 font-gray font-medium mt-2">Bulan
                            {{ date('F', strtotime(date('Y') . $month . date('d'))) }}</p>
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
                    <div class="xl:p-10 w-44 lg:w-full relative m-auto">
                        <canvas id="chartPresent"></canvas>
                    </div>
                    <ul role="list">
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
                                    <p class="font-18 font-dark-2 font-semibold">{{ round($dataPersen['sangat_baik']) }}%
                                    </p>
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
                                    <p class="font-18 font-dark-2 font-semibold">{{ round($dataPersen['baik']) }}%</p>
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
                                    <p class="font-18 font-dark-2 font-semibold">{{ round($dataPersen['cukup']) }}%</p>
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
                                    <p class="font-18 font-dark-2 font-semibold">{{ round($dataPersen['kurang']) }}%</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="w-full rounded-xl border-0 p-6 bg-white">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div>
                        <p class="font-17 font-dark font-semibold">Lowongan Kerja</p>
                    </div>
                    <a href="{{ url('job') }}"
                        class="inline-block py-3 px-4 background-blue text-white font-12 rounded-lg">Lihat Semua</a>
                </div>
                <div class="pt-5">
                    <ul role="list" class="divide-y">
                        @foreach ($careers as $item)
                            <li class="py-3 sm:py-4">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <img src="{{ url('icons/admin/Icon(1).svg') }}" alt="selaras" />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-14 font-dark font-semibold">
                                            {{ $item->nama }}
                                        </p>
                                        <p class="font-13 font-gray font-medium">
                                            {{ $item->jenis->nama }}
                                        </p>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="grid xl:grid-cols-4 xl:gap-7 mt-7">
            <div class="w-full rounded-xl border-0 p-4 bg-white">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div>
                        <p class="font-12 font-blue font-semibold">Lembur Karyawan</p>
                        <p class="font-12 font-gray font-medium">
                            {{ date('F Y', strtotime(date('Y') . $month . date('d'))) }}</p>
                    </div>
                </div>
                <div class="pt-10">
                    <p class="font-24 font-dark-2 font-bold">{{ $totalLembur }} <span
                            class="font-12 font-gray font-medium ml-1">Karyawan</span></p>
                </div>
            </div>
            <div class="w-full rounded-xl border-0 p-4 bg-white">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div>
                        <p class="font-12 font-lake font-semibold">Keterlambatan Karyawan</p>
                        <p class="font-12 font-gray font-medium">
                            {{ date('F Y', strtotime(date('Y') . $month . date('d'))) }}</p>
                    </div>
                </div>
                <div class="pt-10">
                    <p class="font-24 font-dark-2 font-bold">{{ $totalLambat }} <span
                            class="font-12 font-gray font-medium ml-1">Karyawan</span></p>
                </div>
            </div>
            <div class="w-full rounded-xl border-0 p-4 bg-white">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div>
                        <p class="font-12 font-orange font-semibold">Pengajuan Cuti</p>
                        <p class="font-12 font-gray font-medium">
                            {{ date('F Y', strtotime(date('Y') . $month . date('d'))) }}</p>
                    </div>
                </div>
                <div class="pt-10">
                    <p class="font-24 font-dark-2 font-bold">{{ $totalCuti }} <span
                            class="font-12 font-gray font-medium ml-1">Karyawan</span></p>
                </div>
            </div>
            <div class="w-full rounded-xl border-0 bg-white relative">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div class="mx-4 my-4">
                        <p class="font-12 font-dark-2 font-semibold">Nominal Pinjaman</p>
                        <p class="font-12 font-gray font-medium">
                            {{ date('F Y', strtotime(date('Y') . $month . date('d'))) }}</p>
                        <p class="font-13 font-green font-bold mt-10 mb-0">Rp
                            {{ number_format($totalLoan, 2, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid xl:grid-cols-4 xl:gap-7 mt-7">
            <div class="w-full rounded-xl border-0 p-4 bg-white">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div>
                        <p class="font-12 font-blue font-semibold">Demosi/Mutasi/Promosi</p>
                        <p class="font-12 font-gray font-medium">
                            {{ date('F Y', strtotime(date('Y') . $month . date('d'))) }}</p>
                    </div>
                </div>
                <div class="pt-10">
                    <p class="font-24 font-dark-2 font-bold">{{ count($demosi) }} <span
                            class="font-12 font-gray font-medium ml-1">Karyawan</span></p>
                </div>
            </div>
            <div class="w-full rounded-xl border-0 p-4 bg-white">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div>
                        <p class="font-12 font-lake font-semibold">Resign</p>
                        <p class="font-12 font-gray font-medium">
                            {{ date('F Y', strtotime(date('Y') . $month . date('d'))) }}</p>
                    </div>
                </div>
                <div class="pt-10">
                    <p class="font-24 font-dark-2 font-bold">{{ count($resign) }} <span
                            class="font-12 font-gray font-medium ml-1">Karyawan</span></p>
                </div>
            </div>
            <div class="w-full rounded-xl border-0 p-4 bg-white">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div>
                        <p class="font-12 font-orange font-semibold">Kontrak</p>
                        <p class="font-12 font-gray font-medium">
                            {{ date('F Y', strtotime(date('Y') . $month . date('d'))) }}</p>
                    </div>
                </div>
                <div class="pt-10">
                    <p class="font-24 font-dark-2 font-bold">{{ count($kontrak) }} <span
                            class="font-12 font-gray font-medium ml-1">Karyawan</span></p>
                </div>
            </div>
            <div class="w-full rounded-xl border-0 p-4 bg-white">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div>
                        <p class="font-12 font-dark-2 font-semibold">Kritik & Saran</p>
                        <p class="font-12 font-gray font-medium">
                            {{ date('F Y', strtotime(date('Y') . $month . date('d'))) }}</p>
                    </div>
                </div>
                <div class="pt-10">
                    <p class="font-24 font-dark-2 font-bold">{{ count($feedback) }} <span
                            class="font-12 font-gray font-medium ml-1">Kritik & Saran</span></p>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        {{-- <script src="{{ url('/js/chart/dashboard/outsourcing.js') }}"></script> --}}
        {{-- <script src="{{ url('/js/chart/dashboard/employee.js') }}"></script> --}}
        {{-- <script src="{{ url('/js/chart/dashboard/pkwt.js') }}"></script> --}}
        {{-- <script src="{{ url('/js/chart/dashboard/paidleave.js') }}"></script> --}}
        {{-- <script src="{{ url('/js/chart/dashboard/chartchangepaidleave.js') }}"></script> --}}
        {{-- <script src="{{ url('/js/chart/dashboard/chartloannominal.js') }}"></script>
        <script src="{{ url('/js/chart/dashboard/chartloan.js') }}"></script>
        <script src="{{ url('/js/chart/dashboard/openrecruitment.js') }}"></script> --}}
        <script>
            $('#month-present').change(function(e) {
                e.preventDefault();
                location.href = "{{ url('dashboard-admin') }}/" + $(this).val();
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
        <script src="{{ url('/js/chart/dashboard/totaletc.js') }}"></script>
    @endpush
@endsection
