@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Area
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Area</p>
            </div>
            <button type="button" class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5"
                data-modal-toggle="form-modal">Tambah</button>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">NAMA</th>
                        <th scope="col">Alamat</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($areas as $id => $item)
                        <tr>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td class="flex flex-wrap space-x-2">
                                <button type="button"
                                    class="text-white background-blue font-semibold font-14 rounded-lg py-3 px-5"
                                    data-modal-toggle="form-modal-edit{{ $id }}">Edit</button>
                                <a href="{{ url('remove-area/' . $item->id) }}"
                                    class="text-white background-red font-semibold font-14 rounded-lg py-3 px-5"
                                    onclick="return confirm('Anda Yakin Hapus Area?');">Hapus</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="form-modal" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-3xl h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-toggle="form-modal">
                    <i class="fa-solid fa-xmark font-20 font-dark-2"></i>
                </button>
                <div class="p-5">
                    <p class="font-18 font-dark-4 font-semibold">Form Tambah Area</p>
                    <hr class="my-5" />
                    <form action="{{ url('ajukan-area') }}" method="post">
                        @csrf
                        <div class="mb-6">
                            <label for="nama" class="font-13 font-medium font-dark-2 block mb-2">Nama <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="nama" name="nama"
                                class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                placeholder="Masukkan Nama" required />
                        </div>
                        <div class="mb-6">
                            <label for="alamat" class="font-13 font-medium font-dark-2 block mb-2">Alamat <span
                                    class="text-red-500">*</span></label>
                            <textarea id="alamat" name="alamat" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                placeholder="Masukkan Alamat" required></textarea>
                        </div>
                        <button type="submit"
                            class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5 w-full mt-6">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @foreach ($areas as $i => $item)
        <div id="form-modal-edit{{ $i }}" tabindex="-1"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-3xl h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <button type="button"
                        class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                        data-modal-toggle="form-modal-edit{{ $i }}">
                        <i class="fa-solid fa-xmark font-20 font-dark-2"></i>
                    </button>
                    <div class="p-5">
                        <p class="font-18 font-dark-4 font-semibold">Form Tambah Area</p>
                        <hr class="my-5" />
                        <form action="{{ url('edit-area/' . $item->id) }}" method="post">
                            @csrf
                            <div class="mb-6">
                                <label for="nama" class="font-13 font-medium font-dark-2 block mb-2">Nama <span
                                        class="text-red-500">*</span></label>
                                <input type="text" id="nama" name="nama" value="{{ $item->nama }}"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Nama" required />
                            </div>
                            <div class="mb-6">
                                <label for="alamat" class="font-13 font-medium font-dark-2 block mb-2">Alamat <span
                                        class="text-red-500">*</span></label>
                                <textarea id="alamat" name="alamat" rows="4"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Alamat" required>{{ $item->alamat }}</textarea>
                            </div>
                            <div class="mb-6">
                                <label for="lang" class="font-13 font-medium font-dark-2 block mb-2">Lang</label>
                                <input type="text" id="lang" name="lang" value="{{ $item->lang }}"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Lang" />
                            </div>
                            <div class="mb-6">
                                <label for="lat" class="font-13 font-medium font-dark-2 block mb-2">Lat</label>
                                <input type="text" id="lat" name="lat" value="{{ $item->lat }}"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                                    placeholder="Masukkan Lat" />
                            </div>
                            <button type="submit"
                                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5 w-full mt-6">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @push('scripts')
        <script>
            $(function() {
                $('#table').DataTable({
                    fixedColumns: true,
                    'aaSorting': [],
                });
            });
        </script>
    @endpush
@endsection
