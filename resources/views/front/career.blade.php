@extends('app')
@section('content')
    @include('front.topbar')
    <div class="h-screen bg-white py-5 px-10 xl:py-20 xl:px-40">
        <div class="flex flex-wrap justify-between items-center">
            <div>
                <p class="xl:text-4xl font-dark-2 font-semibold">Kami Mempekerjakan!</p>
                <p class="xl:text-2xl font-gray-2 font-medium mt-2">Ayo bekerja bersama kami!</p>
                {{-- <form action="" method="post">
                    <div class="mt-20">
                        <div class="relative">
                            <div class="flex absolute inset-y-0 right-0 items-center pr-4 pointer-events-none">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </div>
                            <input type="search" id="default-search"
                                class="bg-white border border-gray-300 rounded-lg font-14 w-full pr-10"
                                placeholder="Temukan Peran Anda">
                        </div>
                    </div>
                    <p class="font-13 font-medium font-dark-2 my-8">OR</p>
                    <div class="mb-6">
                        <label for="departemen" class="font-13 font-medium font-dark-2 block mb-3">Departemen</label>
                        <select id="departemen"
                            class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                            <option selected>Pilih Departemen</option>
                            <option value="Juli">Pin</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label for="lokasi" class="font-13 font-medium font-dark-2 block mb-3">Lokasi</label>
                        <select id="lokasi"
                            class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo">
                            <option selected>Pilih Lokasi</option>
                            <option value="Juli">Pin</option>
                        </select>
                    </div>
                    <button type="submit"
                        class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Temukan</button>
                </form> --}}
            </div>
            <img src="{{ url('images/image 3.png') }}" class="mt-5 xl:mt-0" width="300px" alt="Selaras Husada" />
        </div>
        <hr class="my-10" />
        {{-- <p class="font-24 font-blue font-semibold">Operasi Penjualan & Produk</p> --}}
        <div class="grid xl:grid-cols-4 xl:gap-7 mt-6">
            @foreach ($careers as $item)
                <div class="w-full rounded-xl border-0 p-5 bg-white shadow-lg mb-6">
                    {{-- <p class="font-12 font-gray font-semibold">DESIGN</p> --}}
                    <p class="font-16 font-dark-2 font-semibold mt-1 mb-5">{{ $item->nama }}</p>
                    {{-- <p class="font-12 font-dark-2 font-medium mt-6">Operasi Penjualan & Produk</p>
                <p class="font-12 font-dark-2 font-medium mt-2 mb-6">Surabaya</p> --}}
                    <div class="flex flex-wrap justify-between items-center">
                        <p class="font-12 font-gray font-normal">{{ $item->area->nama }}</p>
                        <p class="font-12 font-gray font-normal">{{ $item->jenis->nama }}</p>
                    </div>
                    <hr class="my-4" />
                    <div class="flex flex-wrap justify-between items-center">
                        <a href="{{ url('career/daftar') }}" class="font-12 font-blue font-normal">Daftar</a>
                        <a href="{{ url('career/detail/'.$item->id) }}" class="font-12 font-dark-2 font-normal">See Details <i
                                class="fa-solid fa-chevron-right ml-2"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
