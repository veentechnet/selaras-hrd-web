<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>HRD | Selaras Husada</title>
    <link rel="icon" type="image/x-icon" href="{{ url('images/LOGO SH NEW PUTIH 1.png') }}" />
    <link rel="stylesheet" href="{{ url('https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.css') }}" />
    <link rel="stylesheet" type="text/css"
        href="{{ url('https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css') }}" />
    <link href="{{ url('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css') }}"
        rel="stylesheet" />
    <link rel="stylesheet" type="text/css"
        href="{{ url('https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css') }}" />
    <link rel="stylesheet" href="https://jsuites.net/v4/jsuites.css" type="text/css" />
    <link rel="stylesheet" href="{{ url('/timepicker/mdtimepicker.min.css') }}" />
    <link href="{{ url('/css/app.css') }}" rel="stylesheet" />
    <script src="{{ url('https://kit.fontawesome.com/075a09836a.js') }}" crossorigin="anonymous"></script>
    <script src="{{ url('https://unpkg.com/flowbite@1.4.7/dist/flowbite.js') }}"></script>
    <script src="{{ url('https://cdn.jsdelivr.net/npm/chart.js') }}"></script>
    <script src="{{ url('https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js') }}"></script>
    <script type="text/javascript" src="{{ url('https://cdn.jsdelivr.net/jquery/latest/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ url('https://cdn.jsdelivr.net/momentjs/latest/moment.min.js') }}"></script>
    <script type="text/javascript" src="{{ url('https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js') }}">
    </script>
    <script src="{{ url('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js') }}"></script>
    <script type="text/javascript" charset="utf8"
        src="{{ url('https://cdn.datatables.net/1.12.1/js/jquery.dataTables.js') }}"></script>
    <script src="{{ url('/timepicker/mdtimepicker.min.js') }}"></script>
    <script src="https://jsuites.net/v4/jsuites.js"></script>
    <script src="{{ url('/js/app.js') }}"></script>
</head>

<body>
    @php
        $directorAccess = Auth::user()->role_web == 1;
        $managerAccess = Auth::user()->role_web == 2;
        $staffAccess = Auth::user()->role_web == 3;
        $adminAccess = Auth::user()->role_web == 4;
    @endphp
    <div class="w-72 fixed left-0 right-0 h-full hidden xl:block z-10" id="sideBarMenu" aria-label="Sidebar">
        <div class="overflow-y-auto h-full background-black" id="sideBarContent">
            <div class="bg-white p-3 mb-3 flex justify-between items-center w-full">
                <img src="{{ url('images/LOGO SH NEW PUTIH 1.png') }}" alt="selaras" />
                <button class="xl:hidden" onclick="collapseSidebar('close');"><i
                        class="fa-solid fa-xmark font-24 font-dark"></i></button>
            </div>
            <ul class="space-y-2 pl-5">
                <li>
                    <a @if ($directorAccess || $adminAccess) href="{{ url('/dashboard-admin') }}" @else href="{{ url('/dashboard') }}" @endif
                        class="flex items-center p-2 text-base font-12 text-white menu-list {{ request()->is('dashboard-admin') || request()->is('dashboard') ? 'side-menu' : '' }}">
                        <img src="{{ url('icons/admin/dashboard.svg') }}" alt="selaras" />
                        <span class="ml-3">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/notifikasi') }}"
                        class="flex items-center p-2 text-base font-12 text-white menu-list {{ request()->is('notifikasi') ? 'side-menu' : '' }}">
                        <img src="{{ url('icons/admin/Vector(1).svg') }}" alt="selaras" />
                        <span class="w-2 h-2 background-red border-0 rounded-full notif-alert"></span>
                        <span class="ml-3">Notifikasi</span>
                    </a>
                </li>
                <p class="uppercase text-white font-14 pt-4 pb-2">Recruitment</p>
                @if ($directorAccess || $adminAccess)
                    <li>
                        <button type="button"
                            class="flex items-center p-2 pr-4 w-full menu-list text-base font-12 text-white -lg transition duration-75 group"
                            aria-controls="dropdown-hiring" data-collapse-toggle="dropdown-hiring">
                            <img src="{{ url('icons/admin/Group.svg') }}" alt="selaras" />
                            <span class="flex-1 ml-3 text-left whitespace-nowrap" sidebar-toggle-item="">Hiring</span>
                            <i class="fa-solid fa-angle-down font-white h-6"></i>
                        </button>
                        <ul id="dropdown-hiring" class="hidden py-2 space-y-2">
                            <li>
                                <a href="{{ url('pelamar') }}"
                                    class="flex items-center p-2 pl-8 w-full text-base font-12 text-white menu-list {{ request()->is('pelamar') ? 'side-menu' : '' }}">-
                                    Daftar Pelamar</a>
                            </li>
                            <li>
                                <a href="{{ url('job') }}"
                                    class="flex items-center p-2 pl-8 w-full text-base font-12 text-white menu-list {{ request()->is('job') || request()->is('job/form') ? 'side-menu' : '' }}">-
                                    Iklan Karir</a>
                            </li>
                        </ul>
                    </li>
                @endif
                <li>
                    <a href="{{ url('/career') }}"
                        class="flex items-center p-2 text-base font-12 text-white menu-list ">
                        <img src="{{ url('icons/admin/karir.svg') }}" alt="selaras" />
                        <span class="flex-1 ml-3 whitespace-nowrap">Career Site</span>
                    </a>
                </li>
                @if ($directorAccess || $adminAccess || $managerAccess)
                    <li>
                        <a href="{{ url('/agenda') }}"
                            class="flex items-center p-2 text-base font-12 text-white menu-list {{ request()->is('agenda') || request()->is('agenda/form') ? 'side-menu' : '' }}">
                            <img src="{{ url('icons/admin/agenda.svg') }}" alt="selaras" />
                            <span class="flex-1 ml-3 whitespace-nowrap">Agenda Interview</span>
                        </a>
                    </li>
                @endif
                {{-- <li>
                    <a href="{{ url('/report-interview') }}"
                        class="flex items-center p-2 text-base font-12 text-white menu-list ">
                        <img src="{{ url('icons/admin/Vector(2).svg') }}" alt="selaras" />
                        <span class="flex-1 ml-3 whitespace-nowrap">Report Interview</span>
                    </a>
                </li> --}}
                <p class="uppercase text-white font-14 pt-4 pb-2">Main Activity</p>
                <li>
                    <button type="button"
                        class="flex items-center p-2 pr-4 menu-list w-full text-base font-12 text-white -lg transition duration-75 group"
                        aria-controls="dropdown-present" data-collapse-toggle="dropdown-present">
                        <img src="{{ url('icons/admin/Vector(3).svg') }}" alt="selaras" />
                        <span class="flex-1 ml-3 text-left whitespace-nowrap" sidebar-toggle-item="">Kehadiran</span>
                        <i class="fa-solid fa-angle-down font-white h-6"></i>
                    </button>
                    <ul id="dropdown-present" class="hidden py-2 space-y-2">
                        @if ($managerAccess || $staffAccess || $adminAccess)
                            <li>
                                <a href="{{ url('/kehadiran-harian') }}"
                                    class="flex items-center p-2 pl-8 w-full text-base font-12 text-white menu-list {{ request()->is('kehadiran-harian') || request()->is('kehadiran-harian/*') ? 'side-menu' : '' }}">-
                                    Kehadiran Harian</a>
                            </li>
                        @endif
                        @if ($adminAccess)
                            <li>
                                <a href="{{ url('/kehadiran-aplikasi') }}"
                                    class="flex items-center p-2 pl-8 w-full text-base font-12 text-white menu-list {{ request()->is('kehadiran-aplikasi') || request()->is('kehadiran-aplikasi/*') || request()->is('kehadiran-aplikasi-detail') || request()->is('kehadiran-aplikasi-detail/*') ? 'side-menu' : '' }}">-
                                    Kehadiran Aplikasi</a>
                            </li>
                            <li>
                                <a href="{{ url('/kehadiran-checklog') }}"
                                    class="flex items-center p-2 pl-8 w-full text-base font-12 text-white menu-list {{ request()->is('kehadiran-checklog') || request()->is('kehadiran-checklog/*') || request()->is('kehadiran-checklog-detail') || request()->is('kehadiran-checklog-detail/*') ? 'side-menu' : '' }}">-
                                    Kehadiran Checklog</a>
                            </li>
                        @endif
                        @if ($directorAccess || $adminAccess)
                            <li>
                                <a href="{{ url('/ringkasan-kehadiran') }}"
                                    class="flex items-center p-2 pl-8 w-full text-base font-12 text-white menu-list {{ request()->is('ringkasan-kehadiran') || request()->is('ringkasan-kehadiran/*') || request()->is('ringkasan-kehadiran-detail') || request()->is('ringkasan-kehadiran-detail/*') ? 'side-menu' : '' }}">-
                                    Ringkasan Kehadiran</a>
                            </li>
                        @endif
                        {{-- @if ($managerAccess || $staffAccess)
                            <li>
                                <a href="{{ url('/pengajuan-izin') }}"
                                    class="flex items-center p-2 pl-8 w-full text-base font-12 text-white menu-list {{ request()->is('pengajuan-izin') || request()->is('pengajuan-izin/*') ? 'side-menu' : '' }}">-
                                    Pengajuan Izin</a>
                            </li>
                        @endif
                        @if ($directorAccess || $adminAccess || $managerAccess)
                            <li>
                                <a href="{{ url('/persetujuan-izin') }}"
                                    class="flex items-center p-2 pl-8 w-full text-base font-12 text-white menu-list {{ request()->is('persetujuan-izin') || request()->is('persetujuan-izin/*') ? 'side-menu' : '' }}">-
                                    Persetujuan Izin</a>
                            </li>
                        @endif --}}
                    </ul>
                </li>
                <li>
                    <button type="button"
                        class="flex items-center p-2 pr-4 menu-list w-full text-base font-12 text-white -lg transition duration-75 group"
                        aria-controls="dropdown-lembur" data-collapse-toggle="dropdown-lembur">
                        <img src="{{ url('icons/admin/carbon_baggage-claim.svg') }}" alt="selaras" />
                        <span class="flex-1 ml-3 text-left whitespace-nowrap" sidebar-toggle-item="">Lembur</span>
                        <i class="fa-solid fa-angle-down font-white h-6"></i>
                    </button>
                    <ul id="dropdown-lembur" class="hidden py-2 space-y-2">
                        @if ($managerAccess || $staffAccess || $directorAccess)
                            <li>
                                <a href="{{ url('/pengajuan-lembur') }}"
                                    class="flex items-center p-2 pl-8 text-base font-12 text-white menu-list {{ request()->is('pengajuan-lembur') || request()->is('pengajuan-lembur/*') ? 'side-menu' : '' }}">
                                    - Pengajuan Lembur
                                </a>
                            </li>
                        @endif
                        @if ($directorAccess || $adminAccess || $managerAccess)
                            <li>
                                <a href="{{ url('/lembur') }}"
                                    class="flex items-center p-2 pl-8 text-base font-12 text-white menu-list {{ request()->is('lembur') || request()->is('lembur/*') ? 'side-menu' : '' }}">
                                    - Persetujuan Lembur
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                <li>
                    <button type="button"
                        class="flex items-center p-2 pr-4 menu-list w-full text-base font-12 text-white -lg transition duration-75 group"
                        aria-controls="dropdown-cuti" data-collapse-toggle="dropdown-cuti">
                        <img src="{{ url('icons/admin/material-symbols_holiday-village-rounded.svg') }}"
                            alt="selaras" />
                        <span class="flex-1 ml-3 text-left whitespace-nowrap" sidebar-toggle-item="">Cuti</span>
                        <i class="fa-solid fa-angle-down font-white h-6"></i>
                    </button>
                    <ul id="dropdown-cuti" class="hidden py-2 space-y-2">
                        @if ($managerAccess || $staffAccess || $directorAccess)
                            <li>
                                <a href="{{ url('/pengajuan-cuti') }}"
                                    class="flex items-center p-2 pl-8 text-base font-12 text-white menu-list {{ request()->is('pengajuan-cuti') || request()->is('pengajuan-cuti/*') ? 'side-menu' : '' }}">-
                                    Pengajuan
                                    Cuti
                                </a>
                            </li>
                        @endif
                        @if ($directorAccess || $adminAccess || $managerAccess)
                            <li>
                                <a href="{{ url('/cuti') }}"
                                    class="flex items-center p-2 pl-8 text-base font-12 text-white menu-list {{ request()->is('cuti') || request()->is('cuti/*') ? 'side-menu' : '' }}">-
                                    Persetujuan Cuti
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                @if ($directorAccess || $adminAccess || $managerAccess)
                    <li>
                        <a href="{{ url('/demosi') }}"
                            class="flex items-center p-2 text-base font-12 text-white menu-list {{ request()->is('demosi') || request()->is('demosi/*') ? 'side-menu' : '' }}">
                            <img src="{{ url('icons/admin/Vector(5).svg') }}" alt="selaras" />
                            <span class="flex-1 ml-3 whitespace-nowrap">Demosi/Mutasi/Promosi</span>
                        </a>
                    </li>
                @endif
                <li>
                    <button type="button"
                        class="flex items-center p-2 pr-4 menu-list w-full text-base font-12 text-white -lg transition duration-75 group"
                        aria-controls="dropdown-pinjaman" data-collapse-toggle="dropdown-pinjaman">
                        <img src="{{ url('icons/admin/Vector(6).svg') }}" alt="selaras" />
                        <span class="flex-1 ml-3 text-left whitespace-nowrap" sidebar-toggle-item="">Pinjaman</span>
                        <i class="fa-solid fa-angle-down font-white h-6"></i>
                    </button>
                    <ul id="dropdown-pinjaman" class="hidden py-2 space-y-2">
                        @if ($managerAccess || $staffAccess || $directorAccess)
                            <li>
                                <a href="{{ url('/pinjaman-list') }}"
                                    class="flex items-center p-2 pl-8 text-base font-12 text-white menu-list {{ request()->is('pinjaman-list') || request()->is('pinjaman-list/*') || request()->is('pinjaman/*') ? 'side-menu' : '' }}">
                                    - Pengajuan Pinjaman
                                </a>
                            </li>
                        @endif
                        @if ($directorAccess || $adminAccess || $managerAccess)
                            <li>
                                <a href="{{ url('/pinjaman') }}"
                                    class="flex items-center p-2 pl-8 text-base font-12 text-white menu-list {{ request()->is('pinjaman') ? 'side-menu' : '' }}">
                                    - Persetujuan Pinjaman
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                <li>
                    <a href="{{ url('/feedback') }}"
                        class="flex items-center p-2 text-base font-12 text-white menu-list {{ request()->is('feedback') || request()->is('feedback/*') ? 'side-menu' : '' }}">
                        <img src="{{ url('icons/admin/bi_chat-left-text.svg') }}" alt="selaras" />
                        <span class="flex-1 ml-3 whitespace-nowrap">Kritik dan Saran</span>
                    </a>
                </li>
                <li>
                    <button type="button"
                        class="flex items-center p-2 pr-4 menu-list w-full text-base font-12 text-white -lg transition duration-75 group"
                        aria-controls="dropdown-resign" data-collapse-toggle="dropdown-resign">
                        <img src="{{ url('icons/admin/clarity_license-outline-badged.svg') }}" alt="selaras" />
                        <span class="flex-1 ml-3 text-left whitespace-nowrap" sidebar-toggle-item="">Pengunduran
                            Diri</span>
                        <i class="fa-solid fa-angle-down font-white h-6"></i>
                    </button>
                    <ul id="dropdown-resign" class="hidden py-2 space-y-2">
                        @if ($managerAccess || $staffAccess || $directorAccess)
                            <li>
                                <a href="{{ url('/resign-form') }}"
                                    class="flex items-center p-2 pl-8 text-base font-12 text-white menu-list {{ request()->is('resign-form') ? 'side-menu' : '' }}">
                                    - Pengajuan Resign
                                </a>
                            </li>
                        @endif
                        @if ($managerAccess || $directorAccess || $adminAccess)
                            <li>
                                <a href="{{ url('/resign') }}"
                                    class="flex items-center p-2 pl-8 text-base font-12 text-white menu-list {{ request()->is('resign') || request()->is('resign/*') ? 'side-menu' : '' }}">
                                    - Persetujuan Resign
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                @if ($directorAccess || $adminAccess)
                    <p class="uppercase text-white font-14 pt-4 pb-2">Payroll</p>
                    <li>
                        <a href="{{ url('/slipgaji') }}"
                            class="flex items-center p-2 text-base font-12 text-white menu-list {{ request()->is('slipgaji') || request()->is('slipgaji/*') || request()->is('slipgaji-invoice/*') ? 'side-menu' : '' }}">
                            <img src="{{ url('icons/admin/Vector(7).svg') }}" alt="selaras" />
                            <span class="flex-1 ml-7 whitespace-nowrap">Slip Gaji</span>
                        </a>
                    </li>
                @endif
                {{-- <li>
                    <a href="{{ url('/slipgaji-proses') }}"
                        class="flex items-center p-2 text-base font-12 text-white menu-list ">
                        <img src="{{ url('icons/admin/uim_process.svg') }}" alt="selaras" />
                        <span class="flex-1 ml-3 whitespace-nowrap">Proses Penggajian</span>
                    </a>
                </li> --}}
                @if ($directorAccess || $adminAccess || $managerAccess)
                    <p class="uppercase text-white font-14 pt-4 pb-2">Organisasi</p>
                    <li>
                        <button type="button"
                            class="flex items-center p-2 pr-4 menu-list w-full text-base font-12 text-white -lg transition duration-75 group"
                            aria-controls="dropdown-employee" data-collapse-toggle="dropdown-employee">
                            <img src="{{ url('icons/admin/clarity_employee-group-line.svg') }}" alt="selaras" />
                            <span class="flex-1 ml-3 text-left whitespace-nowrap"
                                sidebar-toggle-item="">Karyawan</span>
                            <i class="fa-solid fa-angle-down font-white h-6"></i>
                        </button>
                        <ul id="dropdown-employee" class="hidden py-2 space-y-2">
                            @if ($directorAccess || $adminAccess || $managerAccess)
                                <li>
                                    <a href="{{ url('/karyawan-list') }}"
                                        class="flex items-center p-2 pl-8 w-full text-base font-12 text-white menu-list {{ request()->is('karyawan-list') ? 'side-menu' : '' }}">-
                                        Daftar Karyawan</a>
                                </li>
                            @endif
                            {{-- <li>
                            <a href="{{ url('/karyawan') }}"
                                class="flex items-center p-2 pl-8 w-full text-base font-12 text-white menu-list">-
                                Pengajuan Karyawan</a>
                        </li> --}}
                            @if ($directorAccess || $adminAccess)
                                <li>
                                    <a href="{{ url('/acc-user') }}"
                                        class="flex items-center p-2 pl-8 w-full text-base font-12 text-white menu-list {{ request()->is('acc-user') ? 'side-menu' : '' }}">-
                                        Persetujuan Karyawan</a>
                                </li>
                                <li>
                                    <a href="{{ url('/karyawan-penilaian') }}"
                                        class="flex items-center p-2 pl-8 w-full text-base font-12 text-white menu-list {{ request()->is('karyawan-penilaian') || request()->is('karyawan-penilaian/*') ? 'side-menu' : '' }}">-
                                        Penilaian Kompetensi Karyawan</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if ($directorAccess || $adminAccess || $managerAccess)
                    <li>
                        <a href="{{ url('/kontrak') }}"
                            class="flex items-center p-2 text-base font-12 text-white menu-list {{ request()->is('kontrak') || request()->is('kontrak/*') ? 'side-menu' : '' }}">
                            <img src="{{ url('icons/admin/clarity_contract-line.svg') }}" alt="selaras" />
                            <span class="flex-1 ml-3 whitespace-nowrap">Kontrak & SPK</span>
                        </a>
                    </li>
                @endif
                @if ($adminAccess)
                    <li>
                        <a href="{{ url('/pengaturan') }}"
                            class="flex items-center p-2 text-base font-12 text-white menu-list {{ request()->is('pengaturan') ? 'side-menu' : '' }}">
                            <img src="{{ url('icons/admin/kontrak.svg') }}" alt="selaras" />
                            <span class="flex-1 ml-3 whitespace-nowrap">Pengaturan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/area') }}"
                            class="flex items-center p-2 text-base font-12 text-white menu-list {{ request()->is('area') ? 'side-menu' : '' }}">
                            <i class="fa-solid fa-map-location-dot font-16"></i>
                            <span class="flex-1 ml-3 whitespace-nowrap">Daftar Area</span>
                        </a>
                    </li>
                @endif
                <li class="pb-3">
                    <a href="{{ url('logout_user') }}"
                        class="flex items-center p-2 pr-4 w-full text-base font-12 -lg text-white menu-list mt-20">
                        <img src="{{ url('icons/admin/Vector(8).svg') }}" alt="selaras" />
                        <span class="flex-1 ml-3 whitespace-nowrap">Log Out</span>
                        <i class="fa-solid fa-angle-right font-white h-6"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="bg-white border-gray-200 py-6 px-3 xl:ml-72" id="navbarMenu">
        <div class="container hidden xl:flex flex-wrap justify-between items-center mx-auto">
            <div class="hidden xl:block">
                {{ date_format(new DateTime('now'), 'l, d F Y') }}
            </div>
            <div class="flex items-center">
                <a href="{{ url('notifikasi') }}" class="hidden xl:inline-block notif-icon"><i
                        class="fa-solid fa-bell font-12"></i></a>
                <span class="w-2 h-2 background-red border-0 mr-5 rounded-full notif-alert"></span>
                <button type="button" class="mr-3 right-0 font-12 font-medium" id="user-menu-button"
                    aria-expanded="false" data-dropdown-toggle="dropdown">
                    <span class="font-dark-2 hidden xl:inline-block">{{ Auth::user()->nama }}</span> <span
                        class="p-3 rounded ml-5 background-blue-green font-blue-green font-17 font-medium">{{ Auth::user()->nama[0] }}</span>
                </button>
                <div class="hidden rounded z-50 my-4 text-base list-none bg-white  divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600"
                    id="dropdown"
                    style="position: absolute; inset: auto auto 0px 0px; margin: 0px; transform: translate3d(1135px, 830.5px, 0px);"
                    data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="top">
                    <ul class="py-1" aria-labelledby="dropdown">
                        <li>
                            <a href="{{ url('/logout_user') }}"
                                class="block py-2 px-4  text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">Log
                                out</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="flex xl:hidden container items-center justify-between">
            <div>
                <button type="button" class="mr-3 right-0 font-12 font-medium" id="user-menu-button"
                    aria-expanded="false" data-dropdown-toggle="dropdown-mobile">
                    <span class="font-dark-2 hidden xl:inline-block">{{ Auth::user()->nama }}</span> <span
                        class="p-3 rounded ml-5 background-blue-green font-blue-green font-17 font-medium">{{ Auth::user()->nama[0] }}</span>
                </button>
                <div class="hidden rounded z-50 my-4 text-base list-none bg-white  divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600"
                    id="dropdown-mobile"
                    style="position: absolute; inset: auto auto 0px 0px; margin: 0px; transform: translate3d(1135px, 830.5px, 0px);"
                    data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="top">
                    <ul class="py-1" aria-labelledby="dropdown-mobile">
                        <li>
                            <a href="{{ url('/logout_user') }}"
                                class="block py-2 px-4  text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">Log
                                out</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div>
                <a href="{{ url('notifikasi') }}" class="mr-5 xl:hidden"><i
                        class="fa-solid fa-bell font-12"></i></a>
                <button class="xl:hidden" onclick="collapseSidebar('open');">Menu</button>
            </div>
        </div>
    </div>
    <div class="xl:ml-72">
        <div class="bg-white mt-0.5">
            <div class="flex flex-wrap p-5 justify-between items-center mx-auto">
                @yield('top-navbar-left')
                @yield('top-navbar-right')
            </div>
        </div>
        <main class="p-8">@yield('content')</main>
    </div>

    <div id="success-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-8">
                    <p class="font-18 font-dark font-semibold" align="center" id="sessionSuccessMessage"></p>
                    <p class="font-16 font-gray font-normal mb-10 mt-2" align="center">Silakan tunggu 1x24 jam setelah
                        Anda mengajukan permintaan Anda.</p>
                    <button type="button"
                        class="font-green border-green bg-white font-semibold font-14 rounded-lg py-3 px-5 w-full"
                        onclick="successModal.hide();">Kembali</button>
                </div>
            </div>
        </div>
    </div>

    <div id="failure-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="p-8">
                    <p class="font-18 font-dark font-semibold" align="center" id="sessionFailureMessage"></p>
                    <p class="font-16 font-gray font-normal mb-10 mt-2" align="center">Silakan tunggu 1x24 jam setelah
                        Anda mengajukan permintaan Anda.</p>
                    <button type="button"
                        class="font-orange-2 border-orange bg-white font-semibold font-14 rounded-lg py-3 px-5 w-full"
                        onclick="failureModal.hide();">Kembali</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.36/dist/sweetalert2.all.min.js"
        integrity="sha256-ePAElZxhPHDt/wgB7TLRk+gksXM9c5CxXjED2GYTxAg=" crossorigin="anonymous"></script>
    <script>
        @if (\Session::get('success-submit') != null)
            const successEl = document.getElementById('success-modal');
            const successModal = new Modal(successEl);
            $('#sessionSuccessMessage').text("{{ \Session::get('success-submit') }}");
            successModal.show();
        @endif
        @if (\Session::get('failure-submit') != null)
            const failureEl = document.getElementById('failure-modal');
            const failureModal = new Modal(failureEl);
            $('#sessionFailureMessage').text("{{ \Session::get('failure-submit') }}");
            failureModal.show();
        @endif

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        $.ajax({
            type: 'GET',
            url: "{{ url('total_notifikasi') }}",
            success: function(data) {
                if (data == 0) {
                    $('.notif-alert').remove();
                    $('.notif-icon').addClass('mr-5');
                }
            }
        });

        function removeAction(url, title) {
            Swal.fire({
                title: 'Hapus ' + title,
                text: 'Apakah anda yakin ingin Menghapus ' + title + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#CC291A',
                cancelButtonColor: '#246DDE',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Tidak'
            }).then((result) => {
                if (result.isConfirmed) {
                    location.href = url;
                }
            });
        }
    </script>
    @stack('scripts')
</body>

</html>
