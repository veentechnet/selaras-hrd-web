@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Karyawan <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Penilaian Karyawan</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Penilaian Kompetensi Karyawan</p>
        <form action="{{ url('ajukan-penilaian') }}" method="post">
            @csrf
            <div class="grid xl:grid-cols-3 xl:gap-x-7">
                <div class="mb-6">
                    <label for="masa_coba" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Selesai
                        Training</label>
                    <input type="text" id="masa_coba" name="masa_coba"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                        placeholder="Masukkan Tgl Berakhirnya Masa Percobaan" readonly required />
                </div>
                <div class="mb-6">
                    <label for="karyawan" class="font-13 font-medium font-dark-2 block mb-3">Karyawan</label>
                    <select id="karyawan" name="karyawan"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option value="" selected disabled>Masukkan Karyawan</option>
                        @foreach ($users as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="penanggung_jawab" class="font-13 font-medium font-dark-2 block mb-3">Penanggung
                        Jawab</label>
                    <select id="penanggung_jawab" name="penanggung_jawab"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option value="" selected disabled>Masukkan Penanggung Jawab</option>
                        @foreach ($users as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <p class="font-gray font-medium font-14 mb-6 uppercase mt-3">Penilaian Kompetensi</p>
            <div class="grid xl:grid-cols-2 xl:gap-x-7">
                <div class="mb-6">
                    <label for="standar_1" class="font-13 font-medium font-dark-2 block mb-3">Standar Pendidikan</label>
                    <input type="text" id="standar_1" name="standar_pend"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Standar Pendidikan" required />
                </div>
                <div class="mb-6">
                    <label for="penilaian_1" class="font-13 font-medium font-dark-2 block mb-3">Hasil Penilaian
                        Pendidikan</label>
                    <input type="number" id="penilaian_1" name="hasil_pend"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Hasil Penilaian Pendidikan" required />
                </div>
                <div class="mb-6">
                    <label for="standar_2" class="font-13 font-medium font-dark-2 block mb-3">Standar Pengalaman</label>
                    <input type="number" id="standar_2" name="standar_peng"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Standar Pengalaman" required />
                </div>
                <div class="mb-6">
                    <label for="penilaian_2" class="font-13 font-medium font-dark-2 block mb-3">Hasil Penilaian
                        Pengalaman</label>
                    <input type="number" id="penilaian_2" name="hasil_peng"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Hasil Penilaian Pengalaman" required />
                </div>
                <div class="mb-6">
                    <label for="standar_3" class="font-13 font-medium font-dark-2 block mb-3">Standar Pelatihan</label>
                    <input type="number" id="standar_3" name="standar_latih"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Standar Pelatihan" required />
                </div>
                <div class="mb-6">
                    <label for="penilaian_3" class="font-13 font-medium font-dark-2 block mb-3">Hasil Penilaian
                        Pelatihan</label>
                    <input type="number" id="penilaian_3" name="hasil_latih"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Hasil Penilaian Pelatihan" required />
                </div>
                <div class="mb-6">
                    <label for="standar_4" class="font-13 font-medium font-dark-2 block mb-3">Standar Keterampilan</label>
                    <input type="number" id="standar_4" name="standar_terampil"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Standar Keterampilan" required />
                </div>
                <div class="mb-6">
                    <label for="penilaian_4" class="font-13 font-medium font-dark-2 block mb-3">Hasil Penilaian
                        Keterampilan</label>
                    <input type="number" id="penilaian_4" name="hasil_terampil"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Hasil Penilaian Keterampilan" required />
                </div>
                <div class="mb-6">
                    <label for="standar_5" class="font-13 font-medium font-dark-2 block mb-3">Standar Kompetensi</label>
                    <input type="number" id="standar_5" name="standar_komp"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Standar Kompetensi" required />
                </div>
                <div class="mb-6">
                    <label for="penilaian_5" class="font-13 font-medium font-dark-2 block mb-3">Hasil Penilaian
                        Kompetensi</label>
                    <input type="number" id="penilaian_5" name="hasil_komp"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Hasil Penilaian Kompetensi" required />
                </div>
            </div>
            <p class="font-gray font-medium font-14 mb-6 uppercase mt-3">Catatan Kehadiran</p>
            <div class="grid xl:grid-cols-2 xl:gap-x-7">
                <div class="mb-6">
                    <label for="bulan_1" class="font-13 font-medium font-dark-2 block mb-3">Bulan-1</label>
                    <div class="grid grid-cols-2 gap-x-2">
                        <input type="number" id="jam_1" name="jam_1"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam"
                            required />
                        <input type="number" id="menit_1" name="menit_1"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit"
                            required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="bulan_2" class="font-13 font-medium font-dark-2 block mb-3">Bulan-2</label>
                    <div class="grid grid-cols-2 gap-x-2">
                        <input type="number" id="jam_2" name="jam_2"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam"
                            required />
                        <input type="number" id="menit_2" name="menit_2"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit"
                            required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="bulan_3" class="font-13 font-medium font-dark-2 block mb-3">Bulan-3</label>
                    <div class="grid grid-cols-2 gap-x-2">
                        <input type="number" id="jam_3" name="jam_3"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam"
                            required />
                        <input type="number" id="menit_3" name="menit_3"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit"
                            required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="bulan_4" class="font-13 font-medium font-dark-2 block mb-3">Bulan-4</label>
                    <div class="grid grid-cols-2 gap-x-2">
                        <input type="number" id="jam_4" name="jam_4"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam"
                            required />
                        <input type="number" id="menit_4" name="menit_4"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit"
                            required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="bulan_5" class="font-13 font-medium font-dark-2 block mb-3">Bulan-5</label>
                    <div class="grid grid-cols-2 gap-x-2">
                        <input type="number" id="jam_5" name="jam_5"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam"
                            required />
                        <input type="number" id="menit_5" name="menit_5"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit"
                            required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="bulan_6" class="font-13 font-medium font-dark-2 block mb-3">Bulan-6</label>
                    <div class="grid grid-cols-2 gap-x-2">
                        <input type="number" id="jam_6" name="jam_6"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam"
                            required />
                        <input type="number" id="menit_6" name="menit_6"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit"
                            required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="bulan_7" class="font-13 font-medium font-dark-2 block mb-3">Bulan-7</label>
                    <div class="grid grid-cols-2 gap-x-2">
                        <input type="number" id="jam_7" name="jam_7"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam"
                            required />
                        <input type="number" id="menit_7" name="menit_7"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit"
                            required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="bulan_8" class="font-13 font-medium font-dark-2 block mb-3">Bulan-8</label>
                    <div class="grid grid-cols-2 gap-x-2">
                        <input type="number" id="jam_8" name="jam_8"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam"
                            required />
                        <input type="number" id="menit_8" name="menit_8"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit"
                            required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="bulan_9" class="font-13 font-medium font-dark-2 block mb-3">Bulan-9</label>
                    <div class="grid grid-cols-2 gap-x-2">
                        <input type="number" id="jam_9" name="jam_9"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam"
                            required />
                        <input type="number" id="menit_9" name="menit_9"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit"
                            required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="bulan_10" class="font-13 font-medium font-dark-2 block mb-3">Bulan-10</label>
                    <div class="grid grid-cols-2 gap-x-2">
                        <input type="number" id="jam_10" name="jam_10"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam"
                            required />
                        <input type="number" id="menit_10" name="menit_10"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit"
                            required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="bulan_11" class="font-13 font-medium font-dark-2 block mb-3">Bulan-11</label>
                    <div class="grid grid-cols-2 gap-x-2">
                        <input type="number" id="jam_11" name="jam_11"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam"
                            required />
                        <input type="number" id="menit_11" name="menit_11"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit"
                            required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="bulan_12" class="font-13 font-medium font-dark-2 block mb-3">Bulan-12</label>
                    <div class="grid grid-cols-2 gap-x-2">
                        <input type="number" id="jam_12" name="jam_12"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam"
                            required />
                        <input type="number" id="menit_12" name="menit_12"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit"
                            required />
                    </div>
                </div>
            </div>
            <p class="font-gray font-medium font-14 mb-6 uppercase mt-3">Surat Peringatan yang Diterima</p>
            <div class="grid xl:grid-cols-3 xl:gap-x-7">
                <div class="mb-6">
                    <label for="ket_1" class="font-13 font-medium font-dark-2 block mb-3">Level 1</label>
                    <input type="text" id="ket_1" name="sp_1"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Keterangan" />
                </div>
                <div class="mb-6">
                    <label for="ket_2" class="font-13 font-medium font-dark-2 block mb-3">Level 2</label>
                    <input type="text" id="ket_2" name="sp_2"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Keterangan" />
                </div>
                <div class="mb-6">
                    <label for="ket_3" class="font-13 font-medium font-dark-2 block mb-3">Level 3</label>
                    <input type="text" id="ket_3" name="sp_3"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Keterangan" />
                </div>
            </div>
            <div class="mb-6">
                <label for="rekomendasi" class="font-13 font-medium font-dark-2 block mb-3">Rekomendasi</label>
                <input type="text" id="rekomendasi" name="rekomendasi"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Rekomendasi"
                    required />
            </div>
            <div class="flex justify-end flex-wrap mt-10">
                <button type="submit"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Ajukan</button>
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
            $('#dropdown-employee').removeClass('hidden');

            $('#karyawan').change(function(e) {
                $.ajax({
                    type: 'GET',
                    url: "{{ url('karyawan-present-resume') }}/"+$(this).val(),
                    success: function(data) {
                        let userPresentAtMonth = JSON.parse(data);
                        $('#jam_1').val(userPresentAtMonth['01'].split(':')[0]);
                        $('#menit_1').val(userPresentAtMonth['01'].split(':')[1]);
                        $('#jam_2').val(userPresentAtMonth['02'].split(':')[0]);
                        $('#menit_2').val(userPresentAtMonth['02'].split(':')[1]);
                        $('#jam_3').val(userPresentAtMonth['03'].split(':')[0]);
                        $('#menit_3').val(userPresentAtMonth['03'].split(':')[1]);
                        $('#jam_4').val(userPresentAtMonth['04'].split(':')[0]);
                        $('#menit_4').val(userPresentAtMonth['04'].split(':')[1]);
                        $('#jam_5').val(userPresentAtMonth['05'].split(':')[0]);
                        $('#menit_5').val(userPresentAtMonth['05'].split(':')[1]);
                        $('#jam_6').val(userPresentAtMonth['06'].split(':')[0]);
                        $('#menit_6').val(userPresentAtMonth['06'].split(':')[1]);
                        $('#jam_7').val(userPresentAtMonth['07'].split(':')[0]);
                        $('#menit_7').val(userPresentAtMonth['07'].split(':')[1]);
                        $('#jam_8').val(userPresentAtMonth['08'].split(':')[0]);
                        $('#menit_8').val(userPresentAtMonth['08'].split(':')[1]);
                        $('#jam_9').val(userPresentAtMonth['09'].split(':')[0]);
                        $('#menit_9').val(userPresentAtMonth['09'].split(':')[1]);
                        $('#jam_10').val(userPresentAtMonth['10'].split(':')[0]);
                        $('#menit_10').val(userPresentAtMonth['10'].split(':')[1]);
                        $('#jam_11').val(userPresentAtMonth['11'].split(':')[0]);
                        $('#menit_11').val(userPresentAtMonth['11'].split(':')[1]);
                        $('#jam_12').val(userPresentAtMonth['12'].split(':')[0]);
                        $('#menit_12').val(userPresentAtMonth['12'].split(':')[1]);
                    }
                });
            });
        </script>
    @endpush
@endsection
