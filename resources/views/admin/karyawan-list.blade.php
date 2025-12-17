@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Karyawan <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Daftar Karyawan</span>
    </p>
@endsection
@section('top-navbar-right')
    <div class="block">
        <ul class="flex space-x-2">
            <li>
                <select id="status"
                    class="py-3 px-5 w-40 rounded-lg border-blue-4 background-blue-4 background-select font-13 font-medium font-blue-2 block">
                    <option value="all">Semua</option>
                    <option value="aktif" @if ($empFilter == 'aktif') selected @endif>Aktif</option>
                    <option value="resign" @if ($empFilter == 'resign') selected @endif>Resign</option>
                </select>
            </li>
            <li class="mt-3">
                <a href="{{ url('karyawan-pdf/' . $empFilter) }}"
                    class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Download
                    PDF</a>
            </li>
        </ul>
    </div>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Karyawan</p>
                <p class="font-16 font-gray font-medium">Terdapat <span
                        class="font-semibold font-blue-2">{{ count($users) }}
                        Karyawan</span></p>
            </div>
            {{-- <button type="button"
                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5" data-modal-toggle="form-modal">Tambah</button> --}}
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Jabatan</th>
                        <th scope="col">Divisi</th>
                        <th scope="col">tanggal aktif</th>
                        <th scope="col">Status</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $id => $item)
                        @if ($empFilter == 'resign')
                            @isset($item->resign)
                                @if ($item->resign->status == 3)
                                    <tr>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ $item->jabatan->nama }}</td>
                                        <td>{{ $item->divisi->nama }}</td>
                                        <td>
                                            @isset($item->detail->tgl_aktif)
                                                {{ date_format(new DateTime($item->detail->tgl_aktif), 'd F Y') }}
                                            @endisset
                                        </td>
                                        <td>
                                            @isset($item->resign)
                                                @if ($item->resign->status == 3)
                                                    Resign
                                                @else
                                                    Aktif
                                                @endif
                                            @else
                                                Aktif
                                            @endisset
                                        </td>
                                        <td>
                                            <button type="button"
                                                class="text-white background-blue font-semibold text-xs rounded-lg py-3 px-5"
                                                data-modal-toggle="form-modal-edit{{ $id }}">Edit</button>
                                            <button type="button"
                                                onclick="return removeAction('{{ url('karyawan-remove/' . $item->id) }}', 'Karyawan')"
                                                class="background-red py-3 px-5 rounded-lg text-white text-xs font-semibold">Hapus</button>
                                            <a href="{{ url('karyawan-download/' . $item->id) }}"
                                                class="background-forest-1 py-3 px-5 rounded-lg text-white text-xs font-semibold">Download</a>
                                        </td>
                                    </tr>
                                @endif
                            @else
                                @continue
                            @endisset
                        @elseif($empFilter == 'aktif')
                            @isset($item->resign)
                                @if ($item->resign->status == 3)
                                    @continue
                                @endif
                            @endisset
                            <tr>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->jabatan->nama }}</td>
                                <td>{{ $item->divisi->nama }}</td>
                                <td>
                                    @isset($item->detail->tgl_aktif)
                                        {{ date_format(new DateTime($item->detail->tgl_aktif), 'd F Y') }}
                                    @endisset
                                </td>
                                <td>
                                    @isset($item->resign)
                                        @if ($item->resign->status == 3)
                                            Resign
                                        @else
                                            Aktif
                                        @endif
                                    @else
                                        Aktif
                                    @endisset
                                </td>
                                <td>
                                    <button type="button"
                                        class="text-white background-blue font-semibold text-xs rounded-lg py-3 px-5"
                                        data-modal-toggle="form-modal-edit{{ $id }}">Edit</button>
                                    <button type="button"
                                        onclick="return removeAction('{{ url('karyawan-remove/' . $item->id) }}', 'Karyawan')"
                                        class="background-red py-3 px-5 rounded-lg text-white text-xs font-semibold">Hapus</button>
                                    <a href="{{ url('karyawan-download/' . $item->id) }}"
                                        class="background-forest-1 py-3 px-5 rounded-lg text-white text-xs font-semibold">Download</a>
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->jabatan->nama }}</td>
                                <td>{{ $item->divisi->nama }}</td>
                                <td>
                                    @isset($item->detail->tgl_aktif)
                                        {{ date_format(new DateTime($item->detail->tgl_aktif), 'd F Y') }}
                                    @endisset
                                </td>
                                <td>
                                    @isset($item->resign)
                                        @if ($item->resign->status == 3)
                                            Resign
                                        @else
                                            Aktif
                                        @endif
                                    @else
                                        Aktif
                                    @endisset
                                </td>
                                <td>
                                    <button type="button"
                                        class="text-white background-blue font-semibold text-xs rounded-lg py-3 px-5"
                                        data-modal-toggle="form-modal-edit{{ $id }}">Edit</button>
                                    <button type="button"
                                        onclick="return removeAction('{{ url('karyawan-remove/' . $item->id) }}', 'Karyawan')"
                                        class="background-red py-3 px-5 rounded-lg text-white text-xs font-semibold">Hapus</button>
                                    <a href="{{ url('karyawan-download/' . $item->id) }}"
                                        class="background-forest-1 py-3 px-5 rounded-lg text-white text-xs font-semibold">Download</a>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($users as $i => $item)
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
                        <p class="font-18 font-dark-4 font-semibold">Edit Karyawan - {{ $item->nama }}</p>
                        <hr class="my-5" />
                        <form action="{{ url('karyawan-edit' . '/' . $item->id) }}" method="post">
                            @csrf
                            <div class="mb-6">
                                <label for="nama" class="font-13 font-medium font-dark-2 block mb-3">Nama Lengkap <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="text" id="nama" name="nama"
                                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Nama"
                                        value="{{ $item->nama }}" required />
                                </div>
                            </div>
                            <div class="mb-6">
                                <label for="email" class="font-13 font-medium font-dark-2 block mb-3">Email <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="text" id="email" name="email"
                                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                        placeholder="Email" value="{{ $item->email }}" required />
                                </div>
                            </div>
                            <div class="mb-6">
                                <label for="alamat" class="font-13 font-medium font-dark-2 block mb-3">Alamat <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="text" id="alamat" name="alamat"
                                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                        placeholder="Alamat" value="{{ $item->alamat }}" required />
                                </div>
                            </div>
                            <div class="mb-6">
                                <label for="no_hp" class="font-13 font-medium font-dark-2 block mb-3">No. HP <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="text" id="no_hp" name="no_hp"
                                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                        placeholder="No. HP" value="{{ $item->no_hp }}" required />
                                </div>
                            </div>
                            <div class="mb-6">
                                <label for="tanggal" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Aktif
                                    <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="text" id="tanggal" name="tanggal_aktif"
                                        class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                                        placeholder="24-05-2022"
                                        @isset($item->detail->tgl_aktif) value="{{ date('d-m-Y', strtotime($item->detail->tgl_aktif)) }}" @endisset
                                        readonly required />
                                    <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                                </div>
                            </div>
                            <div class="mb-6">
                                <label for="jenis_kontrak" class="font-13 font-medium font-dark-2 block mb-3">Jenis
                                    Kontrak
                                    <span class="text-red-500">*</span></label>
                                <select id="jenis_kontrak" name="jenis_kontrak"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full"
                                    required>
                                    <option value="" selected disabled>Jenis Kontrak</option>
                                    @foreach ($kontraks as $itemk)
                                        <option value="{{ $itemk->id }}"
                                            @isset($item->detail->id_kontrak) 
                                                @if ($item->detail->id_kontrak == $itemk->id)
                                                    selected
                                                @endif
                                            @endisset>
                                            {{ $itemk->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="area" class="font-13 font-medium font-dark-2 block mb-3">Area <span
                                        class="text-red-500">*</span></label>
                                <select id="area" name="area"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full"
                                    required>
                                    <option value="" selected disabled>Pilih Area</option>
                                    @foreach ($areas as $itema)
                                        <option value="{{ $itema->id }}"
                                            @isset($item->detail->id_area) 
                                                @if ($item->detail->id_area == $itema->id)
                                                    selected
                                                @endif
                                            @endisset>
                                            {{ $itema->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="role_web" class="font-13 font-medium font-dark-2 block mb-3">Role Web <span
                                        class="text-red-500">*</span></label>
                                <select id="role_web" name="role_web"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full"
                                    required>
                                    <option value="" selected disabled>Pilih Role</option>
                                    @foreach ($roles as $itemr)
                                        <option value="{{ $itemr->id }}"
                                            @if ($item->role_web == $itemr->id) selected @endif>{{ $itemr->nama_role }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="role_aplikasi" class="font-13 font-medium font-dark-2 block mb-3">Role
                                    Aplikasi
                                    <span class="text-red-500">*</span></label>
                                <select id="role_aplikasi" name="role_aplikasi"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full"
                                    required>
                                    <option value="" selected disabled>Pilih Role</option>
                                    @foreach ($roles as $itemo)
                                        <option value="{{ $itemo->id }}"
                                            @if ($item->role_aplikasi == $itemo->id) selected @endif>{{ $itemo->nama_role }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="id_jabatan" class="font-13 font-medium font-dark-2 block mb-3">Jabatan
                                    Karyawan
                                    <span class="text-red-500">*</span></label>
                                <select id="id_jabatan" name="id_jabatan"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full"
                                    required>
                                    <option value="" selected disabled>Pilih Jabatan</option>
                                    @foreach ($jabatans as $itemo)
                                        <option value="{{ $itemo->id }}"
                                            @if ($item->id_jabatan == $itemo->id) selected @endif>{{ $itemo->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="id_divisi" class="font-13 font-medium font-dark-2 block mb-3">Divisi
                                    Karyawan
                                    <span class="text-red-500">*</span></label>
                                <select id="id_divisi" name="id_divisi"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full"
                                    required>
                                    <option value="" selected disabled>Pilih Divisi</option>
                                    @foreach ($divisis as $itemo)
                                        <option value="{{ $itemo->id }}"
                                            @if ($item->id_divisi == $itemo->id) selected @endif>{{ $itemo->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="jadwal" class="font-13 font-medium font-dark-2 block mb-3">Jadwal <span
                                        class="text-red-500">*</span></label>
                                <select id="jadwal" name="jadwal"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full"
                                    required>
                                    <option value="" selected disabled>Pilih Jadwal</option>
                                    @foreach ($jadwals as $itemj)
                                        <option value="{{ $itemj->id }}"
                                            @isset($item->detail->id_jadwal) 
                                                @if ($item->detail->id_jadwal == $itemj->id)
                                                    selected
                                                @endif
                                            @endisset>
                                            {{ $itemj->shift->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="lama_kontrak" class="font-13 font-medium font-dark-2 block mb-3">Lama Kontrak
                                    (Bulan)
                                    <span class="text-red-500">*</span></label>
                                <input type="number" id="lama_kontrak" name="lama_kontrak"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan Lama Kontrak"
                                    @isset($item->detail->lama_kontrak) value="{{ $item->detail->lama_kontrak }}" @endisset
                                    required />
                            </div>
                            <div class="mb-6">
                                <label for="gaji_pokok" class="font-13 font-medium font-dark-2 block mb-3">Gaji Pokok
                                    <span class="text-red-500">*</span></label>
                                <input type="number" id="gaji_pokok" name="gaji_pokok"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan Gaji Pokok"
                                    @isset($item->detail->gaji_pokok) value="{{ $item->detail->gaji_pokok }}" @endisset
                                    required />
                            </div>
                            <div class="mb-6">
                                <label for="nama_rek" class="font-13 font-medium font-dark-2 block mb-3">Nama Rekening
                                    <span class="text-red-500">*</span></label>
                                <input type="text" id="nama_rek" name="nama_rek"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan Nama Rekening"
                                    @isset($item->detail->nama_rekening) value="{{ $item->detail->nama_rekening }}" @endisset
                                    required />
                            </div>
                            <div class="mb-6">
                                <label for="no_rek" class="font-13 font-medium font-dark-2 block mb-3">No. Rekening
                                    <span class="text-red-500">*</span></label>
                                <input type="text" id="no_rek" name="no_rek"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan No. Rekening"
                                    @isset($item->detail->no_rekening) value="{{ $item->detail->no_rekening }}" @endisset
                                    required />
                            </div>
                            <div class="mb-6">
                                <label for="nip" class="font-13 font-medium font-dark-2 block mb-3">NIP
                                    <span class="text-red-500">*</span></label>
                                <input type="text" id="nip" name="nip"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan NIP"
                                    @isset($item->detail->nip) value="{{ $item->detail->nip }}" @endisset
                                    required />
                            </div>
                            <div class="mb-6">
                                <label for="nik" class="font-13 font-medium font-dark-2 block mb-3">NIK
                                    <span class="text-red-500">*</span></label>
                                <input type="text" id="nik" name="nik"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan NIK"
                                    @isset($item->detail->nik) value="{{ $item->detail->nik }}" @endisset
                                    required />
                            </div>
                            <div class="mb-6">
                                <label for="npwp" class="font-13 font-medium font-dark-2 block mb-3">NPWP
                                    <span class="text-red-500">*</span></label>
                                <input type="text" id="npwp" name="npwp"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan NPWP"
                                    @isset($item->detail->npwp) value="{{ $item->detail->npwp }}" @endisset
                                    required />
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

                $('#dropdown-employee').removeClass('hidden');

                $('#status').change(function(e) {
                    e.preventDefault();
                    location.href = "{{ url('karyawan-list') }}/" + $(
                        this).val();
                });
                $('.get-date').daterangepicker({
                    locale: {
                        format: 'DD-MM-YYYY',
                    },
                    singleDatePicker: true,
                    showDropdowns: true,
                    maxYear: parseInt(moment().format('YYYY'), 10)
                });
            });
        </script>
    @endpush
@endsection
