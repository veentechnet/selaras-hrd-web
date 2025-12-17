@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Karyawan <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Penilaian Karyawan</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Penilaian Kompetensi Karyawan</p>
        <div class="grid xl:grid-cols-3 xl:gap-x-7">
            <div class="mb-6">
                <label for="masa_coba" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Selesai
                    Training</label>
                <input type="text" id="masa_coba" name="masa_coba" value="{{ date_format(new DateTime($eval->tgl_selesai_training), 'd F Y') }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                    placeholder="Masukkan Tgl Berakhirnya Masa Percobaan" disabled required />
            </div>
            <div class="mb-6">
                <label for="karyawan" class="font-13 font-medium font-dark-2 block mb-3">Karyawan</label>
                <input type="text" id="masa_coba" name="masa_coba"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                    placeholder="Masukkan Tgl Berakhirnya Masa Percobaan" value="{{ $eval->user->nama }}" disabled required />
            </div>
            <div class="mb-6">
                <label for="penanggung_jawab" class="font-13 font-medium font-dark-2 block mb-3">Penanggung Jawab</label>
                <input type="text" id="masa_coba" name="masa_coba" @if(isset($eval->responsible->nama)) value="{{ $eval->responsible->nama }}" @endif
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                    placeholder="Masukkan Tgl Berakhirnya Masa Percobaan" disabled required />
            </div>
        </div>
        <p class="font-gray font-medium font-14 mb-6 uppercase mt-3">Penilaian Kompetensi</p>
        <div class="grid xl:grid-cols-4 xl:gap-x-7">
            <div class="mb-6">
                <label for="standar_1" class="font-13 font-medium font-dark-2 block mb-3">Standar Pendidikan</label>
                <input type="number" id="standar_1" name="standar_pend" value="{{ $eval->standart_pendidikan }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Standar Pendidikan" disabled required />
            </div>
            <div class="mb-6">
                <label for="penilaian_1" class="font-13 font-medium font-dark-2 block mb-3">Hasil Penilaian
                    Pendidikan</label>
                <input type="number" id="penilaian_1" name="hasil_pend" value="{{ $eval->hasil_penilaian_pendidikan }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Hasil Penilaian Pendidikan" disabled required />
            </div>
            <div class="mb-6">
                <label for="standar_2" class="font-13 font-medium font-dark-2 block mb-3">Standar Pengalaman</label>
                <input type="number" id="standar_2" name="standar_peng" value="{{ $eval->standart_pengalaman }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Standar Pengalaman" disabled required />
            </div>
            <div class="mb-6">
                <label for="penilaian_2" class="font-13 font-medium font-dark-2 block mb-3">Hasil Penilaian
                    Pengalaman</label>
                <input type="number" id="penilaian_2" name="hasil_peng" value="{{ $eval->hasil_penilaian_pengalaman }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Hasil Penilaian Pengalaman" disabled required />
            </div>
            <div class="mb-6">
                <label for="standar_3" class="font-13 font-medium font-dark-2 block mb-3">Standar Pelatihan</label>
                <input type="number" id="standar_3" name="standar_latih" value="{{ $eval->standart_pelatihan }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Standar Pelatihan" disabled required />
            </div>
            <div class="mb-6">
                <label for="penilaian_3" class="font-13 font-medium font-dark-2 block mb-3">Hasil Penilaian
                    Pelatihan</label>
                <input type="number" id="penilaian_3" name="hasil_latih" value="{{ $eval->hasil_penilaian_pelatihan }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Hasil Penilaian Pelatihan" disabled required />
            </div>
            <div class="mb-6">
                <label for="standar_4" class="font-13 font-medium font-dark-2 block mb-3">Standar Keterampilan</label>
                <input type="number" id="standar_4" name="standar_terampil" value="{{ $eval->standart_ketrampilan }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Standar Keterampilan" disabled required />
            </div>
            <div class="mb-6">
                <label for="penilaian_4" class="font-13 font-medium font-dark-2 block mb-3">Hasil Penilaian
                    Keterampilan</label>
                <input type="number" id="penilaian_4" name="hasil_terampil"  value="{{ $eval->hasil_penilaian_ketrampilan }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Hasil Penilaian Keterampilan" disabled required />
            </div>
            <div class="mb-6">
                <label for="standar_5" class="font-13 font-medium font-dark-2 block mb-3">Standar Kompetensi</label>
                <input type="number" id="standar_5" name="standar_komp" value="{{ $eval->standart_kompetensi }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Standar Kompetensi" disabled required />
            </div>
            <div class="mb-6">
                <label for="penilaian_5" class="font-13 font-medium font-dark-2 block mb-3">Hasil Penilaian
                    Kompetensi</label>
                <input type="number" id="penilaian_5" name="hasil_komp"  value="{{ $eval->hasil_penilaian_kompetensi }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Hasil Penilaian Kompetensi" disabled required />
            </div>
        </div>
        <p class="font-gray font-medium font-14 mb-6 uppercase mt-3">Catatan Kehadiran</p>
        @php($kehadiran = json_decode($eval->hasil_kehadiran, true))
        <div class="grid xl:grid-cols-4 xl:gap-x-7">
            <div class="mb-6">
                <label for="bulan_1" class="font-13 font-medium font-dark-2 block mb-3">Bulan-1</label>
                <div class="grid grid-cols-2 gap-x-2">
                    <input type="text" id="jam_1" name="jam_1" value="{{ $kehadiran['bulan-1']['jam'] }} Jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam" disabled
                        required />
                    <input type="text" id="menit_1" name="menit_1" value="{{ $kehadiran['bulan-1']['menit'] }} Menit"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit" disabled
                        required />
                </div>
            </div>
            <div class="mb-6">
                <label for="bulan_2" class="font-13 font-medium font-dark-2 block mb-3">Bulan-2</label>
                <div class="grid grid-cols-2 gap-x-2">
                    <input type="text" id="jam_2" name="jam_2" value="{{ $kehadiran['bulan-2']['jam'] }} Jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam" disabled
                        required />
                    <input type="text" id="menit_2" name="menit_2" value="{{ $kehadiran['bulan-2']['menit'] }} Menit"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit" disabled
                        required />
                </div>
            </div>
            <div class="mb-6">
                <label for="bulan_3" class="font-13 font-medium font-dark-2 block mb-3">Bulan-3</label>
                <div class="grid grid-cols-2 gap-x-2">
                    <input type="text" id="jam_3" name="jam_3" value="{{ $kehadiran['bulan-3']['jam'] }} Jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam" disabled
                        required />
                    <input type="text" id="menit_3" name="menit_3" value="{{ $kehadiran['bulan-3']['menit'] }} Menit"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit" disabled
                        required />
                </div>
            </div>
            <div class="mb-6">
                <label for="bulan_4" class="font-13 font-medium font-dark-2 block mb-3">Bulan-4</label>
                <div class="grid grid-cols-2 gap-x-2">
                    <input type="text" id="jam_4" name="jam_4" value="{{ $kehadiran['bulan-4']['jam'] }} Jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam" disabled
                        required />
                    <input type="text" id="menit_4" name="menit_4" value="{{ $kehadiran['bulan-4']['menit'] }} Menit"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit" disabled
                        required />
                </div>
            </div>
            <div class="mb-6">
                <label for="bulan_5" class="font-13 font-medium font-dark-2 block mb-3">Bulan-5</label>
                <div class="grid grid-cols-2 gap-x-2">
                    <input type="text" id="jam_5" name="jam_5" value="{{ $kehadiran['bulan-5']['jam'] }} Jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam" disabled
                        required />
                    <input type="text" id="menit_5" name="menit_5" value="{{ $kehadiran['bulan-5']['menit'] }} Menit"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit" disabled
                        required />
                </div>
            </div>
            <div class="mb-6">
                <label for="bulan_6" class="font-13 font-medium font-dark-2 block mb-3">Bulan-6</label>
                <div class="grid grid-cols-2 gap-x-2">
                    <input type="text" id="jam_6" name="jam_6" value="{{ $kehadiran['bulan-6']['jam'] }} Jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam" disabled
                        required />
                    <input type="text" id="menit_6" name="menit_6" value="{{ $kehadiran['bulan-6']['menit'] }} Menit"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit" disabled
                        required />
                </div>
            </div>
            <div class="mb-6">
                <label for="bulan_7" class="font-13 font-medium font-dark-2 block mb-3">Bulan-7</label>
                <div class="grid grid-cols-2 gap-x-2">
                    <input type="text" id="jam_7" name="jam_7" value="{{ $kehadiran['bulan-7']['jam'] }} Jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam" disabled
                        required />
                    <input type="text" id="menit_7" name="menit_7" value="{{ $kehadiran['bulan-7']['menit'] }} Menit"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit" disabled
                        required />
                </div>
            </div>
            <div class="mb-6">
                <label for="bulan_8" class="font-13 font-medium font-dark-2 block mb-3">Bulan-8</label>
                <div class="grid grid-cols-2 gap-x-2">
                    <input type="text" id="jam_8" name="jam_8" value="{{ $kehadiran['bulan-8']['jam'] }} Jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam" disabled
                        required />
                    <input type="text" id="menit_8" name="menit_8" value="{{ $kehadiran['bulan-8']['menit'] }} Menit"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit" disabled
                        required />
                </div>
            </div>
            <div class="mb-6">
                <label for="bulan_9" class="font-13 font-medium font-dark-2 block mb-3">Bulan-9</label>
                <div class="grid grid-cols-2 gap-x-2">
                    <input type="text" id="jam_9" name="jam_9" value="{{ $kehadiran['bulan-9']['jam'] }} Jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam" disabled
                        required />
                    <input type="text" id="menit_9" name="menit_9" value="{{ $kehadiran['bulan-9']['menit'] }} Menit"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit" disabled
                        required />
                </div>
            </div>
            <div class="mb-6">
                <label for="bulan_10" class="font-13 font-medium font-dark-2 block mb-3">Bulan-10</label>
                <div class="grid grid-cols-2 gap-x-2">
                    <input type="text" id="jam_10" name="jam_10" value="{{ $kehadiran['bulan-10']['jam'] }} Jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam" disabled
                        required />
                    <input type="text" id="menit_10" name="menit_10" value="{{ $kehadiran['bulan-10']['menit'] }} Menit"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit" disabled
                        required />
                </div>
            </div>
            <div class="mb-6">
                <label for="bulan_11" class="font-13 font-medium font-dark-2 block mb-3">Bulan-11</label>
                <div class="grid grid-cols-2 gap-x-2">
                    <input type="text" id="jam_11" name="jam_11" value="{{ $kehadiran['bulan-11']['jam'] }} Jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam" disabled
                        required />
                    <input type="text" id="menit_11" name="menit_11" value="{{ $kehadiran['bulan-11']['menit'] }} Menit"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit" disabled
                        required />
                </div>
            </div>
            <div class="mb-6">
                <label for="bulan_12" class="font-13 font-medium font-dark-2 block mb-3">Bulan-12</label>
                <div class="grid grid-cols-2 gap-x-2">
                    <input type="text" id="jam_12" name="jam_12" value="{{ $kehadiran['bulan-12']['jam'] }} Jam"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="12 Jam" disabled
                        required />
                    <input type="text" id="menit_12" name="menit_12" value="{{ $kehadiran['bulan-12']['menit'] }} Menit"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="1200 Menit" disabled
                        required />
                </div>
            </div>
        </div>
        <p class="font-gray font-medium font-14 mb-6 uppercase mt-3">Surat Peringatan yang Diterima</p>
        <div class="grid xl:grid-cols-3 xl:gap-x-7">
            <div class="mb-6">
                <label for="ket_1" class="font-13 font-medium font-dark-2 block mb-3">Level 1</label>
                <input type="text" id="ket_1" name="sp_1" value="{{ $eval->alasan_sp1 }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Keterangan" disabled
                    required />
            </div>
            <div class="mb-6">
                <label for="ket_2" class="font-13 font-medium font-dark-2 block mb-3">Level 2</label>
                <input type="text" id="ket_2" name="sp_2" value="{{ $eval->alasan_sp2 }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Keterangan" disabled
                    required />
            </div>
            <div class="mb-6">
                <label for="ket_3" class="font-13 font-medium font-dark-2 block mb-3">Level 3</label>
                <input type="text" id="ket_3" name="sp_3" value="{{ $eval->alasan_sp3 }}"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Keterangan" disabled
                    required />
            </div>
        </div>
        <div class="mb-6">
            <label for="rekomendasi" class="font-13 font-medium font-dark-2 block mb-3">Rekomendasi</label>
            <input type="text" id="rekomendasi" name="rekomendasi" value="{{ $eval->rekomendasi }}"
                class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Rekomendasi" disabled
                required />
        </div>
        <div class="flex justify-end flex-wrap mt-10">
            @if ($eval->status == 0)
                <a href="{{ url('update-penilaian/' . $eval->id . '/3' . '/' . $eval->id_user) }}"
                    class="background-blue py-3 px-5 rounded-lg text-white font-13 font-semibold mr-3">Disetujui</a>
                <a href="{{ url('update-penilaian/' . $eval->id . '/1' . '/' . $eval->id_user) }}"
                    onclick="return confirm('Anda Yakin Menolak Penilaian?')"
                    class="background-red py-3 px-5 rounded-lg text-white font-13 font-semibold">Ditolak</a>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            $(function() {
                $('#dropdown-employee').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
