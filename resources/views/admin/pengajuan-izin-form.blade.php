@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Kehadiran <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Pengajuan Izin</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Pengajuan Izin Tidak Masuk</p>
        <form action="{{ url('ajukan-izin') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="grid xl:grid-cols-3 xl:gap-7">
                <div class="mb-6">
                    <label for="tanggal_form" class="font-13 font-medium font-dark-2 block mb-3">Mulai Izin Tanggal <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="tanggal_form" name="tanggal_form"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                            placeholder="24-05-2022" readonly required />
                        <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                    </div>
                </div>
                <div class="mb-6">
                    <label for="lama_izin" class="font-13 font-medium font-dark-2 block mb-3">Lama Izin (Hari) <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="lama_izin" name="lama_izin"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Lama Izin"
                        required />
                </div>
                <div class="mb-6">
                    <label for="kategori" class="font-13 font-medium font-dark-2 block mb-3">Kategori <span
                            class="text-red-500">*</span></label>
                    <select id="kategori" name="kategori"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo" required>
                        <option value="" selected disabled>Masukkan Kategori Izin</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid xl:grid-cols-2 xl:gap-7">
                <div class="mb-6">
                    <label for="penanggung_jawab" class="font-13 font-medium font-dark-2 block mb-3">Penanggung Jawab <span
                            class="text-red-500">*</span></label>
                    <select id="penanggung_jawab" name="penanggung_jawab"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo" required>
                        <option value="" selected disabled>Masukkan Penanggung Jawab</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="alasan" class="font-13 font-medium font-dark-2 block mb-3">Alasan Izin <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="alasan" name="alasan"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Alazan"
                        required />
                </div>
            </div>
            <div class="mb-6">
                <label for="lampiran" class="font-13 font-medium font-dark-2 block mb-2">Lampiran</label>
                <div class="box margin-top-10">
                    <input type="file" name="lampiran" id="file-1" class="inputfile inputfile-1"
                        data-multiple-caption="{count} files selected" required />
                    <label for="file-1">
                        <span id="unggah_name">Unggah</span>
                    </label>
                </div>
            </div>
            <div class="flex justify-end flex-wrap mt-10">
                <button type="button"
                    class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2">Kembali</button>
                <button type="submit"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            $('.select-combo').select2();
            $('.get-date').daterangepicker({
                locale: {
                    format: 'DD-MM-YYYY',
                },
                singleDatePicker: true,
                showDropdowns: true,

                maxYear: parseInt(moment().format('YYYY'), 10)
            });
            var inputs = document.querySelectorAll('.inputfile');
            Array.prototype.forEach.call(inputs, function(input) {
                var label = input.nextElementSibling,
                    labelVal = label.innerHTML;

                input.addEventListener('change', function(e) {
                    var fileName = '';
                    if (this.files && this.files.length > 1)
                        fileName = (this.getAttribute('data-multiple-caption') || '').replace('{count}', this
                            .files.length);
                    else
                        fileName = e.target.value.split('\\').pop();

                    $('#unggah_name').html(fileName);
                });
                input.addEventListener('focus', function() {
                    input.classList.add('has-focus');
                });
                input.addEventListener('blur', function() {
                    input.classList.remove('has-focus');
                });

                $('#dropdown-present').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
