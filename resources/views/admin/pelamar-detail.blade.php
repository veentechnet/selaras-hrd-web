@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Hiring <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Jobs</span>
    </p>
@endsection
@section('content')
    <div class="grid grid-cols-4 gap-4">
        <div class="w-full rounded-b-xl border-0 py-10 px-5 bg-white">
            <img class="w-20 h-20 rounded-full object-cover block mx-auto"
                src="https://us.123rf.com/450wm/torwai/torwai2007/torwai200700025/150875581-beautiful-asian-woman-with-a-beautiful-face.jpg?ver=6"
                alt="Selaras" />
            <p class="font-13 font-medium font-dark-2 text-center mt-3 mb-10">Brams Niko</p>
            <div class="mb-6">
                <label for="no_ktp" class="font-13 font-medium font-dark-2 block mb-3">No. KTP</label>
                <input type="text" id="no_ktp" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan No. KTP" required />
            </div>
            <div class="mb-6">
                <label for="no_hp_darurat" class="font-13 font-medium font-dark-2 block mb-2">No HP</label>
                <input type="tel" id="no_hp_darurat" class="border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan No HP" pattern="[0-9]" required />
            </div>
            <div class="mb-6">
                <label for="email" class="font-13 font-medium font-dark-2 block mb-2">Email</label>
                <input type="email" id="email" class="border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Email"required />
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
                <label for="tempat_lahir" class="font-13 font-medium font-dark-2 block mb-3">Tempat Lahir</label>
                <input type="text" id="tempat_lahir" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Tempat Lahir" required />
            </div>
            <div class="mb-6">
                <label for="tanggal_form" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Lahir</label>
                <div class="relative">
                    <input type="text" id="tanggal_form"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date" placeholder="24/05/2022"
                        readonly required />
                    <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                </div>
            </div>
            <div class="mb-6">
                <label for="agama" class="font-13 font-medium font-dark-2 block mb-3">Agama</label>
                <select id="agama"
                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                    <option selected>Pilih Agama</option>
                    <option value="Juli">Pin</option>
                </select>
            </div>
            <div class="mb-6">
                <label for="jenis_kelamin" class="font-13 font-medium font-dark-2 block mb-3">Jenis Kelamin</label>
                <select id="jenis_kelamin"
                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                    <option selected>Pilih Jenis Kelamin</option>
                    <option value="Juli">Pin</option>
                </select>
            </div>
            <div class="mb-6">
                <label for="warga_negara" class="font-13 font-medium font-dark-2 block mb-3">Kewarganegaraan</label>
                <select id="warga_negara"
                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                    <option selected>Pilih Kewarganegaraan</option>
                    <option value="Juli">Pin</option>
                </select>
            </div>
            <div class="mb-6">
                <label for="alamat" class="font-13 font-medium font-dark-2 block mb-2">Alamat</label>
                <textarea id="alamat" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Alamat" required></textarea>
            </div>
            <div class="mb-6">
                <label for="manager" class="font-13 font-medium font-dark-2 block mb-3">Hiring Manager</label>
                <select id="manager"
                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                    <option selected>Pilih Hiring Manager</option>
                    <option value="Juli">Pin</option>
                </select>
            </div>
        </div>
        <div class="col-span-3">
            <div class="grid grid-cols-6 gap-x-2">
                <div class="w-full border-0 p-3 background-purple-low-2 rounded-t-lg tab-hiring active cursor-pointer"
                    id="clickSummary">
                    <p class="font-14 font-medium font-gray text-center">Summary</p>
                </div>
                <div class="w-full border-0 p-3 background-purple-low-2 rounded-t-lg tab-hiring cursor-pointer"
                    id="clickOffer">
                    <p class="font-14 font-medium font-gray text-center">Offer Letter</p>
                </div>
            </div>
            <div class="w-full rounded-b-xl rounded-tr-xl border-0 p-5 bg-white" id="tabSummary">
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div>
                        <p class="font-16 font-gray font-medium">Job</p>
                        <p class="font-16 font-dark-2 font-semibold">UI/UX Designer</p>
                    </div>
                    <div class="block">
                        <ul class="flex space-x-2">
                            <li>
                                <button type="button"
                                    class="background-blue py-3 px-5 rounded-lg text-white font-13 font-semibold"
                                    data-modal-toggle="edit-pengalaman-modal">Update</button>
                            </li>
                            <li>
                                <button type="button"
                                    class="background-orange py-3 px-5 rounded-lg text-white font-13 font-semibold"
                                    data-modal-toggle="denied-modal">Hapus Kandidat</button>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="flex flex-wrap mt-6">
                    <button type="button"
                        class="background-green py-3 px-5 rounded-full text-white font-13 font-semibold">Shortlist</button>
                    <button type="button"
                        class="background-gray-3 py-3 px-5 rounded-full text-white font-13 font-semibold mx-3">Reject</button>
                    <button type="button"
                        class="background-gray-3 py-3 px-5 rounded-full text-white font-13 font-semibold">Schedule
                        Interview</button>
                </div>
                <div class="grid grid-cols-2 gap-x-2 my-6">
                    <div>
                        <p class="font-16 font-gray font-medium">Current Status</p>
                        <p class="font-16 font-dark-2 font-semibold">Pending</p>
                    </div>
                    <div>
                        <p class="font-16 font-gray font-medium">Hiring Manager</p>
                        <p class="font-16 font-dark-2 font-semibold">Brams Niko</p>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-x-2">
                    <div>
                        <p class="font-16 font-gray font-medium">Gaji yang Diharapkan</p>
                        <p class="font-16 font-dark-2 font-semibold">IDR 4.000.000</p>
                    </div>
                    <div>
                        <p class="font-16 font-gray font-medium">Lokasi</p>
                        <p class="font-16 font-dark-2 font-semibold">Surabaya</p>
                    </div>
                    <div>
                        <p class="font-16 font-gray font-medium">Date Applied</p>
                        <p class="font-16 font-dark-2 font-semibold">04 Juli 2022</p>
                    </div>
                </div>
                <hr class="my-10" />
                <div class="flex flex-wrap justify-between items-center mx-auto">
                    <div>
                        <p class="font-16 font-dark-2 font-medium">File</p>
                        <a href="#" class="font-blue font-medium font-14">portofolio.pdf</a>
                        <i class="fa-solid fa-download font-green mx-3"></i>
                        <i class="fa-solid fa-trash-can font-14 font-red"></i>
                    </div>
                    <div>
                        <div class="box margin-top-10">
                            <input type="file" name="lampiran_port" id="file-1"
                                class="inputfile inputfile-1 rounded-full" data-multiple-caption="{count} files selected"
                                required />
                            <label for="file-1">
                                <span id="unggah_name">Upload File</span>
                            </label>
                        </div>
                    </div>
                </div>
                <hr class="my-10" />
                <p class="font-16 font-dark-2 font-semibold mb-6">Pendidikan</p>
                <div class="overflow-x-auto relative rounded-lg mt-10">
                    <table class="w-full" id="table">
                        <thead class="uppercase font-gray font-14">
                            <tr>
                                <th scope="col">Pendidikan</th>
                                <th scope="col">Jurusan</th>
                                <th scope="col">Tahun Masuk</th>
                                <th scope="col">Tahun Lulus</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <hr class="my-10" />
                <p class="font-16 font-dark-2 font-semibold mb-6">Pelatihan</p>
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
                <hr class="my-10" />
                <p class="font-16 font-dark-2 font-semibold mb-6">Bahasa</p>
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
                <hr class="my-10" />
                <p class="font-16 font-dark-2 font-semibold mb-6">Pengalaman Kerja</p>
                <div class="overflow-x-auto relative rounded-lg mt-10">
                    <table class="w-full" id="table">
                        <thead class="uppercase font-gray font-14">
                            <tr>
                                <th scope="col">Nama Perusahaan</th>
                                <th scope="col">Alamat Perusahaan</th>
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
            <div class="hidden w-full rounded-b-xl rounded-tr-xl border-0 p-5 bg-white" id="tabOffer">
                <form action="" method="post">
                    <div class="mb-6">
                        <label for="bagi_ke" class="font-13 font-medium font-dark-2 block mb-3">Dibagikan kepada</label>
                        <select id="bagi_ke"
                            class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                            <option selected>Direksi</option>
                            <option value="Juli">Pin</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-x-7">
                        <div class="mb-6">
                            <label for="divisi_offer" class="font-13 font-medium font-dark-2 block mb-3">Divisi yang
                                mengajukan</label>
                            <select id="divisi_offer"
                                class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                                <option selected>Pilih Divisi</option>
                                <option value="Juli">Pin</option>
                            </select>
                        </div>
                        <div class="mb-6">
                            <label for="jabatan_offer" class="font-13 font-medium font-dark-2 block mb-3">Jabatan yang
                                mengajukan</label>
                            <select id="jabatan_offer"
                                class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                                <option selected>Pilih Jabatan</option>
                                <option value="Juli">Pin</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-x-7">
                        <div class="mb-6">
                            <label for="job_offer" class="font-13 font-medium font-dark-2 block mb-3">Tipe
                                Pekerjaan</label>
                            <select id="job_offer"
                                class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                                <option selected>Pilih Tipe Pekerjaan</option>
                                <option value="Juli">Pin</option>
                            </select>
                        </div>
                        <div class="mb-6">
                            <label for="kurs_offer" class="font-13 font-medium font-dark-2 block mb-3">Mata uang</label>
                            <select id="kurs_offer"
                                class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                                <option selected>Pilih Mata uang</option>
                                <option value="Juli">Pin</option>
                            </select>
                        </div>
                        <div class="mb-6">
                            <label for="bayar_offer" class="font-13 font-medium font-dark-2 block mb-3">Pembayaran Awal
                                (Bulanan)</label>
                            <input type="number" id="bayar_offer"
                                class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                placeholder="Masukkan Pembayaran Awal" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-x-7">
                        <div class="mb-6">
                            <label for="tanggal_mulai" class="font-13 font-medium font-dark-2 block mb-3">Tanggal
                                Mulai</label>
                            <div class="relative">
                                <input type="text" id="tanggal_mulai"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                                    placeholder="24/05/2022" readonly required />
                                <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                            </div>
                        </div>
                        <div class="mb-6">
                            <label for="tanggal_putusan" class="font-13 font-medium font-dark-2 block mb-3">Batas Waktu
                                Keputusan</label>
                            <div class="relative">
                                <input type="text" id="tanggal_putusan"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                                    placeholder="24/05/2022" readonly required />
                                <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mb-6">
                        <label for="lampiran_offer" class="font-13 font-medium font-dark-2 block mb-2">Lampiran</label>
                        <div class="box margin-top-10">
                            <input type="file" name="lampiran_offer" id="file-2" class="inputfile2 inputfile-2"
                                data-multiple-caption="{count} files selected" required />
                            <label for="file-2">
                                <span id="unggah_name_cv">Unggah</span>
                            </label>
                        </div>
                    </div>
                    <hr class="my-5" />
                    <div class="flex justify-end flex-wrap mt-10">
                        <button type="button"
                            class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2">Kembali</button>
                        <button type="submit"
                            class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="denied-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold text-center">Hapus Data Pelamar</p>
                    <hr class="my-5" />
                    <form action="" method="post">
                        <div class="mb-8">
                            <p class="font-14 font-dark-2 font-normal text-center">Apakah kamu yakin menghapus data ini ?
                            </p>
                        </div>
                        <div class="flex flex-wrap justify-end">
                            <button type="button"
                                class="font-dark-2 background-gray font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="denied-modal">Batal</button>
                            <button type="submit"
                                class="font-red background-red-2 font-semibold font-14 rounded-lg py-3 px-5">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="denied-pelatihan-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold text-center">Hapus Data Pelatihan</p>
                    <hr class="my-5" />
                    <form action="" method="post">
                        <div class="mb-8">
                            <p class="font-14 font-dark-2 font-normal text-center">Apakah kamu yakin menghapus data ini ?
                            </p>
                        </div>
                        <div class="flex flex-wrap justify-end">
                            <button type="button"
                                class="font-dark-2 background-gray font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="denied-pelatihan-modal">Batal</button>
                            <button type="submit"
                                class="font-red background-red-2 font-semibold font-14 rounded-lg py-3 px-5">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="denied-pendidikan-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold text-center">Hapus Data Pendidikan</p>
                    <hr class="my-5" />
                    <form action="" method="post">
                        <div class="mb-8">
                            <p class="font-14 font-dark-2 font-normal text-center">Apakah kamu yakin menghapus data ini ?
                            </p>
                        </div>
                        <div class="flex flex-wrap justify-end">
                            <button type="button"
                                class="font-dark-2 background-gray font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="denied-pendidikan-modal">Batal</button>
                            <button type="submit"
                                class="font-red background-red-2 font-semibold font-14 rounded-lg py-3 px-5">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="denied-bahasa-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold text-center">Hapus Data Bahasa</p>
                    <hr class="my-5" />
                    <form action="" method="post">
                        <div class="mb-8">
                            <p class="font-14 font-dark-2 font-normal text-center">Apakah kamu yakin menghapus data ini ?
                            </p>
                        </div>
                        <div class="flex flex-wrap justify-end">
                            <button type="button"
                                class="font-dark-2 background-gray font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="denied-bahasa-modal">Batal</button>
                            <button type="submit"
                                class="font-red background-red-2 font-semibold font-14 rounded-lg py-3 px-5">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="denied-pengalaman-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold text-center">Hapus Data Pengalaman</p>
                    <hr class="my-5" />
                    <form action="" method="post">
                        <div class="mb-8">
                            <p class="font-14 font-dark-2 font-normal text-center">Apakah kamu yakin menghapus data ini ?
                            </p>
                        </div>
                        <div class="flex flex-wrap justify-end">
                            <button type="button"
                                class="font-dark-2 background-gray font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="denied-pengalaman-modal">Batal</button>
                            <button type="submit"
                                class="font-red background-red-2 font-semibold font-14 rounded-lg py-3 px-5">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="edit-pelatihan-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold text-center">Edit Pelatihan</p>
                    <hr class="my-5" />
                    <form action="" method="post">
                        <div class="grid grid-cols-2 gap-x-7">
                            <div class="mb-6">
                                <label for="jenis_pelatihan" class="font-13 font-medium font-dark-2 block mb-3">Jenis
                                    Pelatihan</label>
                                <input type="text" id="jenis_pelatihan"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Jenis Pelatihan" required />
                            </div>
                            <div class="mb-6">
                                <label for="lembaga" class="font-13 font-medium font-dark-2 block mb-3">Lembaga</label>
                                <input type="text" id="lembaga"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Lembaga" required />
                            </div>
                            <div class="mb-6">
                                <label for="sertifikat"
                                    class="font-13 font-medium font-dark-2 block mb-3">Sertifikat</label>
                                <input type="text" id="sertifikat"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Sertifikat" required />
                            </div>
                            <div class="mb-6">
                                <label for="tahun_pelatihan" class="font-13 font-medium font-dark-2 block mb-3">Tahun
                                    Pelatihan</label>
                                <input type="text" id="tahun_pelatihan"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Tahun Pelatihan" required />
                            </div>
                        </div>
                        <div class="flex flex-wrap justify-end mt-6">
                            <button type="button"
                                class="font-dark-2 background-gray font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="edit-pelatihan-modal">Batal</button>
                            <button type="submit"
                                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="edit-pendidikan-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold text-center">Edit Pendidikan</p>
                    <hr class="my-5" />
                    <form action="" method="post">
                        <div class="grid grid-cols-2 gap-x-7">
                            <div class="mb-6">
                                <label for="pend_formal" class="font-13 font-medium font-dark-2 block mb-3">Pendidikan
                                    Formal</label>
                                <input type="text" id="pend_formal"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Pendidikan Formal" required />
                            </div>
                            <div class="mb-6">
                                <label for="jurusan" class="font-13 font-medium font-dark-2 block mb-3">Jurusan</label>
                                <input type="text" id="jurusan"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Jurusan" required />
                            </div>
                            <div class="mb-6">
                                <label for="tahun_masuk" class="font-13 font-medium font-dark-2 block mb-3">Tahun
                                    Masuk</label>
                                <input type="text" id="tahun_masuk"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Tahun Masuk" required />
                            </div>
                            <div class="mb-6">
                                <label for="tahun_lulus" class="font-13 font-medium font-dark-2 block mb-3">Tahun
                                    Lulus</label>
                                <input type="text" id="tahun_lulus"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Tahun Lulus" required />
                            </div>
                        </div>
                        <div class="flex flex-wrap justify-end mt-6">
                            <button type="button"
                                class="font-dark-2 background-gray font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="edit-pendidikan-modal">Batal</button>
                            <button type="submit"
                                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="edit-bahasa-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold text-center">Edit Kemampuan Bahasa</p>
                    <hr class="my-5" />
                    <form action="" method="post">
                        <div class="grid grid-cols-2 gap-x-7">
                            <div class="mb-6">
                                <label for="bahasa" class="font-13 font-medium font-dark-2 block mb-3">Bahasa</label>
                                <select id="bahasa"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                                    <option selected>Pilih Bahasa</option>
                                    <option value="Juli">Pin</option>
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="bicara" class="font-13 font-medium font-dark-2 block mb-3">Bicara</label>
                                <select id="bicara"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                                    <option selected>Pilih Bicara</option>
                                    <option value="Juli">Pin</option>
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="menulis" class="font-13 font-medium font-dark-2 block mb-3">Menulis</label>
                                <select id="menulis"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                                    <option selected>Pilih Menulis</option>
                                    <option value="Juli">Pin</option>
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="membaca" class="font-13 font-medium font-dark-2 block mb-3">Membaca</label>
                                <select id="membaca"
                                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                                    <option selected>Pilih Membaca</option>
                                    <option value="Juli">Pin</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex flex-wrap justify-end mt-6">
                            <button type="button"
                                class="font-dark-2 background-gray font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="edit-bahasa-modal">Batal</button>
                            <button type="submit"
                                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="edit-pengalaman-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold text-center">Edit Pengalaman Kerja</p>
                    <hr class="my-5" />
                    <form action="" method="post">
                        <div class="grid grid-cols-2 gap-x-7">
                            <div class="mb-6">
                                <label for="nama_perusahaan" class="font-13 font-medium font-dark-2 block mb-3">Nama Perusahaan</label>
                                <input type="text" id="nama_perusahaan"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Nama Perusahaan" required />
                            </div>
                            <div class="mb-6">
                                <label for="alamat_perusahaan" class="font-13 font-medium font-dark-2 block mb-3">Alamat
                                    Perusahaan</label>
                                <input type="text" id="alamat_perusahaan"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Alamat Perusahaan" required />
                            </div>
                            <div class="mb-6">
                                <label for="posisi" class="font-13 font-medium font-dark-2 block mb-3">Posisi</label>
                                <input type="text" id="posisi"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Posisi" required />
                            </div>
                            <div class="mb-6">
                                <label for="tahun_masuk_perusahaan" class="font-13 font-medium font-dark-2 block mb-3">Tahun Masuk</label>
                                <input type="text" id="tahun_masuk_perusahaan"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Tahun Masuk" required />
                            </div>
                            <div class="mb-6">
                                <label for="tahun_keluar" class="font-13 font-medium font-dark-2 block mb-3">Tahun Keluar</label>
                                <input type="text" id="tahun_keluar"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Tahun Keluar" required />
                            </div>
                            <div class="mb-6">
                                <label for="nama_atasan" class="font-13 font-medium font-dark-2 block mb-3">Nama Atasan</label>
                                <input type="text" id="nama_atasan"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Nama Atasan" required />
                            </div>
                        </div>
                        <div class="mb-6">
                            <label for="alasan_keluar" class="font-13 font-medium font-dark-2 block mb-3">Alasan keluar</label>
                            <input type="text" id="alasan_keluar"
                                class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                placeholder="Masukkan Alasan keluar" required />
                        </div>
                        <div class="flex flex-wrap justify-end mt-6">
                            <button type="button"
                                class="font-dark-2 background-gray font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="edit-pengalaman-modal">Batal</button>
                            <button type="submit"
                                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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
        </script>
        <script>
            $('#clickSummary').click(function(e) {
                $('#clickOffer').removeClass('active');
                $(this).addClass('active');
                $('#tabSummary').show();
                $('#tabOffer').hide();
            });
            $('#clickOffer').click(function(e) {
                $('#clickSummary').removeClass('active');
                $(this).addClass('active');
                $('#tabSummary').hide();
                $('#tabOffer').show();
            });
        </script>
    @endpush
@endsection
