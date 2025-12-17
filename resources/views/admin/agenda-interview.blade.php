@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Agenda Interview
    </p>
@endsection
@section('top-navbar-right')
    <button type="button" class="background-forest-1 py-3 px-5 rounded-lg text-white font-13 font-semibold">Export
        Excel</button>
@endsection
@section('content')
    <div class="bg-white w-full rounded-xl divide-y">
        <div class="flex flex-wrap p-5 justify-between items-center mx-auto">
            <p class="font-20 font-semibold font-dark-2">Agenda Interview</p>
            <button type="button" class="background-purple-low-3 py-3 px-5 rounded-lg font-purple-2 font-12 font-medium"
                data-modal-toggle="addevent-modal"><i class="fa-solid fa-plus mr-2 font-13"></i> Add Event</button>
        </div>
        <div class="p-5">
            <div id="calendar" class="w-full"></div>
        </div>
    </div>

    <div id="addevent-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-toggle="addevent-modal">
                    <i class="fa-solid fa-xmark font-20 font-dark-2"></i>
                </button>
                <div class="p-5">
                    <p class="font-18 font-semibold font-dark-2">Tambah Agenda Interview</p>
                    <hr class="my-5" />
                    <form>
                        <div class="grid gap-6 mb-6 md:grid-cols-2">
                            <div>
                                <label for="title" class="font-13 font-medium font-dark-2 block mb-2">Title</label>
                                <input type="text" id="title"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Title" required />
                            </div>
                            <div>
                                <label for="tanggal_agenda" class="font-13 font-medium font-dark-2 block mb-2">Tanggal
                                    Agenda</label>
                                <div class="relative">
                                    <input type="text" id="tanggal_agenda"
                                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                        placeholder="24/05/2022" readonly required />
                                    <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                                </div>
                            </div>
                            <div>
                                <label for="mulai_jam" class="font-13 font-medium font-dark-2 block mb-2">Mulai Jam</label>
                                <input type="text" id="mulai_jam"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker"
                                    placeholder="Pilih Mulai Jam" required />
                            </div>
                            <div>
                                <label for="sampai_jam" class="font-13 font-medium font-dark-2 block mb-2">Sampai
                                    Jam</label>
                                <input type="text" id="sampai_jam"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker"
                                    placeholder="Pilih Sampai Jam" required />
                            </div>
                        </div>
                        <div class="mb-6">
                            <label for="nama_pelamar" class="font-13 font-medium font-dark-2 block mb-2">Nama
                                Pelamar</label>
                            <select id="nama_pelamar"
                                class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full">
                                <option selected>Juni</option>
                                <option value="Juli">Juli</option>
                            </select>
                        </div>
                        <div class="grid gap-6 mb-6 md:grid-cols-2">
                            <div>
                                <label for="whatsapp" class="font-13 font-medium font-dark-2 block mb-2">Undang via
                                    Whatsapp</label>
                                <input type="tel" id="whatsapp"
                                    class="background-input border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="08123456789" pattern="[0-9]" required />
                            </div>
                            <div>
                                <label for="email" class="font-13 font-medium font-dark-2 block mb-2">Undang via
                                    Email</label>
                                <input type="email" id="email"
                                    class="background-input border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="bos@selaras-husada.com" required />
                            </div>
                        </div>
                        <button type="button"
                            class="background-blue-2 py-3 px-5 rounded-lg text-white font-14 font-semibold mb-6 w-full">Add
                            Google video conferencing</button>
                        <div class="mb-6">
                            <label for="lokasi" class="font-13 font-medium font-dark-2 block mb-2">Lokasi</label>
                            <input type="text" id="lokasi"
                                class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                placeholder="Masukkan Lokasi" required />
                        </div>
                        <div class="mb-6">
                            <label for="description" class="font-13 font-medium font-dark-2 block mb-2">Description</label>
                            <textarea id="description" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                placeholder="Masukkan Description" required></textarea>
                        </div>
                        <div class="flex justify-end flex-wrap">
                            <button type="button"
                                class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                data-modal-toggle="addevent-modal">Batal</button>
                            <button type="submit"
                                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Simpan</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <div id="editevent-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    onclick="editEventModal.hide();">
                    <i class="fa-solid fa-xmark font-20 font-dark-2"></i>
                </button>
                <div class="p-5">
                    <p class="font-18 font-semibold font-dark-2">Detail Agenda Interview</p>
                    <hr class="my-5" />
                    <form>
                        <div class="grid gap-6 mb-6 md:grid-cols-2">
                            <div>
                                <label for="title" class="font-13 font-medium font-dark-2 block mb-2">Title</label>
                                <input type="text" id="title"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Title" required />
                            </div>
                            <div>
                                <label for="tanggal_agenda" class="font-13 font-medium font-dark-2 block mb-2">Tanggal
                                    Agenda</label>
                                <div class="relative">
                                    <input type="text" id="tanggal_agenda"
                                        class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                        placeholder="24/05/2022" readonly required />
                                    <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                                </div>
                            </div>
                            <div>
                                <label for="mulai_jam" class="font-13 font-medium font-dark-2 block mb-2">Mulai
                                    Jam</label>
                                <input type="text" id="mulai_jam"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker"
                                    placeholder="Pilih Mulai Jam" required />
                            </div>
                            <div>
                                <label for="sampai_jam" class="font-13 font-medium font-dark-2 block mb-2">Sampai
                                    Jam</label>
                                <input type="text" id="sampai_jam"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full timepicker"
                                    placeholder="Pilih Sampai Jam" required />
                            </div>
                        </div>
                        <div class="mb-6">
                            <label for="nama_pelamar" class="font-13 font-medium font-dark-2 block mb-2">Nama
                                Pelamar</label>
                            <select id="nama_pelamar"
                                class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full">
                                <option selected>Juni</option>
                                <option value="Juli">Juli</option>
                            </select>
                        </div>
                        <div class="grid gap-6 mb-6 md:grid-cols-2">
                            <div>
                                <label for="whatsapp" class="font-13 font-medium font-dark-2 block mb-2">Undang via
                                    Whatsapp</label>
                                <input type="tel" id="whatsapp"
                                    class="background-input border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="08123456789" pattern="[0-9]" required />
                            </div>
                            <div>
                                <label for="email" class="font-13 font-medium font-dark-2 block mb-2">Undang via
                                    Email</label>
                                <input type="email" id="email"
                                    class="background-input border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="bos@selaras-husada.com" required />
                            </div>
                        </div>
                        <div class="flex flex-wrap justify-between items-center mx-auto mb-6">
                            <div>
                                <button type="button"
                                    class="background-blue-2 py-3 px-5 rounded-lg text-white font-14 font-semibold">Join
                                    with Google Meet</button>
                                <p class="font-gray-2 font-normal font-13 mt-2">meet.google.com/dsfdsf-dsd-dsd</p>
                            </div>
                            <i class="fa-regular fa-copy font-28 font-dark-2 cursor-pointer"></i>
                        </div>
                        <div class="mb-6">
                            <label for="lokasi" class="font-13 font-medium font-dark-2 block mb-2">Lokasi</label>
                            <input type="text" id="lokasi"
                                class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                placeholder="Masukkan Lokasi" required />
                        </div>
                        <div class="mb-6">
                            <label for="description"
                                class="font-13 font-medium font-dark-2 block mb-2">Description</label>
                            <textarea id="description" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                placeholder="Masukkan Description" required></textarea>
                        </div>
                        <div class="flex justify-end flex-wrap">
                            <button type="button"
                                class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2"
                                onclick="editEventModal.hide();">Batal</button>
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
            $(function() {
                $('#tanggal_agenda').daterangepicker({
                    locale: {
                        format: 'DD/MM/YYYY',
                    },
                    singleDatePicker: true,
                    showDropdowns: true,
                    maxYear: parseInt(moment().format('YYYY'), 10)
                });
                $('.timepicker').mdtimepicker({
                    theme: 'green',
                    readOnly: true,
                });
                $('#nama_pelamar').select2();
            });

            const editEventEl = document.getElementById('editevent-modal');
            const editEventModal = new Modal(editEventEl);

            document.addEventListener('DOMContentLoaded', function() {
                var calendarEl = document.getElementById('calendar');
                var calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    initialDate: '2022-04-07',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    events: [{
                            title: 'All Day Event',
                            start: '2022-04-01'
                        },
                        {
                            title: 'Long Event',
                            start: '2022-04-07',
                            end: '2022-04-10'
                        },
                        {
                            groupId: '999',
                            title: 'Repeating Event',
                            start: '2022-04-09 16:00:00'
                        },
                        {
                            groupId: '999',
                            title: 'Repeating Event',
                            start: '2022-04-16 16:00:00'
                        },
                        {
                            title: 'Conference',
                            start: '2022-04-11',
                            end: '2022-04-13'
                        },
                        {
                            title: 'Meeting',
                            start: '2022-04-12 10:30:00',
                            end: '2022-04-14 12:30:00',
                            customdata: 'hehehe',
                        },
                        {
                            title: 'Lunch',
                            start: '2022-04-12 12:00:00'
                        },
                        {
                            title: 'Meeting',
                            start: '2022-04-12 14:30:00'
                        },
                        {
                            title: 'Birthday Party',
                            start: '2022-04-13 07:00:00'
                        },
                        {
                            title: 'Click for Google',
                            url: 'http://google.com/',
                            start: '2022-04-28'
                        }
                    ],
                    eventClick: function(calEvent, jsEvent, view) {
                        editEventModal.show();
                        console.log(calEvent.event._def.extendedProps.customdata)
                    }
                });
                calendar.render();
            });
        </script>
    @endpush
@endsection
