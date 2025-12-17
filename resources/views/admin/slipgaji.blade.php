@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Slip Gaji
    </p>
@endsection
@section('top-navbar-right')
    <div class="block">
        <ul class="flex space-x-2">
            @if (Auth::user()->role_web != 3)
                <li>
                    <select id="karyawan"
                        class="py-3 px-5 w-52  rounded-lg border-blue-4 background-blue-4 background-select font-13 font-medium font-blue-2 block">
                        <option value="" @if ($emp == 'all' || $emp == '') selected @endif>Semua Karyawan</option>
                        @foreach ($users as $cat)
                            <option value="{{ $cat->id }}" @if ($emp == $cat->id) selected @endif>
                                {{ $cat->nama }}</option>
                        @endforeach
                    </select>
                </li>
            @endif
            <li>
                <input id='filterDate'
                    class="order-blue-4 w-40 background-blue-4 py-3 px-5 rounded-lg font-blue-2 font-13 font-semibold cursor-pointer" />
            </li>
            @if (Auth::user()->role_web != 3)
            <li class="mt-3">
                <a href="#" id="excelDate"
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
                    Excel</a>
            </li>
            @endif
        </ul>
    </div>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Slip Gaji</p>
                <p class="font-16 font-gray font-medium">Terdapat <span
                        class="font-semibold font-blue-2">{{ count($salaries) }}
                        Slip Gaji</span></p>
            </div>
            <a href="{{ url('slipgaji/form') }}"
                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</a>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Karyawan</th>
                        <th scope="col">Tanggal gajian</th>
                        <th scope="col">Total Gaji</th>
                        <th scope="col">Status</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($salaries as $index => $item)
                        <tr>
                            <td>{{ $item->user->nama }} <br /> <span
                                    class="font-gray font-14 font-medium">{{ $item->user->jabatan->nama }}</span></td>
                            <td>{{ date_format(new DateTime($item->tgl_gajian), 'l, d F Y') }}</td>
                            <td>Rp {{ number_format($item->total_gaji, 2, ',', '.') }}</td>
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
                                @if ($item->status == 3)
                                    <a href="{{ url('slipgaji-invoice/' . $item->id) }}"
                                        class="background-blue py-3 px-5 rounded-lg text-white font-13 font-semibold">Slip
                                        Gaji</a>
                                @endif
                                @if (Auth::user()->role_web == 1)
                                    @if ($item->status == 0)
                                        <a href="{{ url('update-pengajuan-gaji/' . $item->id . '/3' . '/' . $item->id_user) }}"
                                            class="background-blue py-3 px-5 rounded-lg text-white font-13 font-semibold">Disetujui</a>
                                        <button type="button"
                                            class="background-red py-3 px-5 rounded-lg text-white font-13 font-semibold"
                                            data-modal-toggle="denied-modal{{ $index }}">Tolak</button>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($salaries as $index => $item)
        <div id="denied-modal{{ $index }}" tabindex="-1"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-3xl h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="p-5">
                        <p class="font-18 font-dark-4 font-semibold text-center">Alasan Mengapa Tidak Disetujui</p>
                        <hr class="my-5" />
                        <form action="{{ url('cancel-gaji/' . $item->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $item->id_user }}">
                            <input type="hidden" name="status" value="1">
                            <div class="mb-10">
                                <label for="description"
                                    class="font-16 font-medium font-dark-2 block mb-3">Keterangan</label>
                                <textarea id="description" name="description" rows="4"
                                    class="background-gray border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan keterangan" required></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-7">
                                <button type="button"
                                    class="font-blue-2 border-blue bg-white font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                    data-modal-toggle="denied-modal{{ $index }}">Kembali</button>
                                <button type="submit"
                                    class="text-white background-blue-5 font-semibold font-14 rounded-lg py-3 px-5">Kirim</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @push('scripts')
        <script>
            $(function() {
                jSuites.calendar(document.getElementById('filterDate'), {
                    type: 'year-month-picker',
                    format: 'MMM YYYY',
                    placeholder: @if ($month != 'all')
                        "{{ date('M Y', strtotime($month)) }}"
                    @else
                        "{{ date('M Y') }}"
                    @endif ,
                    onchange: function(instance, value) {
                        let date = new Date(value);
                        const month = date.toLocaleString('default', {
                            month: '2-digit'
                        });
                        const year = date.toLocaleString('default', {
                            year: 'numeric'
                        });
                        let dateFormat = year + '-' + month;
                        location.href = "{{ url('slipgaji') }}/" + dateFormat +
                            '/{{ $emp }}';
                    }
                });

                $('#karyawan').change(function(e) {
                    e.preventDefault();
                    location.href = "{{ url('slipgaji') }}/{{ $month }}/" + $(this).val();
                });

                $('#excelDate').attr('href', "{{ url('export-slipgaji/' . $month . '/' . $emp) }}");

                $('#table').DataTable({
                    fixedColumns: true,
                    "aaSorting": [],
                });
            });
        </script>
    @endpush
@endsection
