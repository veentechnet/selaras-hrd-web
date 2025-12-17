@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Agenda Interview
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Pengajuan</p>
        <form action="{{ url('ajukan-agenda') }}" method="post">
            @csrf
            <div class="grid xl:grid-cols-2 xl:gap-x-7">
                <div class="mb-6">
                    <label for="pelamar" class="font-13 font-medium font-dark-2 block mb-3">Pelamar <span
                            class="text-red-500">*</span></label>
                    <select id="pelamar" name="pelamar"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                        required>
                        <option value="" selected disabled>Masukkan Pelamar</option>
                        @foreach ($users as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="area" class="font-13 font-medium font-dark-2 block mb-3">Lokasi <span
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
                    <label for="jam" class="font-13 font-medium font-dark-2 block mb-2">Jam Interview <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="jam" name="jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker"
                        placeholder="Pilih Jam" required />
                </div>
                <div class="mb-6">
                    <label for="tanggal" class="font-13 font-medium font-dark-2 block mb-3">Tanggal <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="tanggal" name="tanggal"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                            placeholder="24-05-2022" readonly required />
                        <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                    </div>
                </div>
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
            $('.timepicker').mdtimepicker({
                theme: 'green',
                readOnly: true,
            });
            $('.get-date').daterangepicker({
                locale: {
                    format: 'DD-MM-YYYY',
                },
                singleDatePicker: true,
                showDropdowns: true,

                maxYear: parseInt(moment().format('YYYY'), 10)
            });
        </script>
    @endpush
@endsection
