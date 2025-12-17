@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Pinjaman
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
                <button type="button" class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold"
                    data-modal-toggle="detail-modal">Export
                    Excel</button>
            </li>
        </ul>
    </div>
@endsection --}}
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Pinjaman</p>
        <p class="font-16 font-gray font-medium">Terdapat <span class="font-semibold font-blue-2">{{ count($loan) }}
                Pinjaman</span></p>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Karyawan</th>
                        <th scope="col">tgl pengajuan</th>
                        <th scope="col">nominal pinjam</th>
                        <th scope="col">untuk Pembayaran</th>
                        <th scope="col">cicilan</th>
                        <th scope="col">Status</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($loan as $index => $item)
                        <tr>
                            <td>{{ $item->user->nama }} <br /> <span
                                    class="font-gray font-14 font-medium">{{ $item->user->jabatan->nama }}</span></td>
                            <td>{{ date_format(new DateTime($item->tanggal), 'd F Y') }}</td>
                            <td>Rp {{ number_format($item->jumlah_pinjaman, 2, ',', '.') }}</td>
                            <td>{{ $item->untuk_pembayaran }}</td>
                            <td>{{ $item->lama_cicilan }} Bulan</td>
                            <td>
                                @switch($item->status)
                                    @case(0)
                                        <span
                                            class="background-purple-low-3 p-3 rounded-lg font-purple-2 font-12 font-medium block text-center">
                                            Pending</span>
                                    @break

                                    @case(2)
                                        <span
                                            class="background-red-2 p-3 rounded-lg font-red font-12 font-medium block text-center">
                                            Tidak Disetujui</span>
                                    @break

                                    @case(3)
                                        <span
                                            class="background-orange-low p-3 rounded-lg font-orange-3 font-12 font-medium block text-center">
                                            Dibatalkan</span>
                                    @break

                                    @case(1)
                                        <span
                                            class="background-forest-5 p-3 rounded-lg font-forest-2 font-12 font-medium block text-center">
                                            @if ($item->acc_direksi == 1 && $item->acc_hrd == 0)
                                                Menunggu Approve Direksi
                                            @elseif($item->acc_hrd == 1 && $item->acc_direksi == 0)
                                                Menunggu Approve Direksi
                                            @elseif($item->acc_hrd == 1 && $item->acc_direksi == 1)
                                                Disetujui
                                            @endif
                                        </span>
                                    @break

                                    @case(4)
                                        <span
                                            class="background-forest-5 p-3 rounded-lg font-forest-2 font-12 font-medium block text-center">
                                            Lunas</span>
                                    @break

                                    @default
                                @endswitch
                            </td>
                            <td class="flex flex-wrap space-x-2">
                                @if ($item->status == 1 && $item->acc_hrd == 1 && $item->acc_direksi == 1)
                                    <button type="button"
                                        class="background-blue py-3 px-5 rounded-lg text-white font-13 font-semibold"
                                        data-modal-toggle="detail-modal{{ $index }}">Detail</button>
                                    <a href="{{ url('pinjaman-download/'.$item->id) }}" class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Download PDF</a>
                                @endif
                                @if ($item->status != 2 && $item->status != 3)
                                    @if (($item->acc_hrd == 0 && Auth::user()->role_web == 2) ||
                                        ($item->acc_hrd == 0 && Auth::user()->role_web == 4) ||
                                        ($item->acc_direksi == 0 && Auth::user()->role_web == 1))
                                        <a href="{{ url('update-pinjaman/' . $item->id . '/1' . '/' . $item->id_user) }}"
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

    @foreach ($loan as $index => $item)
        <div id="denied-modal{{ $index }}" tabindex="-1"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-3xl h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="p-5">
                        <p class="font-18 font-dark-4 font-semibold text-center">Alasan Mengapa Tidak Disetujui</p>
                        <hr class="my-5" />
                        <form action="{{ url('cancel-pinjaman/' . $item->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $item->id_user }}">
                            <input type="hidden" name="status" value="2">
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

    @foreach ($loan as $index => $item)
        <div id="detail-modal{{ $index }}" tabindex="-1"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-3xl h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <button type="button"
                        class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                        data-modal-toggle="detail-modal{{ $index }}">
                        <i class="fa-solid fa-xmark font-20 font-dark-2"></i>
                    </button>
                    <div class="p-5">
                        <p class="font-18 font-dark-4 font-semibold">Detail Pinjaman</p>
                        <hr class="my-5" />
                        <p class="font-gray font-14 font-medium mb-6">No. Pinjaman : {{ $item->no_pinjaman }}</p>
                        <div class="grid grid-cols-2">
                            <p class="font-13 font-dark-2 font-medium mb-5">Jumlah Pinjaman</p>
                            <p class="font-13 font-dark-2 font-medium mb-5">Rp
                                {{ number_format($item->jumlah_pinjaman, 2, ',', '.') }}</p>
                            <p class="font-13 font-dark-2 font-medium mb-5">Alasan Pinjam</p>
                            <p class="font-13 font-dark-2 font-medium mb-5">{{ $item->untuk_pembayaran }}</p>
                            <p class="font-13 font-dark-2 font-medium mb-5">Tenor</p>
                            <p class="font-13 font-dark-2 font-medium mb-5">{{ $item->lama_cicilan }} Bulan</p>
                        </div>
                        <hr class="my-5" />
                        <p class="font-16 font-dark font-semibold">Perincian Pembayaran</p>
                        <p class="font-12 font-dark font-normal mb-6">Rincian dari bulan 1 sampai selesai</p>
                        @foreach ($item->bayarpinjaman as $idk => $items)
                            <div id="accordion-collapse{{ $index }}{{ $idk }}" data-accordion="open">
                                <h2 id="accordion-collapse-heading-1{{ $index }}{{ $idk }}">
                                    <button type="button"
                                        class="flex items-center background-white justify-between w-full p-5 font-medium text-left text-gray-500 border border-gray-200 rounded-t-xl"
                                        data-accordion-target="#accordion-collapse-body-1{{ $index }}{{ $idk }}"
                                        aria-expanded="false"
                                        aria-controls="accordion-collapse-body-1{{ $index }}{{ $idk }}">
                                        <div class="flex flex-wrap">
                                            <div><i class="fa-solid fa-note-sticky font-blue text-xl mt-2"></i></div>
                                            <div class="ml-4">
                                                <p class="font-16 font-medium font-dark-2">Angsuran ke-{{ $idk + 1 }}
                                                </p>
                                                <p class="font-13 font-medium font-gray mt-1">
                                                    {{ date_format(new DateTime($items->created_at), 'd F Y') }}</p>
                                            </div>
                                        </div>
                                        <svg data-accordion-icon="" class="w-6 h-6 shrink-0" fill="currentColor"
                                            viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                </h2>
                                <div id="accordion-collapse-body-1{{ $index }}{{ $idk }}" class="hidden"
                                    aria-labelledby="accordion-collapse-heading-1{{ $index }}{{ $idk }}">
                                    <div class="p-5 font-light border border-gray-200 rounded-b-xl">
                                        <div class="flex flex-wrap justify-between items-center mx-auto">
                                            <div>
                                                <p class="font-13 font-dark-2 font-medium">Total Pembayaran</p>
                                                <p class="font-16 font-dark-2 font-medium mt-1">Rp
                                                    {{ number_format($items->nominal_cicilan, 2, ',', '.') }}</p>
                                            </div>
                                            @if ($items->status == 1)
                                            <div
                                                class="inline-flex items-center font-13 font-medium font-green-2 background-green-2 p-2 rounded">
                                                Terbayar
                                            </div>
                                            @else
                                            <div
                                                class="inline-flex items-center font-13 font-medium font-red background-red-2 p-2 rounded">
                                                Belum Terbayar
                                            </div>
                                            @endif
                                        </div>
                                        <hr class="my-5" />
                                        <div class="grid grid-cols-2">
                                            <p class="font-13 font-dark-2 font-medium mb-3">Tanggal Bayar</p>
                                            <p class="font-13 font-dark-2 font-medium mb-3">
                                                {{ date_format(new DateTime($items->created_at), 'd F Y') }}</p>
                                            <p class="font-13 font-dark-2 font-medium mb-3">Tanggal Jatuh Tempo</p>
                                            <p class="font-13 font-dark-2 font-medium mb-3">
                                                {{ date_format(new DateTime($items->jatuh_tempo), 'd F Y') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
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
                    "aaSorting": [],
                });

                $('#dropdown-pinjaman').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
