@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Pengunduran Diri <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Form Pengunduran Diri</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Pengunduran Diri</p>
        <form action="{{ url('ajukan-resign') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="grid xl:grid-cols-2 xl:gap-x-7">
                <div class="mb-6">
                    <label for="tanggal_gabung" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Bergabung <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="tanggal_gabung" name="tanggal_gabung"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                            placeholder="24-05-2022" readonly required />
                        <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                    </div>
                </div>
                <div class="mb-6">
                    <label for="nama_ganti" class="font-13 font-medium font-dark-2 block mb-3">Digantikan Oleh <span
                            class="text-red-500">*</span></label>
                    <select id="nama_ganti" name="nama_ganti"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                        required>
                        <option value="" selected disabled>Masukkan Nama</option>
                        @foreach ($users as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-6">
                <label for="fasilitas_dikembalikan" class="font-13 font-medium font-dark-2 block mb-2">Fasilitas yang
                    Dikembalikan <span class="text-red-500">*</span></label>
                <textarea id="fasilitas_dikembalikan" name="fasilitas_dikembalikan" rows="4"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Fasilitas yang Dikembalikan"
                    required></textarea>
            </div>
            <div class="mb-6">
                <label for="alasan_mundur" class="font-13 font-medium font-dark-2 block mb-2">Alasan Pengunduran Diri <span
                        class="text-red-500">*</span></label>
                <textarea id="alasan_mundur" name="alasan_mundur" rows="4"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Alasan Pengunduran Diri"
                    required></textarea>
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

            $('#dropdown-resign').removeClass('hidden');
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
            });
        </script>
    @endpush
@endsection
