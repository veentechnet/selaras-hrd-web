@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Hiring <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Jobs</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="grid grid-cols-2 gap-7">
            <div class="w-full rounded-xl border-0 p-5 bg-white shadow-md flex flex-wrap items-center justify-between">
                <div>
                    <p class="font-14 font-gray font-medium">Rejected</p>
                    <p class="font-20 font-dark-2 font-medium mt-2">20 Pelamar</p>
                </div>
                <button type="submit" class="text-white background-orange font-semibold font-14 rounded-lg py-3 px-5">Lihat
                    Detail</button>
            </div>
            <div class="w-full rounded-xl border-0 p-5 bg-white shadow-md flex flex-wrap items-center justify-between">
                <div>
                    <p class="font-14 font-gray font-medium">Accepted</p>
                    <p class="font-20 font-dark-2 font-medium mt-2">20 Pelamar</p>
                </div>
                <button type="submit" class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Lihat
                    Detail</button>
            </div>
        </div>
        <div class="grid grid-cols-4 gap-3 mb-10 mt-6">
            <div class="w-full rounded-xl border-0 p-5 background-purple-low">
                <p class="font-24 font-bold font-blue">20</p>
                <p class="font-14 font-dark font-dark mt-2">Pending</p>
            </div>
            <div class="w-full rounded-xl border-0 p-5 background-purple-low">
                <p class="font-24 font-bold font-blue">20</p>
                <p class="font-14 font-dark font-dark mt-2">Shortlisted</p>
            </div>
            <div class="w-full rounded-xl border-0 p-5 background-purple-low">
                <p class="font-24 font-bold font-blue">20</p>
                <p class="font-14 font-dark font-dark mt-2">Interview Scheduled</p>
            </div>
            <div class="w-full rounded-xl border-0 p-5 background-purple-low">
                <p class="font-24 font-bold font-blue">20</p>
                <p class="font-14 font-dark font-dark mt-2">Pending Offer</p>
            </div>
            <div class="w-full rounded-xl border-0 p-5 background-purple-low">
                <p class="font-24 font-bold font-blue">20</p>
                <p class="font-14 font-dark font-dark mt-2">Offered</p>
            </div>
            <div class="w-full rounded-xl border-0 p-5 background-purple-low">
                <div class="flex flex-wrap items-center justify-between">
                    <p class="font-14 font-dark font-dark mt-2">Offer Accepted</p>
                    <p class="font-24 font-bold font-blue">20</p>
                </div>
                <div class="flex flex-wrap items-center justify-between">
                    <p class="font-14 font-dark font-dark mt-2">Offer Withdrawn</p>
                    <p class="font-24 font-bold font-blue">20</p>
                </div>
                <div class="flex flex-wrap items-center justify-between">
                    <p class="font-14 font-dark font-dark mt-2">Offer Rejected</p>
                    <p class="font-24 font-bold font-blue">20</p>
                </div>
            </div>
            <div class="w-full rounded-xl border-0 p-5 background-purple-low">
                <p class="font-24 font-bold font-blue">20</p>
                <p class="font-14 font-dark font-dark mt-2">Onboarded</p>
            </div>
        </div>
        <form action="" method="post">
            <div class="grid grid-cols-2 gap-x-7">
                <div class="mb-6">
                    <label for="posisi" class="font-13 font-medium font-dark-2 block mb-3">Positio</label>
                    <input type="text" id="posisi" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Position" required />
                </div>
                <div class="mb-6">
                    <label for="headcount" class="font-13 font-medium font-dark-2 block mb-3">Headcount</label>
                    <input type="text" id="headcount" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Headcount" required />
                </div>
                <div class="mb-6">
                    <label for="tipe" class="font-13 font-medium font-dark-2 block mb-3">Tipe Pekerjaan</label>
                    <select id="tipe"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Pilih Tipe Pekerjaan</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="tanggal_form" class="font-13 font-medium font-dark-2 block mb-3">Tanggal Mulai yang
                        Diinginkan</label>
                    <div class="relative">
                        <input type="text" id="tanggal_form"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                            placeholder="24/05/2022" readonly required />
                        <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                    </div>
                </div>
                <div class="mb-6">
                    <label for="kurs" class="font-13 font-medium font-dark-2 block mb-3">Mata uang</label>
                    <select id="kurs"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Pilih Mata uang</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="gaji_min" class="font-13 font-medium font-dark-2 block mb-3">Anggaran Gaji Bulanan
                        (Min)</label>
                    <input type="number" id="gaji_min" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Anggaran Gaji Bulanan" required />
                </div>
                <div class="mb-6">
                    <label for="gaji_maks" class="font-13 font-medium font-dark-2 block mb-3">Anggaran Gaji Bulanan
                        (Maks)</label>
                    <input type="number" id="gaji_maks" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Anggaran Gaji Bulanan" required />
                </div>
                <div class="mb-6">
                    <label for="pengalaman" class="font-13 font-medium font-dark-2 block mb-3">Pengalaman</label>
                    <input type="text" id="pengalaman"
                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Pengalaman" required />
                </div>
                <div class="mb-6">
                    <label for="manager" class="font-13 font-medium font-dark-2 block mb-3">Hiring Manager</label>
                    <select id="manager"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Pilih Hiring Manager</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="status" class="font-13 font-medium font-dark-2 block mb-3">Status pekerjaan</label>
                    <select id="status"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                        <option selected>Pilih Status pekerjaan</option>
                        <option value="Juli">Pin</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label for="job_desc" class="font-13 font-medium font-dark-2 block mb-2">Job Description</label>
                    <textarea id="job_desc" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Job Description" required></textarea>
                </div>
                <div class="mb-6">
                    <label for="job_req" class="font-13 font-medium font-dark-2 block mb-2">Job Requirements</label>
                    <textarea id="job_req" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Job Requirements" required></textarea>
                </div>
            </div>
            <hr class="my-7" />
            <div class="flex justify-end flex-wrap mt-10">
                <button type="button"
                    class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2">Kembali</button>
                <button type="submit" class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5"
                    data-modal-toggle="qrcode-modal">Buat QR Code</button>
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
