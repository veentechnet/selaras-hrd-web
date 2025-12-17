@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Lembur <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Pengajuan Lembur</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Ajukan Lembur</p>
        <form action="{{ url('ajukan-lembur') }}" method="post">
            @csrf
            <div class="grid xl:grid-cols-2 xl:gap-7">
                <div class="mb-6">
                    <label for="tanggal_form" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Lembur <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="tanggal_form" name="tanggal_form"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                            placeholder="24-05-2022" readonly required />
                        <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                    </div>
                </div>
                <div class="mb-6">
                    <label for="penanggung_jawab" class="font-13 font-medium font-dark-2 block mb-3">Penanggung Jawab <span
                            class="text-red-500">*</span></label>
                    <select id="penanggung_jawab" name="penanggung_jawab"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                        required>
                        <option value="" selected disabled>Masukkan Penanggung Jawab</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid xl:grid-cols-2 xl:gap-7">
                <div class="mb-6">
                    <label for="mulai_jam" class="font-13 font-medium font-dark-2 block mb-2">Mulai Pukul <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="mulai_jam" name="mulai_jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker"
                        placeholder="Pilih Mulai Jam" required />
                </div>
                <div class="mb-6">
                    <label for="sampai_jam" class="font-13 font-medium font-dark-2 block mb-2">Sampai
                        Pukul <span class="text-red-500">*</span></label>
                    <input type="text" id="sampai_jam" name="sampai_jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker"
                        placeholder="Pilih Sampai Jam" required />
                </div>
            </div>
            <div class="mb-6">
                <label for="catatan" class="font-13 font-medium font-dark-2 block mb-2">Catatan <span
                        class="text-red-500">*</span></label>
                <textarea id="catatan" name="catatan" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Catatan" required></textarea>
            </div>
            <div class="mb-6">
                <label for="deskripsi" class="font-13 font-medium font-dark-2 block mb-2">Deskripsi <span
                        class="text-red-500">*</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Deskripsi" required></textarea>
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
            $('.timepicker').mdtimepicker({
                theme: 'green',
                readOnly: true,
            });
            $('#dropdown-lembur').removeClass('hidden');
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
