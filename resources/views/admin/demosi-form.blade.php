@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Demosi/Mutasi/Promosi <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Pengajuan</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Pengajuan</p>
        <form action="{{ url('ajukan-demosi') }}" method="post">
            @csrf
            <div class="grid xl:grid-cols-3 xl:gap-7">
                <div class="mb-6">
                    <label for="karyawan" class="font-13 font-medium font-dark-2 block mb-3">Karyawan <span
                            class="text-red-500">*</span></label>
                    <select id="karyawan" name="karyawan"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                        required>
                        <option value="" selected disabled>Pilih Karyawan</option>
                        @foreach ($users as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="area" class="font-13 font-medium font-dark-2 block mb-3">Area <span
                            class="text-red-500">*</span></label>
                    <select id="area" name="area"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                        required>
                        <option value="" selected disabled>Pilih Area</option>
                        @foreach ($areas as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="mode" class="font-13 font-medium font-dark-2 block mb-3">Mode <span
                            class="text-red-500">*</span></label>
                    <select id="mode" name="mode"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                        required>
                        <option value="" selected disabled>Pilih Mode</option>
                        <option value="0">Demosi</option>
                        <option value="1">Mutasi</option>
                        <option value="2">Promosi</option>
                    </select>
                </div>
            </div>
            <div class="grid xl:grid-cols-2 xl:gap-7">
                <div class="mb-6">
                    <label for="jabatan" class="font-13 font-medium font-dark-2 block mb-3">Jabatan Baru <span
                            class="text-red-500">*</span></label>
                    <select id="jabatan" name="jabatan"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                        required>
                        <option value="" selected disabled>Pilih Jabatan</option>
                        @foreach ($jabatan as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="divisi" class="font-13 font-medium font-dark-2 block mb-3">Divisi Baru <span
                            class="text-red-500">*</span></label>
                    <select id="divisi" name="divisi"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                        required>
                        <option value="" selected disabled>Pilih Divisi</option>
                        @foreach ($divisi as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-6">
                <label for="alasan" class="font-13 font-medium font-dark-2 block mb-2">Alasan <span
                        class="text-red-500">*</span></label>
                <textarea id="alasan" name="alasan" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Alasan Mutasi" required></textarea>
            </div>
            <div class="flex justify-end flex-wrap mt-10">
                <button type="button"
                    class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2">Kembali</button>
                <button type="submit"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Simpan</button>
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
