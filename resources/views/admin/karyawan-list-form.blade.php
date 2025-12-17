@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Karyawan <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Daftar Karyawan</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Karyawan</p>
        <form action="" method="post">
            <div class="grid grid-cols-2 gap-7">
                <div class="mb-6">
                    <label for="nama" class="font-13 font-medium font-dark-2 block mb-3">Nama</label>
                    <input type="text" id="nama" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Nama" required />
                </div>
                <div class="mb-6">
                    <label for="no_ktp" class="font-13 font-medium font-dark-2 block mb-3">No. KTP</label>
                    <input type="text" id="no_ktp" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan No. KTP" required />
                </div>
            </div>
            <div class="grid grid-cols-3 gap-7">
                <div class="mb-6">
                    <label for="no_tel" class="font-13 font-medium font-dark-2 block mb-2">No Telepon</label>
                    <input type="tel" id="no_tel"
                        class="border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan No. Telepon" pattern="[0-9]" required />
                </div>
                <div class="mb-6">
                    <label for="no_hp" class="font-13 font-medium font-dark-2 block mb-2">No HP</label>
                    <input type="tel" id="no_hp"
                        class="border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan No HP" pattern="[0-9]" required />
                </div>
                <div class="mb-6">
                    <label for="email" class="font-13 font-medium font-dark-2 block mb-2">Email</label>
                    <input type="email" id="email"
                        class="border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Email"required />
                </div>
            </div>
            <div class="grid grid-cols-2 gap-7">
                <div class="mb-6">
                    <label for="tempat_lahir" class="font-13 font-medium font-dark-2 block mb-3">Tempat Lahir</label>
                    <input type="text" id="tempat_lahir" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Tempat Lahir" required />
                </div>
                <div class="mb-6">
                    <label for="tanggal_form" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Lahir</label>
                    <div class="relative">
                        <input type="text" id="tanggal_form"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                            placeholder="24/05/2022" readonly required />
                        <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                    </div>
                </div>
            </div>
            <div class="mb-6">
                <label for="alamat" class="font-13 font-medium font-dark-2 block mb-2">Alamat</label>
                <textarea id="alamat" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Alamat" required></textarea>
            </div>
            <div class="grid grid-cols-2 gap-7">
                <div class="mb-6">
                    <label for="jabatan" class="font-13 font-medium font-dark-2 block mb-3">Jabatan</label>
                    <select id="jabatan"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Masukkan Jabatan</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="divisi" class="font-13 font-medium font-dark-2 block mb-3">Divisi</label>
                    <select id="divisi"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Masukkan Divisi</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-7">
                <div class="mb-6">
                    <label for="manager" class="font-13 font-medium font-dark-2 block mb-3">Manager</label>
                    <select id="manager"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Masukkan Manager</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="supervisor" class="font-13 font-medium font-dark-2 block mb-3">Supervisor</label>
                    <select id="supervisor"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Masukkan Supervisor</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="staff" class="font-13 font-medium font-dark-2 block mb-3">Staff</label>
                    <select id="staff"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Masukkan Staff</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
            </div>
            <div class="mb-6">
                <label for="status" class="font-13 font-medium font-dark-2 block mb-3">Status</label>
                <select id="status"
                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                    <option selected>Masukkan Status</option>
                    <option value="Juli">Pin</option>
                </select>
            </div>
            <div class="flex justify-end flex-wrap mt-10">
                <button type="button"
                    class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2">Kembali</button>
                <button type="submit"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Ajukan</button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            $('.select-combo').select2();
            $('.get-date').daterangepicker({
                locale: {
                    format: 'DD/MM/YYYY',
                },
                singleDatePicker: true,
                showDropdowns: true,

                maxYear: parseInt(moment().format('YYYY'), 10)
            });
        </script>
    @endpush
@endsection
