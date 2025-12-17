@extends('app')
@section('content')
    <div class="grid xl:grid-cols-2 gap-0 h-screen">
        <div class="background-green-3 hidden xl:flex items-center justify-center">
            <img src="{{ url('images/Welcome.svg') }}" alt="selaras" class="hidden xl:block p-10" />
        </div>
        <div class="background-green-2 py-5 px-7 xl:py-16 xl:px-32">
            <img src="{{ url('images/LOGO SH NEW PUTIH 3.png') }}" class="mx-auto block" alt="selaras" />
            <p class="font-36 font-dark font-semibold text-center mt-10">
                Selamat Datang!
            </p>
            @if (\Session::get('success-register') != null)
                <p class="font-14 font-dark-2 font-semibold mt-20 mb-10">{{ \Session::get('success-register') }}</p>
            @endif
            <p class="font-24 font-dark font-semibold mt-20 mb-10">Login</p>
            @if ($errors->any())
                <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800"
                    role="alert">
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif
            <form action="{{ url('/login_user') }}" method="post">
                @csrf
                <div class="mb-6">
                    <label for="email" class="font-13 font-medium font-dark-2 block mb-3">Email <span
                            class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email"
                        class="bg-white border-0 border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Email"
                        value="{{ old('email') }}" required />
                </div>
                <div class="mb-8">
                    <label for="password" class="font-13 font-medium font-dark-2 block mb-3">Password <span
                            class="text-red-500">*</span></label>
                    <input type="password" id="password" name="password"
                        class="bg-white border-0 border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Password"
                        required />
                </div>
                <button type="submit"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5 w-full">Login</button>
            </form>
            <p class="mt-10" align="center" class="font-14 font-normal font-dark-2 mt-10">Belum punya Akun? <a
                    href="{{ url('register') }}" class="font-14 font-normal font-forest-2">Register</a></p>
        </div>
    </div>
@endsection
