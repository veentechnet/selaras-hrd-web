@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Feedback
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Saran & Kritik</p>
        <form action="{{ url('ajukan-feedback') }}" method="post">
            @csrf
            <div class="mb-6">
                <label for="ditujukan_untuk" class="font-13 font-medium font-dark-2 block mb-3">Ditujukan Untuk <span
                        class="text-red-500">*</span></label>
                <input type="text" id="ditujukan_untuk" name="ditujukan_untuk"
                    class="bg-white border border-gray-300 rounded-lg font-14 w-full" placeholder="Masukkan Ditujukan Untuk"
                    required />
                {{-- <select id="ditujukan_untuk" name="ditujukan_untuk"
                    class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo" required>
                    <option value="" selected disabled>Pilih Ditujukan Untuk</option>
                    @foreach ($users as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @endforeach
                </select> --}}
            </div>
            <div class="mb-6">
                <label for="kritik" class="font-13 font-medium font-dark-2 block mb-2">Kritik <span
                        class="text-red-500">*</span></label>
                <textarea id="kritik" name="kritik" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Kritik" required></textarea>
            </div>
            <div class="mb-6">
                <label for="saran" class="font-13 font-medium font-dark-2 block mb-2">Saran <span
                        class="text-red-500">*</span></label>
                <textarea id="saran" name="saran" rows="4" class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                    placeholder="Masukkan Saran" required></textarea>
            </div>
            <div class="flex justify-end flex-wrap mt-10">
                <button type="button"
                    class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2">Kembali</button>
                <button type="submit"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Kirim</button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            $('.select-combo').select2();
        </script>
    @endpush
@endsection
