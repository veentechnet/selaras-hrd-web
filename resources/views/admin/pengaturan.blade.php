@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Pengaturan
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold mb-3">Pengaturan Kehadiran</p>
                <p class="font-16 font-gray font-medium">Terdapat <span
                        class="font-semibold font-blue-2">{{ count($jadwals) }}
                        Shift</span></p>
            </div>
            <button type="button" class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5"
                data-modal-toggle="form-modal">Tambah</button>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">NAMA</th>
                        {{-- <th scope="col">Hari</th>
                        <th scope="col">Jam Masuk</th>
                        <th scope="col">jAM kELUAR</th> --}}
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jadwals as $id => $item)
                        <tr>
                            <td>{{ $item->shift->nama }}</td>
                            <td><i class="fa-solid fa-pen-to-square cursor-pointer font-12 mr-3"
                                    data-modal-toggle="form-modal-edit{{ $id }}"></i>
                                    <a href="{{ url('remove-pengaturan/'.$item->id) }}"><i class="fa-solid fa-trash-can font-12"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="form-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-toggle="form-modal">
                    <i class="fa-solid fa-xmark font-20 font-dark-2"></i>
                </button>
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold">Form Edit Pengaturan</p>
                    <hr class="my-5" />
                    <form action="{{ url('submit-pengaturan') }}" method="post">
                        @csrf
                        <div class="mb-6">
                            <label for="nama" class="font-13 font-medium font-dark-2 block mb-3">Nama Shift <span
                                    class="text-red-500">*</span></label>
                            <select id="nama" name="nama"
                                class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                                required>
                                <option value="" selected disabled>Masukkan Nama Shift</option>
                                @foreach ($shift as $jadwal)
                                    <option value="{{ $jadwal->id }}">{{ $jadwal->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-center mb-5">
                            <input id="select-all" type="checkbox" value=""
                                class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300">
                            <label for="select-all" class="ml-3 font-14 font-semibold font-dark-2">Pilih Semua Hari</label>
                        </div>
                        <div class="flex">
                            <input id="select-senin" name="select-senin" type="checkbox" value=""
                                class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-add"
                                onclick="toggleShift('senin')">
                            <div class="ml-3">
                                <label for="select-senin" class="font-14 font-semibold font-dark-2">Senin</label>
                                <div class="grid grid-cols-2 gap-x-7 mt-3">
                                    <div class="mb-6">
                                        <label for="mulai-senin" class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                            Jam</label>
                                        <input type="text" id="mulai-senin" name="mulai-senin"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-senin"
                                            placeholder="Masukkan Mulai Jam" required />
                                    </div>
                                    <div class="mb-6">
                                        <label for="sampai-senin" class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                            Jam</label>
                                        <input type="text" id="sampai-senin" name="sampai-senin"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-senin"
                                            placeholder="Masukkan Sampai Jam" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex">
                            <input id="select-selasa" name="select-selasa" type="checkbox" value=""
                                class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-add"
                                onclick="toggleShift('selasa')">
                            <div class="ml-3">
                                <label for="select-selasa" class="font-14 font-semibold font-dark-2">Selasa</label>
                                <div class="grid grid-cols-2 gap-x-7 mt-3">
                                    <div class="mb-6">
                                        <label for="mulai-selasa" class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                            Jam</label>
                                        <input type="text" id="mulai-selasa" name="mulai-selasa"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-selasa"
                                            placeholder="Masukkan Mulai Jam" required />
                                    </div>
                                    <div class="mb-6">
                                        <label for="sampai-selasa" class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                            Jam</label>
                                        <input type="text" id="sampai-selasa" name="sampai-selasa"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-selasa"
                                            placeholder="Masukkan Sampai Jam" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex">
                            <input id="select-rabu" name="select-rabu" type="checkbox" value=""
                                class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-add"
                                onclick="toggleShift('rabu')">
                            <div class="ml-3">
                                <label for="select-rabu" class="font-14 font-semibold font-dark-2">Rabu</label>
                                <div class="grid grid-cols-2 gap-x-7 mt-3">
                                    <div class="mb-6">
                                        <label for="mulai-rabu" class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                            Jam</label>
                                        <input type="text" id="mulai-rabu" name="mulai-rabu"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-rabu"
                                            placeholder="Masukkan Mulai Jam" required />
                                    </div>
                                    <div class="mb-6">
                                        <label for="sampai-rabu" class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                            Jam</label>
                                        <input type="text" id="sampai-rabu" name="sampai-rabu"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-rabu"
                                            placeholder="Masukkan Sampai Jam" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex">
                            <input id="select-kamis" name="select-kamis" type="checkbox" value=""
                                class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-add"
                                onclick="toggleShift('kamis')">
                            <div class="ml-3">
                                <label for="select-kamis" class="font-14 font-semibold font-dark-2">Kamis</label>
                                <div class="grid grid-cols-2 gap-x-7 mt-3">
                                    <div class="mb-6">
                                        <label for="mulai-kamis" class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                            Jam</label>
                                        <input type="text" id="mulai-kamis" name="mulai-kamis"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-kamis""
                                            placeholder="Masukkan Mulai Jam" required />
                                    </div>
                                    <div class="mb-6">
                                        <label for="sampai-kamis"
                                            class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                            Jam</label>
                                        <input type="text" id="sampai-kamis" name="sampai-kamis"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-kamis""
                                            placeholder="Masukkan Sampai Jam" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex">
                            <input id="select-jumat" name="select-jumat" type="checkbox" value=""
                                class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-add"
                                onclick="toggleShift('jumat')">
                            <div class="ml-3">
                                <label for="select-jumat" class="font-14 font-semibold font-dark-2">Jumat</label>
                                <div class="grid grid-cols-2 gap-x-7 mt-3">
                                    <div class="mb-6">
                                        <label for="mulai-jumat" class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                            Jam</label>
                                        <input type="text" id="mulai-jumat" name="mulai-jumat"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-jumat"
                                            placeholder="Masukkan Mulai Jam" required />
                                    </div>
                                    <div class="mb-6">
                                        <label for="sampai-jumat"
                                            class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                            Jam</label>
                                        <input type="text" id="sampai-jumat" name="sampai-jumat"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-jumat"
                                            placeholder="Masukkan Sampai Jam" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex">
                            <input id="select-sabtu" name="select-sabtu" type="checkbox" value=""
                                class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-add"
                                onclick="toggleShift('sabtu')">
                            <div class="ml-3">
                                <label for="select-sabtu" class="font-14 font-semibold font-dark-2">Sabtu</label>
                                <div class="grid grid-cols-2 gap-x-7 mt-3">
                                    <div class="mb-6">
                                        <label for="mulai-sabtu" class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                            Jam</label>
                                        <input type="text" id="mulai-sabtu" name="mulai-sabtu"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-sabtu"
                                            placeholder="Masukkan Mulai Jam" required />
                                    </div>
                                    <div class="mb-6">
                                        <label for="sampai-sabtu"
                                            class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                            Jam</label>
                                        <input type="text" id="sampai-sabtu" name="sampai-sabtu"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-sabtu"
                                            placeholder="Masukkan Sampai Jam" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex">
                            <input id="select-minggu" name="select-minggu" type="checkbox" value=""
                                class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-add"
                                onclick="toggleShift('minggu')">
                            <div class="ml-3">
                                <label for="select-minggu" class="font-14 font-semibold font-dark-2">Minggu</label>
                                <div class="grid grid-cols-2 gap-x-7 mt-3">
                                    <div class="mb-6">
                                        <label for="mulai-minggu" class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                            Jam</label>
                                        <input type="text" id="mulai-minggu" name="mulai-minggu"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-minggu"
                                            placeholder="Masukkan Mulai Jam" required />
                                    </div>
                                    <div class="mb-6">
                                        <label for="sampai-minggu"
                                            class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                            Jam</label>
                                        <input type="text" id="sampai-minggu" name="sampai-minggu"
                                            class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-minggu"
                                            placeholder="Masukkan Sampai Jam" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit"
                            class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5 w-full mt-6">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @foreach ($jadwals as $i => $item)
        <div id="form-modal-edit{{ $i }}" tabindex="-1"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-3xl h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <button type="button"
                        class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                        data-modal-toggle="form-modal-edit{{ $i }}">
                        <i class="fa-solid fa-xmark font-20 font-dark-2"></i>
                    </button>
                    <div class="p-5">
                        <p class="font-18 font-dark-4 font-semibold">Form Edit Pengaturan</p>
                        <hr class="my-5" />
                        <form action="{{ url('edit-pengaturan'.'/'.$item->id) }}" method="post">
                            @csrf
                            <div class="mb-6">
                                <label for="nama" class="font-13 font-medium font-dark-2 block mb-3">Nama Shift <span
                                        class="text-red-500">*</span></label>
                                <select id="nama" name="nama"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo-edit{{ $i }}"
                                    required>
                                    @foreach ($shift as $jadwal)
                                        <option value="{{ $jadwal->id }}"
                                            @if ($item->id_shift == $jadwal->id) selected @endif>{{ $jadwal->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-center mb-5">
                                <input id="select-all-edit{{ $i }}" type="checkbox"
                                    class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300">
                                <label for="select-all-edit{{ $i }}"
                                    class="ml-3 font-14 font-semibold font-dark-2">Pilih Semua Hari</label>
                            </div>
                            <div class="flex">
                                <input id="select-senin-edit" name="select-senin" type="checkbox" value=""
                                    @if (isset($item->senin_clock_in) || isset($item->senin_clock_out)) checked @endif
                                    class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-edit{{ $i }}"
                                    onclick="toggleShift('senin')">
                                <div class="ml-3">
                                    <label for="select-senin-edit" class="font-14 font-semibold font-dark-2">Senin</label>
                                    <div class="grid grid-cols-2 gap-x-7 mt-3">
                                        <div class="mb-6">
                                            <label for="mulai-senin"
                                                class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                                Jam</label>
                                            <input type="text" id="mulai-senin" name="mulai-senin"
                                                @if (isset($item->senin_clock_in)) value="{{ $item->senin_clock_in }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-senin"
                                                placeholder="Masukkan Mulai Jam" required />
                                        </div>
                                        <div class="mb-6">
                                            <label for="sampai-senin"
                                                class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                                Jam</label>
                                            <input type="text" id="sampai-senin" name="sampai-senin"
                                                @if (isset($item->senin_clock_out)) value="{{ $item->senin_clock_out }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-senin"
                                                placeholder="Masukkan Sampai Jam" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex">
                                <input id="select-selasa-edit" name="select-selasa" type="checkbox" value=""
                                    @if (isset($item->selasa_clock_in) || isset($item->selasa_clock_out)) checked @endif
                                    class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-edit{{ $i }}"
                                    onclick="toggleShift('selasa')">
                                <div class="ml-3">
                                    <label for="select-selasa-edit"
                                        class="font-14 font-semibold font-dark-2">Selasa</label>
                                    <div class="grid grid-cols-2 gap-x-7 mt-3">
                                        <div class="mb-6">
                                            <label for="mulai-selasa"
                                                class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                                Jam</label>
                                            <input type="text" id="mulai-selasa" name="mulai-selasa"
                                                @if (isset($item->selasa_clock_in)) value="{{ $item->selasa_clock_in }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-selasa"
                                                placeholder="Masukkan Mulai Jam" required />
                                        </div>
                                        <div class="mb-6">
                                            <label for="sampai-selasa"
                                                class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                                Jam</label>
                                            <input type="text" id="sampai-selasa" name="sampai-selasa"
                                                @if (isset($item->selasa_clock_out)) value="{{ $item->selasa_clock_out }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-selasa"
                                                placeholder="Masukkan Sampai Jam" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex">
                                <input id="select-rabu-edit" name="select-rabu" type="checkbox" value=""
                                    @if (isset($item->rabu_clock_in) || isset($item->rabu_clock_out)) checked @endif
                                    class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-edit{{ $i }}"
                                    onclick="toggleShift('rabu')">
                                <div class="ml-3">
                                    <label for="select-rabu-edit" class="font-14 font-semibold font-dark-2">Rabu</label>
                                    <div class="grid grid-cols-2 gap-x-7 mt-3">
                                        <div class="mb-6">
                                            <label for="mulai-rabu"
                                                class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                                Jam</label>
                                            <input type="text" id="mulai-rabu" name="mulai-rabu"
                                                @if (isset($item->rabu_clock_in)) value="{{ $item->rabu_clock_in }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-rabu"
                                                placeholder="Masukkan Mulai Jam" required />
                                        </div>
                                        <div class="mb-6">
                                            <label for="sampai-rabu"
                                                class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                                Jam</label>
                                            <input type="text" id="sampai-rabu" name="sampai-rabu"
                                                @if (isset($item->rabu_clock_out)) value="{{ $item->rabu_clock_out }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-rabu"
                                                placeholder="Masukkan Sampai Jam" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex">
                                <input id="select-kamis-edit" name="select-kamis" type="checkbox" value=""
                                    @if (isset($item->kamis_clock_in) || isset($item->kamis_clock_out)) checked @endif
                                    class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-edit{{ $i }}"
                                    onclick="toggleShift('kamis')">
                                <div class="ml-3">
                                    <label for="select-kamis-edit" class="font-14 font-semibold font-dark-2">Kamis</label>
                                    <div class="grid grid-cols-2 gap-x-7 mt-3">
                                        <div class="mb-6">
                                            <label for="mulai-kamis"
                                                class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                                Jam</label>
                                            <input type="text" id="mulai-kamis" name="mulai-kamis"
                                                @if (isset($item->kamis_clock_in)) value="{{ $item->kamis_clock_in }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-kamis""
                                                placeholder="Masukkan Mulai Jam" required />
                                        </div>
                                        <div class="mb-6">
                                            <label for="sampai-kamis"
                                                class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                                Jam</label>
                                            <input type="text" id="sampai-kamis" name="sampai-kamis"
                                                @if (isset($item->kamis_clock_out)) value="{{ $item->kamis_clock_out }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-kamis""
                                                placeholder="Masukkan Sampai Jam" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex">
                                <input id="select-jumat-edit" name="select-jumat" type="checkbox" value=""
                                    @if (isset($item->jumat_clock_in) || isset($item->jumat_clock_out)) checked @endif
                                    class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-edit{{ $i }}"
                                    onclick="toggleShift('jumat')">
                                <div class="ml-3">
                                    <label for="select-jumat-edit" class="font-14 font-semibold font-dark-2">Jumat</label>
                                    <div class="grid grid-cols-2 gap-x-7 mt-3">
                                        <div class="mb-6">
                                            <label for="mulai-jumat"
                                                class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                                Jam</label>
                                            <input type="text" id="mulai-jumat" name="mulai-jumat"
                                                @if (isset($item->jumat_clock_in)) value="{{ $item->jumat_clock_in }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-jumat"
                                                placeholder="Masukkan Mulai Jam" required />
                                        </div>
                                        <div class="mb-6">
                                            <label for="sampai-jumat"
                                                class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                                Jam</label>
                                            <input type="text" id="sampai-jumat" name="sampai-jumat"
                                                @if (isset($item->jumat_clock_out)) value="{{ $item->jumat_clock_out }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-jumat"
                                                placeholder="Masukkan Sampai Jam" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex">
                                <input id="select-sabtu-edit" name="select-sabtu" type="checkbox" value=""
                                    @if (isset($item->sabtu_clock_in) || isset($item->sabtu_clock_out)) checked @endif
                                    class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-edit{{ $i }}"
                                    onclick="toggleShift('sabtu')">
                                <div class="ml-3">
                                    <label for="select-sabtu-edit" class="font-14 font-semibold font-dark-2">Sabtu</label>
                                    <div class="grid grid-cols-2 gap-x-7 mt-3">
                                        <div class="mb-6">
                                            <label for="mulai-sabtu"
                                                class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                                Jam</label>
                                            <input type="text" id="mulai-sabtu" name="mulai-sabtu"
                                                @if (isset($item->sabtu_clock_in)) value="{{ $item->sabtu_clock_in }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-sabtu"
                                                placeholder="Masukkan Mulai Jam" required />
                                        </div>
                                        <div class="mb-6">
                                            <label for="sampai-sabtu"
                                                class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                                Jam</label>
                                            <input type="text" id="sampai-sabtu" name="sampai-sabtu"
                                                @if (isset($item->sabtu_clock_out)) value="{{ $item->sabtu_clock_out }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-sabtu"
                                                placeholder="Masukkan Sampai Jam" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex">
                                <input id="select-minggu-edit" name="select-minggu" type="checkbox" value=""
                                    @if (isset($item->minggu_clock_in) || isset($item->minggu_clock_out)) checked @endif
                                    class="w-4 h-4 text-blue-600 bg-white rounded border-gray-300 mt-1 select-edit{{ $i }}"
                                    onclick="toggleShift('minggu')">
                                <div class="ml-3">
                                    <label for="select-minggu-edit"
                                        class="font-14 font-semibold font-dark-2">Minggu</label>
                                    <div class="grid grid-cols-2 gap-x-7 mt-3">
                                        <div class="mb-6">
                                            <label for="mulai-minggu"
                                                class="font-13 font-medium font-dark-2 block mb-3">Mulai
                                                Jam</label>
                                            <input type="text" id="mulai-minggu" name="mulai-minggu"
                                                @if (isset($item->minggu_clock_in)) value="{{ $item->minggu_clock_in }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-minggu"
                                                placeholder="Masukkan Mulai Jam" required />
                                        </div>
                                        <div class="mb-6">
                                            <label for="sampai-minggu"
                                                class="font-13 font-medium font-dark-2 block mb-3">Sampai
                                                Jam</label>
                                            <input type="text" id="sampai-minggu" name="sampai-minggu"
                                                @if (isset($item->minggu_clock_out)) value="{{ $item->minggu_clock_out }}" @endif
                                                class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker select-minggu"
                                                placeholder="Masukkan Sampai Jam" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit"
                                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5 w-full mt-6">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @push('scripts')
        <script>
            $(function() {
                // $('select').select2();

                $('#select-all').click(function(e) {
                    $('.select-add').not(this).prop('checked', this.checked);
                });

                @foreach ($jadwals as $i => $item)
                    $('#select-all-edit{{ $i }}').click(function(e) {
                        $('.select-edit{{ $i }}').not(this).prop('checked', this.checked);
                    });
                @endforeach

                $('#table').DataTable({
                    fixedColumns: true,
                    'aaSorting': [],
                });

                $('.timepicker').mdtimepicker({
                    theme: 'green',
                    readOnly: true,
                });
            });
        </script>
    @endpush
@endsection
