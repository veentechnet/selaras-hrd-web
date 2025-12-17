@extends('app')
@section('content')
    <div class="grid xl:grid-cols-2 gap-0 h-screen">
        <div class="background-green-3 hidden xl:flex items-center justify-center">
            <img src="{{ url('images/Welcome.svg') }}" alt="selaras" class="hidden xl:block p-10" />
        </div>
        <div class="background-green-2 py-5 px-7 xl:py-16 xl:px-32">
            <img src="{{ url('images/LOGO SH NEW PUTIH 3.png') }}" class="mx-auto block" alt="selaras" />
            <p class="font-36 font-dark font-semibold my-10 text-center">Register</p>
            @if ($errors->any())
                <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800"
                    role="alert">
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif
            <form action="{{ url('/register_user') }}" method="post">
                @csrf
                <div class="mb-6">
                    <label for="name" class="font-13 font-medium font-dark-2 block mb-3">Nama Pengguna <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name"
                        class="bg-white border-0 border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Nama Pengguna" value="{{ old('name') }}" maxlength="255" required />
                </div>
                <div class="mb-6">
                    <label for="divisi" class="font-13 font-medium font-dark-2 block mb-3">Divisi <span
                            class="text-red-500">*</span></label>
                    <select id="divisi" name="divisi"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                        required>
                        <option value="" @if (!old('divisi')) selected @endif disabled>Pilih Divisi
                        </option>
                        @foreach ($divisions as $division)
                            <option value="{{ $division->id }}" @if (old('divisi') == $division->id) selected @endif>
                                {{ $division->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="jabatan" class="font-13 font-medium font-dark-2 block mb-3">Jabatan <span
                            class="text-red-500">*</span></label>
                    <select id="jabatan" name="jabatan"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo"
                        required>
                        <option value="" @if (!old('jabatan')) selected @endif disabled>Pilih Jabatan
                        </option>
                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}" @if (old('jabatan') == $position->id) selected @endif>
                                {{ $position->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="email" class="font-13 font-medium font-dark-2 block mb-3">Email <span
                            class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email"
                        class="bg-white border-0 border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Email"
                        value="{{ old('email') }}" maxlength="255" required />
                </div>
                <div class="mb-8">
                    <label for="password" class="font-13 font-medium font-dark-2 block mb-3">Password <span
                            class="text-red-500">*</span></label>
                    <input type="password" id="password" name="password"
                        class="bg-white border-0 border-gray-300 rounded-lg font-14 w-full" maxlength="255"
                        placeholder="Masukkan Password" required />
                </div>
                <div class="mb-8">
                    <label for="password_confirm" class="font-13 font-medium font-dark-2 block mb-3">Konfirmasi Password
                        <span class="text-red-500">*</span></label>
                    <input type="password" id="password_confirm" name="password_confirmation"
                        class="bg-white border-0 border-gray-300 rounded-lg font-14 w-full"
                        placeholder="Masukkan Konfirmasi Password" maxlength="255" required />
                </div>
                <button type="submit"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5 w-full">Register</button>
            </form>
            <p class="mt-10" align="center" class="font-14 font-normal font-dark-2 mt-10">Sudah punya Akun? <a
                    href="{{ url('/') }}" class="font-14 font-normal font-forest-2">Login</a></p>
        </div>
    </div>
@endsection
