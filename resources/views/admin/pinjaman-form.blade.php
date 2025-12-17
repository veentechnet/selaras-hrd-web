@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Pinjaman <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Pengajuan Pinjaman</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Ajukan Pinjaman</p>
        <form action="{{ url('ajukan-pinjaman') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="grid xl:grid-cols-2 xl:gap-x-7">
                <div class="mb-6">
                    <label for="tanggal_form" class="font-13 font-medium font-dark-2 block mb-3">Tanggal <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="tanggal_form" name="tanggal"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                            placeholder="24/05/2022" readonly required />
                        <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                    </div>
                </div>
                <div class="mb-6">
                    <label for="nominal_pinjam" class="font-13 font-medium font-dark-2 block mb-3">Nominal Pinjam <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="nominal_pinjam" name="nominal_pinjam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Nominal Pinjam" required />
                </div>
                <div class="mb-6">
                    <label for="untuk_bayar" class="font-13 font-medium font-dark-2 block mb-3">Alasan Peminjaman<span
                            class="text-red-500">*</span></label>
                    <input type="text" id="untuk_bayar" name="untuk_bayar"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Alasan Peminjaman" required />
                </div>
                <div class="mb-6">
                    <label for="cicilan" class="font-13 font-medium font-dark-2 block mb-3">Cicilan (Bulan) <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="cicilan" name="cicilan"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Cicilan"
                        required />
                </div>
            </div>
            <p class="font-16 font-gray font-semibold mb-6">PENGHASILAN & PENGAJUAN</p>
            <div class="grid xl:grid-cols-2 xl:gap-7">
                <div class="mb-6">
                    <label for="gaji_bersih" class="font-13 font-medium font-dark-2 block mb-3">Gaji Pokok</label>
                    <p class="font-13 font-medium font-dark-2 block mb-3">Rp {{ number_format(Auth::user()->detail->gaji_pokok, 2, ',', '.') }}</p>
                    <input type="hidden" name="gaji_bersih" value="{{ Auth::user()->detail->gaji_pokok }}" />
                </div>
                <div class="mb-6">
                    <label for="hutang" class="font-13 font-medium font-dark-2 block mb-3">Hutang</label>
                    <p class="font-13 font-medium font-dark-2 block mb-3">Rp {{ number_format($loanTotal, 2, ',', '.') }}</p>
                    <input type="hidden" name="hutang" value="{{ $loanTotal }}" />
                </div>
            </div>
            <p>Disetujui Oleh Dept. Head</p>
            <p>Diketahui Oleh HRD</p>
            {{-- <div class="mb-6">
                <label for="lampiran" class="font-13 font-medium font-dark-2 block mb-2">Lampiran <span
                    class="text-red-500">*</span></label>
                <div class="box margin-top-10">
                    <input type="file" name="lampiran" id="file-1" class="inputfile inputfile-1"
                        data-multiple-caption="{count} files selected" required />
                    <label for="file-1">
                        <span id="unggah_name">Unggah</span>
                    </label>
                </div>
            </div> --}}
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
            $('#dropdown-pinjaman').removeClass('hidden');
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
