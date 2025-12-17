@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Kontrak & SPK <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Daftar Kontrak</span>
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
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold" data-modal-toggle="detail-modal">Export
                    Excel</button>
            </li>
        </ul>
    </div>
@endsection --}}
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Pengajuan Kontrak</p>
                <p class="font-16 font-gray font-medium">Terdapat <span
                        class="font-semibold font-blue-2">{{ count($contracts) }}
                        Kontrak</span></p>
            </div>
            <a href="{{ url('kontrak/form') }}"
                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</a>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Jenis Kontrak</th>
                        <th scope="col">lama kontrak</th>
                        <th scope="col">GAJI POKOK</th>
                        <th scope="col">lain-lain</th>
                        <th scope="col">Status</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contracts as $index => $item)
                        <tr>
                            <td>{{ $item->jenis_kontrak->nama }}</td>
                            <td>{{ $item->lama_kontrak }} Bulan</td>
                            <td>Rp {{ number_format($item->gaji_pokok, 2, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->lain_lain, 2, ',', '.') }}</td>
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
                                @if ($item->status == 0)
                                    <a href="{{ url('update-pengajuan-kontrak/' . $item->id . '/3' . '/' . $item->id_user) }}"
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

    @foreach ($contracts as $index => $item)
        <div id="denied-modal{{ $index }}" tabindex="-1"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-3xl h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="p-5">
                        <p class="font-18 font-dark-4 font-semibold text-center">Alasan Mengapa Tidak Disetujui</p>
                        <hr class="my-5" />
                        <form action="{{ url('cancel-kontrak/' . $item->id) }}" method="post">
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

    {{-- <div id="detail-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-toggle="detail-modal">
                    <i class="fa-solid fa-xmark font-20 font-dark-2"></i>
                </button>
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold">Detail Karyawan</p>
                    <hr class="my-5" />
                    <div class="grid grid-cols-2">
                        <p class="font-13 font-dark-2 font-medium mb-5">Jenis Kontrak</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">Probation</p>
                        <p class="font-13 font-dark-2 font-medium mb-5">Pendidikan</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">2 Tahun</p>
                        <p class="font-13 font-dark-2 font-medium mb-5">Jabatan</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">Manager</p>
                        <p class="font-13 font-dark-2 font-medium mb-5">Divisi</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">UI/UX Desginer</p>
                        <p class="font-13 font-dark-2 font-medium mb-5">Area Kerja</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">Surabaya</p>
                        <p class="font-13 font-dark-2 font-medium mb-5">Tanggal Aktif</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">21 Juni 2022</p>
                        <p class="font-13 font-dark-2 font-medium mb-5">Gaji Pokok</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">Rp. 500.000</p>
                        <p class="font-13 font-dark-2 font-medium mb-5">Voucher Pulsa</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">Rp. 500.000</p>
                        <p class="font-13 font-dark-2 font-medium mb-5">Sewa Motor</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">Rp. 500.000</p>
                        <p class="font-13 font-dark-2 font-medium mb-5">Lain -Lain</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">Rp. 500.000</p>
                    </div>
                    <hr class="mb-5 mt-3" />
                    <p class="font-gray font-14 font-medium mb-6">Persetujuan</p>
                    <div class="grid grid-cols-2">
                        <p class="font-13 font-dark-2 font-medium mb-5">Diajukan oleh</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">Jessica</p>
                        <p class="font-13 font-dark-2 font-medium mb-5">Mengetahui</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">Manager HRD</p>
                        <p class="font-13 font-dark-2 font-medium mb-5">Disetujui/Ditolak</p>
                        <p class="font-12 font-dark-2 font-medium mb-5">Direktur</p>
                    </div>
                    <hr class="mb-5 mt-3" />
                </div>
            </div>
        </div>
    </div> --}}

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
                    "aaSorting": [],
                });
            });
        </script>
    @endpush
@endsection
