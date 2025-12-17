@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Hiring <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Iklan Karir</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Edit Iklan Karir</p>
        <form action="{{ url('job-update/'.$career->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="old_image" value="{{ $career->url_image }}">
            <div class="grid xl:grid-cols-2 xl:gap-x-7">
                <div class="mb-6">
                    <label for="area" class="font-13 font-medium font-dark-2 block mb-3">Area <span
                            class="text-red-500">*</span></label>
                    <select id="area" name="area"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                        required>
                        <option value="" disabled>Pilih Area</option>
                        @foreach ($areas as $item)
                            <option value="{{ $item->id }}" @if($item->id == $career->id_area) selected @endif>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="kontrak" class="font-13 font-medium font-dark-2 block mb-3">Jenis Kontrak <span
                            class="text-red-500">*</span></label>
                    <select id="kontrak" name="kontrak"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                        required>
                        <option value="" disabled>Pilih Jenis Kontrak</option>
                        @foreach ($kontraks as $item)
                            <option value="{{ $item->id }}" @if($item->id == $career->id_jenis_kerja) selected @endif>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid xl:grid-cols-3 xl:gap-x-7">
                <div class="mb-6">
                    <label for="nama" class="font-13 font-medium font-dark-2 block mb-3">Nama <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="nama" name="nama" value="{{ $career->nama }}"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Nama"
                        required />
                </div>
                <div class="mb-6">
                    <label for="min" class="font-13 font-medium font-dark-2 block mb-3">Min. Pengalaman (Tahun) <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="min" name="min" value="{{ $career->min_pengalaman }}" 
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Pengalaman"
                        required />
                </div>
                <div class="mb-6">
                    <label for="maks" class="font-13 font-medium font-dark-2 block mb-3">Max. Pengalaman (Tahun) <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="maks" name="maks"  value="{{ $career->max_pengalaman }}"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Pengalaman"
                        required />
                </div>
            </div>
            <div class="grid xl:grid-cols-2 xl:gap-x-7">
                <div class="mb-6">
                    <label for="job_desc" class="font-13 font-medium font-dark-2 block mb-2">Job Description <span
                            class="text-red-500">*</span></label>
                    <textarea id="job_desc" name="job_desc" rows="4"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Job Description" required>{{ $career->job_desc }}</textarea>
                </div>
                <div class="mb-6">
                    <label for="job_req" class="font-13 font-medium font-dark-2 block mb-2">Job Requirements <span
                            class="text-red-500">*</span></label>
                    <textarea id="job_req" name="job_req" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Job Requirements" required>{{ $career->job_rec }}</textarea>
                </div>
            </div>
            <div class="mb-6">
                <label for="lampiran" class="font-13 font-medium font-dark-2 block mb-2">Image</label>
                <div class="box margin-top-10">
                    <input type="file" name="lampiran" id="file-1" class="inputfile inputfile-1"
                        data-multiple-caption="{count} files selected" />
                    <label for="file-1">
                        <span id="unggah_name">{{ $career->url_image }}</span>
                    </label>
                </div>
            </div>
            <hr class="my-7" />
            <div class="flex justify-end flex-wrap mt-10">
                <button type="button"
                    class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2">Kembali</button>
                <button type="submit"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Simpan</button>
            </div>
        </form>
    </div>

    <div id="qrcode-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <form action="" method="post">
                        <p>QRCode</p>
                        <div class="grid grid-cols-2 gap-7">
                            <button type="button"
                                class="font-dark-2 background-gray font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="qrcode-modal">Kembali</button>
                            <button type="submit"
                                class="text-white background-blue font-semibold font-14 rounded-lg py-3 px-5">Salin QR
                                Code</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $('.select-combo').select2();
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
