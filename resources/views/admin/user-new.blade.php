@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Karyawan
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold mb-3">Persetujuan Karyawan</p>
                <p class="font-16 font-gray font-medium">Terdapat <span class="font-semibold font-blue-2">{{ count($users) }}
                        Karyawan</span></p>
            </div>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">NAMA</th>
                        <th scope="col">Email</th>
                        <th scope="col">Divisi</th>
                        <th scope="col">Jabatan</th>
                        <th scope="col">Status</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $id => $item)
                        <tr>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->divisi->nama }}</td>
                            <td>{{ $item->jabatan->nama }}</td>
                            <td>
                                @switch($item->status_persetujuan)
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

                                    @case(1)
                                        <span
                                            class="background-forest-5 p-3 rounded-lg font-forest-2 font-12 font-medium block text-center">
                                            Disetujui</span>
                                    @break

                                    @default
                                @endswitch
                            </td>
                            <td>
                                @if ($item->status_persetujuan == 0)
                                    <a href="{{ url('denied-user/' . $item->id) }}"
                                        class="background-red py-3 px-5 rounded-lg text-white font-13 font-semibold">Ditolak</a>
                                    <button type="button"
                                        class="text-white background-blue font-semibold font-14 rounded-lg py-3 px-5"
                                        data-modal-toggle="form-modal-edit{{ $id }}">Disetujui</button>
                                @endif
                            </td>
                        </tr>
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
                        <p class="font-18 font-dark-4 font-semibold">Persetujuan Akun - {{ $item->nama }}</p>
                        <hr class="my-5" />
                        <form action="{{ url('approve-user' . '/' . $item->id) }}" method="post">
                            @csrf
                            <div class="mb-6">
                                <label for="tanggal" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Aktif <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="text" id="tanggal" name="tanggal_aktif"
                                        class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                                        placeholder="24-05-2022" readonly required />
                                    <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                                </div>
                            </div>
                            <div class="mb-6">
                                <label for="jenis_kontrak" class="font-13 font-medium font-dark-2 block mb-3">Jenis Kontrak
                                    <span class="text-red-500">*</span></label>
                                <select id="jenis_kontrak" name="jenis_kontrak"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full"
                                    required>
                                    <option value="" selected disabled>Jenis Kontrak</option>
                                    @foreach ($kontraks as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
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
                                    @foreach ($areas as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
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
                                    @foreach ($roles as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama_role }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="role_aplikasi" class="font-13 font-medium font-dark-2 block mb-3">Role Aplikasi
                                    <span class="text-red-500">*</span></label>
                                <select id="role_aplikasi" name="role_aplikasi"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full"
                                    required>
                                    <option value="" selected disabled>Pilih Role</option>
                                    @foreach ($roles as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama_role }}</option>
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
                                    @foreach ($jadwals as $item)
                                        <option value="{{ $item->id }}">{{ $item->shift->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="lama_kontrak" class="font-13 font-medium font-dark-2 block mb-3">Lama Kontrak
                                    (Bulan)
                                    <span class="text-red-500">*</span></label>
                                <input type="number" id="lama_kontrak" name="lama_kontrak"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan Lama Kontrak" required />
                            </div>
                            <div class="mb-6">
                                <label for="gaji_pokok" class="font-13 font-medium font-dark-2 block mb-3">Gaji Pokok
                                    <span class="text-red-500">*</span></label>
                                <input type="number" id="gaji_pokok" name="gaji_pokok"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan Gaji Pokok" required />
                            </div>
                            <div class="mb-6">
                                <label for="nama_rek" class="font-13 font-medium font-dark-2 block mb-3">Nama Rekening
                                    <span class="text-red-500">*</span></label>
                                <input type="text" id="nama_rek" name="nama_rek"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan Nama Rekening" required />
                            </div>
                            <div class="mb-6">
                                <label for="no_rek" class="font-13 font-medium font-dark-2 block mb-3">No. Rekening
                                    <span class="text-red-500">*</span></label>
                                <input type="text" id="no_rek" name="no_rek"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan No. Rekening" required />
                            </div>
                            <div class="mb-6">
                                <label for="nip" class="font-13 font-medium font-dark-2 block mb-3">NIP
                                    <span class="text-red-500">*</span></label>
                                <input type="text" id="nip" name="nip"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan NIP" required />
                            </div>
                            <div class="mb-6">
                                <label for="nik" class="font-13 font-medium font-dark-2 block mb-3">NIK
                                    <span class="text-red-500">*</span></label>
                                <input type="text" id="nik" name="nik"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan NIK" required />
                            </div>
                            <div class="mb-6">
                                <label for="npwp" class="font-13 font-medium font-dark-2 block mb-3">NPWP
                                    <span class="text-red-500">*</span></label>
                                <input type="text" id="npwp" name="npwp"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder=" Masukkan NPWP" required />
                            </div>
                            <button type="submit"
                                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5 w-full mt-6">Setujui</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @push('scripts')
        <script>
            $(function() {
                $('#table').DataTable({
                    fixedColumns: true,
                    'aaSorting': [],
                });

                $('.get-date').daterangepicker({
                    locale: {
                        format: 'DD-MM-YYYY',
                    },
                    singleDatePicker: true,
                    showDropdowns: true,
                    maxYear: parseInt(moment().format('YYYY'), 10)
                });

                $('#dropdown-employee').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
