@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Agenda Interview
    </p>
@endsection
{{-- @section('top-navbar-right')
    <div class="block">
        <ul class="flex space-x-2">
            <li>
                <select id="kategori"
                    class="p-2 w-28 rounded-lg border-blue-4 background-blue-4 background-select font-13 font-medium font-blue-2 block">
                    <option selected>Kategori</option>
                    <option value="Tes">Tes</option>
                </select>
            </li>
            <li>
                <select id="job"
                    class="p-2 w-44 rounded-lg border-blue-4 background-blue-4 background-select font-13 font-medium font-blue-2 block">
                    <option selected>Software Engineer</option>
                    <option value="Tes">Tes</option>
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
            <li>
                <button type="button"
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
                    Excel</button>
            </li>
        </ul>
    </div>
@endsection --}}
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold">Daftar Agenda Interview</p>
            </div>
            <a href="{{ url('agenda/form') }}"
                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</a>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Nama Pelamar</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Jam</th>
                        <th scope="col">Lokasi</th>
                        <th scope="col">Status</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($agendas as $index => $item)
                        <tr>
                            <td>{{ $item->pelamar->nama }}</td>
                            <td>{{ date_format(new DateTime($item->tanggal), 'l, d F Y') }}</td>
                            <td>{{ $item->jam_interview }}</td>
                            <td>{{ $item->area->nama }}</td>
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
                                    @php
                                        $no_hp = str_replace('+', '', $item->pelamar->no_hp);
                                        $no_hp = preg_replace("/^0/", "62", $no_hp);
                                    @endphp
                                    <a href="{{ url('https://wa.me/'.$no_hp) }}" target="_blank" class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Whastapp</a>
                                @endif
                                @if (Auth::user()->role_web == 1)
                                    @if ($item->status == 0)
                                        <a href="{{ url('update-pengajuan-agenda/' . $item->id . '/3' . '/' . $item->id_user_interview) }}"
                                            class="background-blue py-3 px-5 rounded-lg text-white font-13 font-semibold">Disetujui</a>
                                        <a href="{{ url('update-pengajuan-agenda/' . $item->id . '/1' . '/' . $item->id_user_interview) }}"
                                            class="background-red py-3 px-5 rounded-lg text-white font-13 font-semibold">Ditolak</a>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($agendas as $index => $item)
        <div id="denied-modal{{ $index }}" tabindex="-1"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-3xl h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="p-5">
                        <p class="font-18 font-dark-4 font-semibold text-center">Alasan Mengapa Tidak Disetujui</p>
                        <hr class="my-5" />
                        <form action="{{ url('cancel-agenda/' . $item->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $item->id_user_interview }}">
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
                let start = moment();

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
                    'aaSorting': []
                });
            });
        </script>
    @endpush
@endsection
