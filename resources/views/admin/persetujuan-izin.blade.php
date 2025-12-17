@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Kehadiran <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Persetujuan Izin</span>
    </p>
@endsection
@section('top-navbar-right')
    <div class="block">
        <ul class="flex flex-wrap space-x-2">
            <li>
                <select id="kategori"
                    class="py-3 px-5 w-52 rounded-lg border-blue-4 background-blue-4 background-select font-13 font-medium font-blue-2 block">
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
                <a href="{{ url('export-pengajuan-izin/' . $date . '/' . $category . '/public') }}"
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
                    Excel</a>
            </li>
        </ul>
    </div>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold">Daftar Persetujuan Izin</p>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Karyawan</th>
                        <th scope="col">tanggal Permintaan</th>
                        <th scope="col">Tanggal izin</th>
                        <th scope="col">Alasan</th>
                        <th scope="col">lampiran</th>
                        <th scope="col">status</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($permission as $z => $izin)
                        @if ($category != 'all' && str_replace('~', ' ', $category) != $izin->category->nama)
                            @continue
                        @endif
                        <tr>
                            <td>{{ $izin->user->nama }} <br /> <span
                                    class="font-gray font-14 font-medium">{{ $izin->user->jabatan->nama }}</span></td>
                            <td>{{ date_format(new DateTime($izin->created_at), 'l, d F Y') }}</td>
                            <td>{{ date_format(new DateTime($izin->tgl_mulai), 'l, d F Y') }} <br /><span
                                    class="font-gray font-14 font-medium">{{ $izin->lama_izin }} Hari</span></td>
                            <td>{{ $izin->alasan_izin }}</td>
                            <td><a href="{{ url('download-pengajuan-izin/' . $izin->id . '/' . $izin->id_user) }}"
                                    class="font-14 font-medium font-blue">Download Lampiran</a></td>
                            <td>
                                @switch($izin->status_izin)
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
                            <td class="flex flex-wrap space-x-2">
                                @if ($izin->status_izin != 2 && $izin->status_izin != 1)
                                    @if (($izin->acc_hrd == 0 && Auth::user()->role_web == 2) ||
                                        ($izin->acc_hrd == 0 && Auth::user()->role_web == 4) ||
                                        ($izin->acc_direksi == 0 && Auth::user()->role_web == 1))
                                        <a href="{{ url('update-pengajuan-izin/' . $izin->id . '/3' . '/' . $izin->id_user) }}"
                                            class="background-blue py-3 px-5 rounded-lg text-white font-13 font-semibold">Disetujui</a>
                                        <a data-modal-toggle="revisi-modal{{ $z }}"
                                            class="background-red py-3 px-5 rounded-lg text-white font-13 font-semibold cursor-pointer">Tolak</a>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($permission as $z => $izin)
        @if ($category != 'all' && str_replace('~', ' ', $category) != $izin->category->nama)
            @continue
        @endif
        <div id="revisi-modal{{ $z }}" tabindex="-1"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-3xl h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="p-5">
                        <p class="font-18 font-dark-4 font-semibold text-center">Alasan Mengapa Tidak Disetujui
                        </p>
                        <hr class="my-5" />
                        <form action="{{ url('cancel-izin/' . $izin->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $izin->id_user }}">
                            <input type="hidden" name="status" value="1">
                            <div class="mb-10">
                                <label for="description"
                                    class="font-16 font-medium font-dark-2 block mb-3">Keterangan</label>
                                <textarea id="description" name="description" rows="4"
                                    class="background-gray border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Keterangan" required></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-7">
                                <button type="button"
                                    class="font-blue-2 border-blue bg-white font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                    data-modal-toggle="revisi-modal{{ $z }}">Kembali</button>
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
                @if ($date == 'today')
                    let start = moment();
                @else
                    let start = moment('{{ $date }}');
                @endif

                function cb(start) {
                    $('#filterDate span').html(start.format('DD/MM/YYYY'));
                }
                $('#filterDate').daterangepicker({
                    locale: {
                        format: 'DD/MM/YYYY',
                    },
                    singleDatePicker: true,
                    showDropdowns: true,

                    maxYear: parseInt(moment().format('YYYY'), 10)
                }, cb);

                cb(start);

                $('#table').DataTable({
                    fixedColumns: true,
                    "aaSorting": [],
                });

                $('#filterDate').on('apply.daterangepicker', function(ev, picker) {
                    location.href = "{{ url('persetujuan-izin') }}/" + picker.startDate.format('YYYY-MM-DD') +
                        '/' + $('#kategori').val();
                });

                $('#kategori').change(function(e) {
                    e.preventDefault();
                    location.href = "{{ url('persetujuan-izin') }}/" + start.format('YYYY-MM-DD') + '/' + $(
                        this).val();
                });

                $('#dropdown-present').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
