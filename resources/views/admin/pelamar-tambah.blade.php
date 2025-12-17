@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Hiring <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Data Pelamar</span><span
            class="font-gray-4 font-normal"><span class="mx-3">|</span> Tambah Kandidat</span>
    </p>
@endsection
@section('content')
    <div class="grid grid-cols-5 gap-x-2">
        <div class="w-full border-0 p-3 background-gray-4 rounded-t-lg step">
            <div class="flex flex-wrap items-center">
                <div class="text-center rounded-lg font-13 font-semibold font-gray background-purple-low-2 px-3 py-2 step-number">
                    1
                </div>
                <div class="ml-3">
                    <p class="font-14 font-semibold font-dark-2 step-head">Data Pribadi</p>
                    <p class="font-13 font-normal font-dark-2">Identitas Pelamar</p>
                </div>
            </div>
        </div>

        <div class="w-full border-0 p-3 background-gray-4 rounded-t-lg step">
            <div class="flex flex-wrap items-center">
                <div class="text-center rounded-lg font-13 font-semibold font-gray background-purple-low-2 px-3 py-2 step-number">
                    2
                </div>
                <div class="ml-3">
                    <p class="font-14 font-semibold font-dark-2 step-head">Data Keluarga</p>
                    <p class="font-13 font-normal font-dark-2">Informasi Keluarga</p>
                </div>
            </div>
        </div>

        <div class="w-full border-0 p-3 background-gray-4 rounded-t-lg step">
            <div class="flex flex-wrap items-center">
                <div class="text-center rounded-lg font-13 font-semibold font-gray background-purple-low-2 px-3 py-2 step-number">
                    3
                </div>
                <div class="ml-3">
                    <p class="font-14 font-semibold font-dark-2 step-head">Kemampuan</p>
                    <p class="font-13 font-normal font-dark-2">Bahasa & Pelatihan</p>
                </div>
            </div>
        </div>

        <div class="w-full border-0 p-3 background-gray-4 rounded-t-lg step">
            <div class="flex flex-wrap items-center">
                <div class="text-center rounded-lg font-13 font-semibold font-gray background-purple-low-2 px-3 py-2 step-number">
                    4
                </div>
                <div class="ml-3">
                    <p class="font-14 font-semibold font-dark-2 step-head">Pengalaman</p>
                    <p class="font-13 font-normal font-dark-2">Pendidikan & Kerja</p>
                </div>
            </div>
        </div>

        <div class="w-full border-0 p-3 background-gray-4 rounded-t-lg step">
            <div class="flex flex-wrap items-center">
                <div class="text-center rounded-lg font-13 font-semibold font-gray background-purple-low-2 px-3 py-2 step-number">
                    5
                </div>
                <div class="ml-3">
                    <p class="font-14 font-semibold font-dark-2 step-head">Pertanyaan</p>
                    <p class="font-13 font-normal font-dark-2">Informasi Tambahan</p>
                </div>
            </div>
        </div>
    </div>
    <div class="w-full rounded-b-xl border-0 p-10 bg-white">
        <form action="#" method="post" id="regForm">
            <div class="tab">
                <div class="mb-6">
                    <label for="jabatan" class="font-13 font-medium font-dark-2 block mb-3">Jabatan yang Dilamar <span
                            class="text-red-500">*</span></label>
                    <select id="jabatan"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Pilih Jabatan yang Dilamar</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="grid grid-cols-3 gap-7">
                    <div class="mb-6">
                        <label for="nama" class="font-13 font-medium font-dark-2 block mb-3">Nama <span
                                class="text-red-500">*</span></label>
                        <input type="text" id="nama"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Nama"
                            required />
                    </div>
                    <div class="mb-6">
                        <label for="status_nikah" class="font-13 font-medium font-dark-2 block mb-3">Status Pernikahan <span
                                class="text-red-500">*</span></label>
                        <select id="status_nikah"
                            class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                            <option selected>Pilih Status Pernikahan</option>
                            <option value="Juli">Pin</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label for="warga_negara" class="font-13 font-medium font-dark-2 block mb-3">Kewarganegaraan <span
                                class="text-red-500">*</span></label>
                        <select id="warga_negara"
                            class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                            <option selected>Pilih Kewarganegaraan</option>
                            <option value="Juli">Pin</option>
                        </select>
                    </div>
                </div>
                <div class="mb-6">
                    <label for="alamat" class="font-13 font-medium font-dark-2 block mb-2">Alamat</label>
                    <textarea id="alamat" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Alamat" required></textarea>
                </div>
                <div class="grid grid-cols-3 gap-7">
                    <div class="mb-6">
                        <label for="no_tel" class="font-13 font-medium font-dark-2 block mb-2">No Telepon</label>
                        <input type="tel" id="no_tel" class="border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan No. Telepon" pattern="[0-9]" required />
                    </div>
                    <div class="mb-6">
                        <label for="no_hp" class="font-13 font-medium font-dark-2 block mb-2">No HP</label>
                        <input type="tel" id="no_hp" class="border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan No HP" pattern="[0-9]" required />
                    </div>
                    <div class="mb-6">
                        <label for="email" class="font-13 font-medium font-dark-2 block mb-2">Email</label>
                        <input type="email" id="email" class="border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Email"required />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-x-7">
                    <div class="mb-6">
                        <label for="sim" class="font-13 font-medium font-dark-2 block mb-3">SIM <span
                                class="text-red-500">*</span></label>
                        <select id="sim"
                            class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                            <option selected>Pilih SIM</option>
                            <option value="Juli">Pin</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label for="jenis_sim" class="font-13 font-medium font-dark-2 block mb-3">Jenis SIM <span
                                class="text-red-500">*</span></label>
                        <input type="text" id="jenis_sim"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Jenis SIM" required />
                    </div>
                    <div class="mb-6">
                        <label for="jenis_kelamin" class="font-13 font-medium font-dark-2 block mb-3">Jenis Kelamin <span
                                class="text-red-500">*</span></label>
                        <select id="jenis_kelamin"
                            class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                            <option selected>Pilih Jenis Kelamin</option>
                            <option value="Juli">Pin</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label for="agama" class="font-13 font-medium font-dark-2 block mb-3">Agama <span
                                class="text-red-500">*</span></label>
                        <select id="agama"
                            class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                            <option selected>Pilih Agama</option>
                            <option value="Juli">Pin</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label for="tempat_lahir" class="font-13 font-medium font-dark-2 block mb-3">Tempat Lahir</label>
                        <input type="text" id="tempat_lahir"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Tempat Lahir" required />
                    </div>
                    <div class="mb-6">
                        <label for="tanggal_form" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Lahir</label>
                        <div class="relative">
                            <input type="text" id="tanggal_form"
                                class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                                placeholder="24/05/2022" readonly required />
                            <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                        </div>
                    </div>
                </div>
                <div class="mb-6">
                    <label for="no_ktp" class="font-13 font-medium font-dark-2 block mb-3">No. KTP</label>
                    <input type="text" id="no_ktp"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan No. KTP"
                        required />
                </div>
                <div class="grid grid-cols-2 gap-7">
                    <div class="mb-6">
                        <label for="lampiran_foto" class="font-13 font-medium font-dark-2 block mb-2">Lampiran
                            Foto</label>
                        <div class="box margin-top-10">
                            <input type="file" name="lampiran_foto" id="file-1" class="inputfile inputfile-1"
                                data-multiple-caption="{count} files selected" required />
                            <label for="file-1">
                                <span id="unggah_name">Unggah</span>
                            </label>
                        </div>
                    </div>
                    <div class="mb-6">
                        <label for="lampiran_cv" class="font-13 font-medium font-dark-2 block mb-2">Lampiran CV</label>
                        <div class="box margin-top-10">
                            <input type="file" name="lampiran_cv" id="file-2" class="inputfile2 inputfile-2"
                                data-multiple-caption="{count} files selected" required />
                            <label for="file-2">
                                <span id="unggah_name_cv">Unggah</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab">
                <div class="grid grid-cols-2 gap-x-7">
                    <div class="mb-6">
                        <label for="nama_keluarga" class="font-13 font-medium font-dark-2 block mb-3">Nama <span
                                class="text-red-500">*</span></label>
                        <input type="text" id="nama_keluarga"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Nama"
                            required />
                    </div>
                    <div class="mb-6">
                        <label for="umur_keluarga" class="font-13 font-medium font-dark-2 block mb-3">Umur <span
                                class="text-red-500">*</span></label>
                        <input type="number" id="umur_keluarga"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Umur"
                            required />
                    </div>
                    <div class="mb-6">
                        <label for="hb_keluarga" class="font-13 font-medium font-dark-2 block mb-3">Hubungan Keluarga
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="hb_keluarga"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Hubungan Keluarga" required />
                    </div>
                    <div class="mb-6">
                        <label for="job_keluarga" class="font-13 font-medium font-dark-2 block mb-3">Pekerjaan <span
                                class="text-red-500">*</span></label>
                        <input type="text" id="job_keluarga"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Pekerjaan" required />
                    </div>
                </div>
                <button type="button" id="addKeluarga"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</button>
                <div class="overflow-x-auto relative rounded-lg mt-10">
                    <table class="w-full" id="table">
                        <thead class="uppercase font-gray font-14">
                            <tr>
                                <th scope="col">Nama Lengkap</th>
                                <th scope="col">Umur</th>
                                <th scope="col">Hubungan Keluarga</th>
                                <th scope="col">Pekerjaan</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <p class="font-16 font-gray font-semibold mt-10 mb-6">KONTAK DARURAT</p>
                <div class="grid grid-cols-2 gap-x-7">
                    <div class="mb-6">
                        <label for="nama_darurat" class="font-13 font-medium font-dark-2 block mb-3">Nama <span
                                class="text-red-500">*</span></label>
                        <input type="text" id="nama_darurat"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Nama"
                            required />
                    </div>
                    <div class="mb-6">
                        <label for="hb_darurat" class="font-13 font-medium font-dark-2 block mb-3">Hubungan Keluarga
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="hb_darurat"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Hubungan Keluarga" required />
                    </div>
                    <div class="mb-6">
                        <label for="no_tel_darurat" class="font-13 font-medium font-dark-2 block mb-2">No Telepon</label>
                        <input type="tel" id="no_tno_tel_daruratel"
                            class="border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan No. Telepon"
                            pattern="[0-9]" required />
                    </div>
                    <div class="mb-6">
                        <label for="no_hp_darurat" class="font-13 font-medium font-dark-2 block mb-2">No HP</label>
                        <input type="tel" id="no_hp_darurat" class="border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan No HP" pattern="[0-9]" required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="alamat_darurat" class="font-13 font-medium font-dark-2 block mb-2">Alamat</label>
                    <textarea id="alamat_darurat" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Alamat" required></textarea>
                </div>
            </div>

            <div class="tab">
                <p class="font-16 font-gray font-semibold mb-6">PELATIHAN</p>
                <div class="grid grid-cols-2 gap-x-7">
                    <div class="mb-6">
                        <label for="jenis_pelatihan" class="font-13 font-medium font-dark-2 block mb-3">Jenis Pelatihan
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="jenis_pelatihan"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Jenis Pelatihan" required />
                    </div>
                    <div class="mb-6">
                        <label for="lembaga" class="font-13 font-medium font-dark-2 block mb-3">Lembaga
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="lembaga"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Lembaga" required />
                    </div>
                    <div class="mb-6">
                        <label for="sertifikat" class="font-13 font-medium font-dark-2 block mb-3">Sertifikat <span
                                class="text-red-500">*</span></label>
                        <input type="text" id="sertifikat"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Sertifikat" required />
                    </div>
                    <div class="mb-6">
                        <label for="tahun_pelatihan" class="font-13 font-medium font-dark-2 block mb-3">Tahun Pelatihan
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="tahun_pelatihan"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Tahun Pelatihan" required />
                    </div>
                </div>
                <button type="button" id="addPelatihan"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</button>
                <div class="overflow-x-auto relative rounded-lg mt-10">
                    <table class="w-full" id="table">
                        <thead class="uppercase font-gray font-14">
                            <tr>
                                <th scope="col">Jenis Pelatihan</th>
                                <th scope="col">Lembaga</th>
                                <th scope="col">Sertifikat</th>
                                <th scope="col">Tahun Pelatihan</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <p class="font-16 font-gray font-semibold mt-10 mb-6">BAHASA (Rata-Rata / Baik / Lancar)</p>
                <div class="grid grid-cols-2 gap-x-7">
                    <div class="mb-6">
                        <label for="bahasa" class="font-13 font-medium font-dark-2 block mb-3">Bahasa <span
                                class="text-red-500">*</span></label>
                        <select id="bahasa"
                            class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                            <option selected>Pilih Bahasa</option>
                            <option value="Juli">Pin</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label for="bicara" class="font-13 font-medium font-dark-2 block mb-3">Bicara <span
                                class="text-red-500">*</span></label>
                        <select id="bicara"
                            class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                            <option selected>Pilih Bicara</option>
                            <option value="Juli">Pin</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label for="menulis" class="font-13 font-medium font-dark-2 block mb-3">Menulis <span
                                class="text-red-500">*</span></label>
                        <select id="menulis"
                            class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                            <option selected>Pilih Menulis</option>
                            <option value="Juli">Pin</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label for="membaca" class="font-13 font-medium font-dark-2 block mb-3">Membaca <span
                                class="text-red-500">*</span></label>
                        <select id="membaca"
                            class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                            <option selected>Pilih Membaca</option>
                            <option value="Juli">Pin</option>
                        </select>
                    </div>
                </div>
                <button type="button" id="addBahasa"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</button>
                <div class="overflow-x-auto relative rounded-lg mt-10">
                    <table class="w-full" id="table">
                        <thead class="uppercase font-gray font-14">
                            <tr>
                                <th scope="col">Bahasa</th>
                                <th scope="col">Bicara</th>
                                <th scope="col">Menulis</th>
                                <th scope="col">Membaca</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

            <div class="tab">
                <p class="font-16 font-gray font-semibold mb-6">PENDIDIKAN</p>
                <div class="grid grid-cols-2 gap-x-7">
                    <div class="mb-6">
                        <label for="pend_formal" class="font-13 font-medium font-dark-2 block mb-3">Pendidikan Formal
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="pend_formal"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Pendidikan Formal" required />
                    </div>
                    <div class="mb-6">
                        <label for="jurusan" class="font-13 font-medium font-dark-2 block mb-3">Jurusan
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="jurusan"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Jurusan" required />
                    </div>
                    <div class="mb-6">
                        <label for="tahun_masuk" class="font-13 font-medium font-dark-2 block mb-3">Tahun Masuk <span
                                class="text-red-500">*</span></label>
                        <input type="text" id="tahun_masuk"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Tahun Masuk" required />
                    </div>
                    <div class="mb-6">
                        <label for="tahun_lulus" class="font-13 font-medium font-dark-2 block mb-3">Tahun Lulus
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="tahun_lulus"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Tahun Lulus" required />
                    </div>
                </div>
                <button type="button" id="addPendidikan"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</button>
                <div class="overflow-x-auto relative rounded-lg mt-10">
                    <table class="w-full" id="table">
                        <thead class="uppercase font-gray font-14">
                            <tr>
                                <th scope="col">Pendidikan Formal</th>
                                <th scope="col">Jurusan</th>
                                <th scope="col">Tahun Masuk</th>
                                <th scope="col">Tahun Lulus</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <p class="font-16 font-gray font-semibold mt-10 mb-6">RIWAYAT KERJA (Dimulai dari pekerjaan terakhir)</p>
                <div class="grid grid-cols-2 gap-x-7">
                    <div class="mb-6">
                        <label for="nama_perusahaan" class="font-13 font-medium font-dark-2 block mb-3">Nama Perusahaan
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="nama_perusahaan"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Nama Perusahaan" required />
                    </div>
                    <div class="mb-6">
                        <label for="alamat_perusahaan" class="font-13 font-medium font-dark-2 block mb-3">Alamat
                            Perusahaan
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="alamat_perusahaan"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Alamat Perusahaan" required />
                    </div>
                    <div class="mb-6">
                        <label for="posisi" class="font-13 font-medium font-dark-2 block mb-3">Posisi <span
                                class="text-red-500">*</span></label>
                        <input type="text" id="posisi"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Posisi" required />
                    </div>
                    <div class="mb-6">
                        <label for="tahun_masuk_perusahaan" class="font-13 font-medium font-dark-2 block mb-3">Tahun Masuk
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="tahun_masuk_perusahaan"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Tahun Masuk" required />
                    </div>
                    <div class="mb-6">
                        <label for="tahun_keluar" class="font-13 font-medium font-dark-2 block mb-3">Tahun Keluar
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="tahun_keluar"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Tahun Keluar" required />
                    </div>
                    <div class="mb-6">
                        <label for="nama_atasan" class="font-13 font-medium font-dark-2 block mb-3">Nama Atasan
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="nama_atasan"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Nama Atasan" required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="alasan_keluar" class="font-13 font-medium font-dark-2 block mb-3">Alasan keluar
                        <span class="text-red-500">*</span></label>
                    <input type="text" id="alasan_keluar"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Alasan keluar" required />
                </div>
                <button type="button" id="addKerja"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</button>
                <div class="overflow-x-auto relative rounded-lg mt-10">
                    <table class="w-full" id="table">
                        <thead class="uppercase font-gray font-14">
                            <tr>
                                <th scope="col">Nama Perusahaan </th>
                                <th scope="col">Alamat Perusahaan </th>
                                <th scope="col">Posisi</th>
                                <th scope="col">Tahun Masuk</th>
                                <th scope="col">Tahun Keluar</th>
                                <th scope="col">Nama Atasan</th>
                                <th scope="col">Alasan keluar</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

            <div class="tab">
                <p class="font-16 font-gray font-semibold mb-6">REFERENSI</p>
                <div class="grid grid-cols-2 gap-x-7">
                    <div class="mb-6">
                        <label for="nama_ref" class="font-13 font-medium font-dark-2 block mb-3">Nama <span
                                class="text-red-500">*</span></label>
                        <input type="text" id="nama_ref"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Nama"
                            required />
                    </div>
                    <div class="mb-6">
                        <label for="alamat_ref" class="font-13 font-medium font-dark-2 block mb-3">Alamat <span
                                class="text-red-500">*</span></label>
                        <input type="text" id="alamat_ref"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Alamat" required />
                    </div>
                    <div class="mb-6">
                        <label for="no_tel_ref" class="font-13 font-medium font-dark-2 block mb-2">No Telepon</label>
                        <input type="tel" id="no_tel_ref" class="border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan No. Telepon" pattern="[0-9]" required />
                    </div>
                    <div class="mb-6">
                        <label for="jo _ref" class="font-13 font-medium font-dark-2 block mb-3">Pekerjaan <span
                                class="text-red-500">*</span></label>
                        <input type="text" id="job_ref"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Pekerjaan" required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="lama_ref" class="font-13 font-medium font-dark-2 block mb-3">Lama Mengenal <span
                            class="text-red-500">*</span></label>
                    <input type="number" id="lama_ref"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Lama Mengenal" required />
                </div>
                <button type="button" id="addRef"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</button>
                <div class="overflow-x-auto relative rounded-lg mt-10">
                    <table class="w-full" id="table">
                        <thead class="uppercase font-gray font-14">
                            <tr>
                                <th scope="col">Nama Lengkap</th>
                                <th scope="col">Alamat</th>
                                <th scope="col">Pekerjaan</th>
                                <th scope="col">No. Telp</th>
                                <th scope="col">Lama Mengenal</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <p class="font-16 font-gray font-semibold mt-10 mb-4">REFERENSI</p>
                <p class="font-13 font-dark-2 font-medium mb-4">Apakah anda pernah atau sedang menderita gangguan fisik
                    atau penyakit?</p>
                <div class="grid grid-cols-2 gap-7">
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-1" type="radio" value="" name="bordered-radio-sakit"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-1"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">IYA</label>
                    </div>
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-2" type="radio" value="" name="bordered-radio-sakit"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-2"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">TIDAK</label>
                    </div>
                </div>
                <p class="font-13 font-dark-2 font-medium my-4">Apakah anda pernah diberhentikan dari pekerjaan anda
                    sebelumnya ?</p>
                <div class="grid grid-cols-2 gap-7">
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-3" type="radio" value="" name="bordered-radio-stop"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-3"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">IYA</label>
                    </div>
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-4" type="radio" value="" name="bordered-radio-stop"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-4"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">TIDAK</label>
                    </div>
                </div>
                <p class="font-13 font-dark-2 font-medium my-4">Apakah anda pernah dihukum di pengadilan hukum di negara
                    mana pun?</p>
                <div class="grid grid-cols-2 gap-7">
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-5" type="radio" value="" name="bordered-radio-hukum"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-5"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">IYA</label>
                    </div>
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-6" type="radio" value="" name="bordered-radio-hukum"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-6"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">TIDAK</label>
                    </div>
                </div>
                <p class="font-13 font-dark-2 font-medium my-4">Apakah anda pernah ditahan oleh polisi?</p>
                <div class="grid grid-cols-2 gap-7">
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-7" type="radio" value="" name="bordered-radio-tahan"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-7"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">IYA</label>
                    </div>
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-8" type="radio" value="" name="bordered-radio-tahan"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-8"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">TIDAK</label>
                    </div>
                </div>
                <p class="font-13 font-dark-2 font-medium my-4">Apakah anda dalam krisis keuangan? </p>
                <div class="grid grid-cols-2 gap-7">
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-9" type="radio" value="" name="bordered-radio-krisis"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-9"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">IYA</label>
                    </div>
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-10" type="radio" value="" name="bordered-radio-krisis"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-10"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">TIDAK</label>
                    </div>
                </div>
                <p class="font-13 font-dark-2 font-medium my-4">Apakah anda bersedia untuk kerja dinas luas kota? </p>
                <div class="grid grid-cols-2 gap-7">
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-11" type="radio" value="" name="bordered-radio-dinas"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-11"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">IYA</label>
                    </div>
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-12" type="radio" value="" name="bordered-radio-dinas"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-12"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">TIDAK</label>
                    </div>
                </div>
                <p class="font-13 font-dark-2 font-medium my-4">Apakah anda bersedia ditempatkan diluar kota?</p>
                <div class="grid grid-cols-2 gap-7">
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-13" type="radio" value="" name="bordered-radio-luar"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-13"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">IYA</label>
                    </div>
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-14" type="radio" value="" name="bordered-radio-luar"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-14"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">TIDAK</label>
                    </div>
                </div>
                <div class="my-4">
                    <label for="luar_iya" class="font-13 font-medium font-dark-2 block mb-3">Jika iya, sebutkan kota apa
                        saja</label>
                    <input type="text" id="luar_iya"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Kota" />
                </div>
                <p class="font-13 font-dark-2 font-medium my-4">Apakah masih ada ikatan/tanggungan dengan perusahaan anda
                    saat ini?</p>
                <div class="grid grid-cols-2 gap-7">
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-15" type="radio" value="" name="bordered-radio-ikatan"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-15"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">IYA</label>
                    </div>
                    <div class="flex items-center pl-4 rounded-xl border border-gray-300 w-full">
                        <input id="bordered-radio-16" type="radio" value="" name="bordered-radio-ikatan"
                            class="w-4 h-4 text-blue-600 bg-gray-300 border-gray-300" />
                        <label for="bordered-radio-16"
                            class="py-4 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">TIDAK</label>
                    </div>
                </div>
                <div class="my-4">
                    <label for="ikatan_iya" class="font-13 font-medium font-dark-2 block mb-3">Jika iya, berapa lama
                        durasi yang tersisa</label>
                    <input type="text" id="ikatan_iya"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Lama Durasi Tersisa" />
                </div>
                <div class="grid grid-cols-2 gap-7">
                    <div class="mb-6">
                        <label for="tanggal_usul" class="font-13 font-medium font-dark-2 block mb-3">Usulan bergabung
                            tanggal </label>
                        <div class="relative">
                            <input type="text" id="tanggal_usul"
                                class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                                placeholder="24/05/2022" readonly required />
                            <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="harap_gaji" class="font-13 font-medium font-dark-2 block mb-3">Gaji yang
                            diharapkan</label>
                        <input type="number" id="harap_gaji"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Nominal" />
                    </div>
                </div>
            </div>

            <hr class="my-5" />
            <div class="flex justify-end flex-wrap mt-10">
                <button type="button" id="prevBtn" onclick="nextPrev(-1)"
                    class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2">Kembali</button>
                <button type="button" id="nextBtn" onclick="nextPrev(1)"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Lanjutkan</button>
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
            var inputsCV = document.querySelectorAll('.inputfile2');
            Array.prototype.forEach.call(inputsCV, function(input) {
                var label = input.nextElementSibling,
                    labelVal = label.innerHTML;

                input.addEventListener('change', function(e) {
                    var fileName = '';
                    if (this.files && this.files.length > 1)
                        fileName = (this.getAttribute('data-multiple-caption') || '').replace('{count}', this
                            .files.length);
                    else
                        fileName = e.target.value.split('\\').pop();

                    $('#unggah_name_cv').html(fileName);
                });
                input.addEventListener('focus', function() {
                    input.classList.add('has-focus');
                });
                input.addEventListener('blur', function() {
                    input.classList.remove('has-focus');
                });
            });

            var currentTab = 0;
            showTab(currentTab);

            function showTab(n) {
                // This function will display the specified tab of the form...
                var x = document.getElementsByClassName("tab");
                x[n].style.display = "block";
                //... and fix the Previous/Next buttons:
                if (n == 0) {
                    document.getElementById("prevBtn").style.display = "none";
                } else {
                    document.getElementById("prevBtn").style.display = "inline";
                }
                if (n == (x.length - 1)) {
                    document.getElementById("nextBtn").innerHTML = "Kirim";
                } else {
                    document.getElementById("nextBtn").innerHTML = "Lanjutkan";
                }
                //... and run a function that will display the correct step indicator:
                fixStepIndicator(n);
            }

            function nextPrev(n) {
                // This function will figure out which tab to display
                var x = document.getElementsByClassName("tab");
                // Exit the function if any field in the current tab is invalid:
                // if (n == 1 && !validateForm()) return false;
                // Hide the current tab:
                x[currentTab].style.display = "none";
                // Increase or decrease the current tab by 1:
                currentTab = currentTab + n;
                // if you have reached the end of the form...
                if (currentTab >= x.length) {
                    // ... the form gets submitted:
                    document.getElementById("regForm").submit();
                    return false;
                }
                // Otherwise, display the correct tab:
                showTab(currentTab);
            }

            function validateForm() {
                // This function deals with validation of the form fields
                var x, y, i, valid = true;
                x = document.getElementsByClassName("tab");
                y = x[currentTab].getElementsByTagName("input");
                // A loop that checks every input field in the current tab:
                for (i = 0; i < y.length; i++) {
                    // If a field is empty...
                    if (y[i].value == "") {
                        // add an "invalid" class to the field:
                        y[i].className += " invalid";
                        // and set the current valid status to false
                        valid = false;
                    }
                }
                // If the valid status is true, mark the step as finished and valid:
                if (valid) {
                    document.getElementsByClassName("step")[currentTab].className += " finish";
                }
                return valid; // return the valid status
            }

            function fixStepIndicator(n) {
                // This function removes the "active" class of all steps...
                var i, x = document.getElementsByClassName("step");
                for (i = 0; i < x.length; i++) {
                    x[i].className = x[i].className.replace(" active", "");
                }
                //... and adds the "active" class on the current step:
                x[n].className += " active";
            }
        </script>
    @endpush
@endsection
