@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Cuti <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Pengajuan Cuti Pengganti</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Pengajuan Cuti Pengganti</p>
        <form action="" method="post">
            <div class="grid grid-cols-2 gap-7">
                <div class="mb-6">
                    <label for="nama_lengkap" class="font-13 font-medium font-dark-2 block mb-3">Nama Lengkap <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="nama_lengkap"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Nama Lengkap" required />
                </div>
                <div class="mb-6">
                    <label for="tanggal_form" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Mulai <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="tanggal_form"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                            placeholder="24/05/2022" readonly required />
                        <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-7">
                <div class="mb-6">
                    <label for="jabatan" class="font-13 font-medium font-dark-2 block mb-3">Jabatan <span
                            class="text-red-500">*</span></label>
                    <select id="jabatan"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Pilih Jabatan</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="divisi" class="font-13 font-medium font-dark-2 block mb-3">Divisi <span
                            class="text-red-500">*</span></label>
                    <select id="divisi"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Pilih Divisi</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-7">
                <div class="mb-6">
                    <label for="hari_cuti" class="font-13 font-medium font-dark-2 block mb-3">Hari Cuti Pengganti <span
                            class="text-red-500">*</span></label>
                    <select id="hari_cuti"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Pilih Hari Cuti</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="lama_hari" class="font-13 font-medium font-dark-2 block mb-3">Lama Hari <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="lama_hari" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Lama Hari" required />
                </div>
            </div>
            <div class="grid grid-cols-2 gap-7">
                <div class="mb-6">
                    <label for="diganti_oleh" class="font-13 font-medium font-dark-2 block mb-3">Digantikan Oleh <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="diganti_oleh"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Digantikan Oleh" required />
                </div>
                <div class="mb-6">
                    <label for="diketahui_oleh" class="font-13 font-medium font-dark-2 block mb-3">Diketahui Oleh <span
                            class="text-red-500">*</span></label>
                    <select id="diketahui_oleh"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Masukkan Diketahui Oleh</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
            </div>
            <div class="mb-6">
                <label for="disetujui_oleh" class="font-13 font-medium font-dark-2 block mb-3">Disetujui Oleh <span
                        class="text-red-500">*</span></label>
                <select id="disetujui_oleh"
                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                    <option selected>Masukkan Disetujui Oleh</option>
                    <option value="Juli">Pin</option>
                </select>
            </div>
            <div class="mb-6">
                <label for="catatan" class="font-13 font-medium font-dark-2 block mb-2">Catatan</label>
                <textarea id="catatan" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Catatan" required></textarea>
            </div>
            <div class="flex justify-end flex-wrap mt-10">
                <button type="button"
                    class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2">Kembali</button>
                <button type="submit"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Kirim</button>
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
