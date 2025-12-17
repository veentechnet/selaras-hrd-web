@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Lembur <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Persetujuan Lembur</span>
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
                <a href="{{ url('export-pengajuan-lembur/' . $date . '/' . $to . '/' . $position . '/public') }}"
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
                    Excel</a>
            </li>
        </ul>
    </div>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold">Daftar Persetujuan Lembur</p>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Karyawan</th>
                        <th scope="col">Tanggal Permintaan</th>
                        <th scope="col">Tanggal LEMBUR</th>
                        <th scope="col">Penanggung Jawab</th>
                        <th scope="col">Catatan</th>
                        <th scope="col">Status</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($overtime as $index => $lembur)
                        @if ($position != 'all' && $position != $lembur->user->jabatan->nama)
                            @continue
                        @endif
                        <tr>
                            <td>{{ $lembur->user->nama }} <br /> <span
                                    class="font-gray font-14 font-medium">{{ $lembur->user->jabatan->nama }}</span></td>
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
                            <td class="flex flex-wrap space-x-2">
                                @if ($lembur->status == 0)
                                    <a href="{{ url('update-pengajuan-lembur/' . $lembur->id . '/3' . '/' . $lembur->id_user) }}"
                                        class="background-blue py-3 px-5 rounded-lg text-white font-13 font-semibold">Disetujui</a>
                                    <button type="button"
                                        class="background-red py-3 px-5 rounded-lg text-white font-13 font-semibold"
                                        data-modal-toggle="denied-modal{{ $index }}">Tolak</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($overtime as $index => $lembur)
        @if ($position != 'all' && $position != $lembur->user->jabatan->nama)
            @continue
        @endif
        <div id="denied-modal{{ $index }}" tabindex="-1"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-3xl h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="p-5">
                        <p class="font-18 font-dark-4 font-semibold text-center">Alasan Mengapa Tidak Disetujui</p>
                        <hr class="my-5" />
                        <form action="{{ url('cancel-lembur/' . $lembur->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $lembur->id_user }}">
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
                    location.href = "{{ url('lembur') }}/" + picker.startDate.format('YYYY-MM-DD') +
                        '/' + picker.endDate.format('YYYY-MM-DD') + '/' + $('#job').val();
                });

                $('#job').change(function(e) {
                    e.preventDefault();
                    location.href = "{{ url('lembur') }}/" + start.format('YYYY-MM-DD') + '/' + end
                        .format('YYYY-MM-DD') + '/' + $(
                            this).val();
                });

                $('#dropdown-lembur').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
