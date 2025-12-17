@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Kontrak & SPK
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Pembuatan Kontrak</p>
        <form action="{{ url('ajukan-kontrak') }}" method="post">
            @csrf
            <div class="grid xl:grid-cols-2 gap-7">
                <div class="mb-6">
                    <label for="jenis" class="font-13 font-medium font-dark-2 block mb-3">Jenis Kontrak <span
                            class="text-red-500">*</span></label>
                    <select id="jenis" name="jenis"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo" required>
                        <option value="" selected disabled>Masukkan Jenis Kontrak</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->id }}">{{ $type->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="lama" class="font-13 font-medium font-dark-2 block mb-3">Lama Kontrak <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="lama" name="lama"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Lama Kontrak"
                        required />
                </div>
            </div>
            <div class="grid xl:grid-cols-2 xl:gap-x-7">
                <div class="mb-6">
                    <label for="gaji" class="font-13 font-medium font-dark-2 block mb-3">Gaji Pokok <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="gaji" name="gaji" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Gaji Pokok" required />
                </div>
                <div class="mb-6">
                    <label for="lain-lain" class="font-13 font-medium font-dark-2 block mb-3">Lain-Lain <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="lain-lain" name="lain_lain" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Lain-Lain" required />
                </div>
                <div class="mb-6">
                    <label for="pengirim" class="font-13 font-medium font-dark-2 block mb-3">Pengirim <span
                            class="text-red-500">*</span></label>
                    <select id="pengirim" name="pengirim"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo" required>
                        <option value="" selected disabled>Masukkan Pengirim</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="penerima" class="font-13 font-medium font-dark-2 block mb-3">Penerima <span
                            class="text-red-500">*</span></label>
                    <select id="penerima" name="penerima"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo" required>
                        <option value="" selected disabled>Masukkan Penerima</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid xl:grid-cols-3 xl:gap-x-7">
                <div class="mb-6">
                    <label for="voucher" class="font-13 font-medium font-dark-2 block mb-3">Voucher Pulsa</label>
                    <input type="number" id="voucher" name="voucher" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Voucher Pulsa" />
                </div>
                <div class="mb-6">
                    <label for="sewa_motor" class="font-13 font-medium font-dark-2 block mb-3">Sewa Motor</label>
                    <input type="number" id="sewa_motor" name="sewa_motor" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Sewa Motor" />
                </div>
                <div class="mb-6">
                    <label for="duty_cost" class="font-13 font-medium font-dark-2 block mb-3">Duty Cost</label>
                    <input type="number" id="duty_cost" name="duty_cost" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Sewa Motor" />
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
