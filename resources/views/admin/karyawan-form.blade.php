@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Karyawan <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Pengajuan Karyawan</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Pengajuan Karyawan</p>
        <p class="font-gray font-medium font-14 mb-6">Membutuhkan Posisi</p>
        <form action="" method="post">
            <div class="grid grid-cols-2 gap-7">
                <div class="mb-6">
                    <label for="jabatan" class="font-13 font-medium font-dark-2 block mb-3">Jabatan <span
                            class="text-red-500">*</span></label>
                    <select id="jabatan"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Masukkan Jabatan</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="divisi" class="font-13 font-medium font-dark-2 block mb-3">Divisi <span
                            class="text-red-500">*</span></label>
                    <select id="divisi"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Masukkan Divisi</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-7">
                <div class="mb-6">
                    <label for="jumlah" class="font-13 font-medium font-dark-2 block mb-3">Jumlah <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="jumlah" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Jumlah" required />
                </div>
                <div class="mb-6">
                    <label for="tanggal_form" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Dibutuhkan <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="tanggal_form"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                            placeholder="24/05/2022" readonly required />
                        <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                    </div>
                </div>
            </div>
            <div class="mb-6">
                <label for="alasan_butuh" class="font-13 font-medium font-dark-2 block mb-2">Alasan Kebutuhan Karyawan</label>
                <textarea id="alasan_butuh" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Alasan Kebutuhan Karyawan" required></textarea>
            </div>
            <p class="font-gray font-medium font-14 mb-6">Kualifikasi</p>
            <div class="grid grid-cols-2 gap-x-7">
                <div class="mb-6">
                    <label for="umur" class="font-13 font-medium font-dark-2 block mb-3">Umur <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="umur" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Umur" required />
                </div>
                <div class="mb-6">
                    <label for="pendidikan" class="font-13 font-medium font-dark-2 block mb-3">Pendidikan <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="pendidikan" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Pendidikan" required />
                </div>
                <div class="mb-6">
                    <label for="pengalaman" class="font-13 font-medium font-dark-2 block mb-3">Pengalaman <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="pengalaman" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Pengalaman" required />
                </div>
                <div class="mb-6">
                    <label for="hardskill" class="font-13 font-medium font-dark-2 block mb-3">Hardskill <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="hardskill" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Hardskill" required />
                </div>
                <div class="mb-6">
                    <label for="foftskill" class="font-13 font-medium font-dark-2 block mb-3">Softskill <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="foftskill" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Softskill" required />
                </div>
                <div class="mb-6">
                    <label for="kemampuan_bahasa" class="font-13 font-medium font-dark-2 block mb-3">Kemampuan Bahasa <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="kemampuan_bahasa" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Kemampuan Bahasa" required />
                </div>
                <div class="mb-6">
                    <label for="uraian" class="font-13 font-medium font-dark-2 block mb-2">Uraian/Tanggung Jawab Pekerjaan</label>
                    <textarea id="uraian" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Uraian/Tanggung Jawab Pekerjaan" required></textarea>
                </div>
                <div class="mb-6">
                    <label for="ruang_lingkup" class="font-13 font-medium font-dark-2 block mb-2">Ruang Lingkup Pekerjaan</label>
                    <textarea id="ruang_lingkup" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Ruang Lingkup Pekerjaan" required></textarea>
                </div>
            </div>
            <p class="font-gray font-medium font-14 mb-6">Persetujuan</p>
            <div class="grid grid-cols-2 gap-x-7">
                <div class="mb-6">
                    <label for="diajukan_oleh" class="font-13 font-medium font-dark-2 block mb-3">Diajukan oleh <span
                            class="text-red-500">*</span></label>
                    <select id="diajukan_oleh"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Masukkan Diajukan oleh</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="diterima_oleh" class="font-13 font-medium font-dark-2 block mb-3">Diterima Oleh <span
                            class="text-red-500">*</span></label>
                    <select id="diterima_oleh"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Masukkan Diterima Oleh</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="disetujui_oleh" class="font-13 font-medium font-dark-2 block mb-3">Disetujui/Ditangguhkan/Ditolak <span
                            class="text-red-500">*</span></label>
                    <select id="disetujui_oleh"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Masukkan Disetujui/Ditangguhkan/Ditolak</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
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
