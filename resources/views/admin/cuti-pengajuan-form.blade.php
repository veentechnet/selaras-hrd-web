@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Cuti <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Pengajuan Cuti</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Pengajuan Cuti</p>
        <div class="mb-6">
            <p class="font-13 font-medium font-dark-2 block mb-3">Sisa Jatah Cuti</p>
            <ul class="font-12 font-medium font-dark-2 block mb-3">
                @foreach ($totalPaidLeave as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
        <form action="{{ url('ajukan-cuti') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="grid xl:grid-cols-2 xl:gap-7">
                <div class="mb-6">
                    <label for="tanggal_form" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Mulai <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="tanggal_form" name="tanggal_form"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                            placeholder="24-05-2022" readonly required />
                        <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                    </div>
                </div>
                <div class="mb-6">
                    <label for="lama_cuti" class="font-13 font-medium font-dark-2 block mb-3">Lama Cuti (Hari) <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="lama_cuti" name="lama_cuti"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Lama Izin"
                        required />
                </div>
            </div>
            <div class="grid xl:grid-cols-2 xl:gap-7">
                <div class="mb-6">
                    <label for="kategori" class="font-13 font-medium font-dark-2 block mb-3">Kategori <span
                            class="text-red-500">*</span></label>
                    <select id="kategori" name="kategori"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo" required>
                        <option value="" selected disabled>Pilih Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="pengganti" class="font-13 font-medium font-dark-2 block mb-3">Pengganti</label>
                    <select id="pengganti" name="pengganti"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option value="" selected disabled>Masukkan Pengganti</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-6">
                <label for="catatan" class="font-13 font-medium font-dark-2 block mb-2">Catatan</label>
                <textarea id="catatan" name="catatan" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Catatan"></textarea>
            </div>
            <div class="mb-6">
                <label for="lampiran" class="font-13 font-medium font-dark-2 block mb-2">Lampiran</label>
                <div class="box margin-top-10">
                    <input type="file" name="lampiran" id="file-1" class="inputfile inputfile-1"
                        data-multiple-caption="{count} files selected" />
                    <label for="file-1">
                        <span id="unggah_name">Unggah</span>
                    </label>
                </div>
            </div>
            <p>Disetujui Oleh Manager</p>
            <p>Diketahui Oleh HRD</p>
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

            $('#dropdown-cuti').removeClass('hidden');
        </script>
    @endpush
@endsection
