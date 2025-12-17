@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Dashboard <span class="font-gray-4 font-normal"><span class="mx-3">|</span> Karir</span>
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <div class="flex flex-wrap justify-between items-center mx-auto">
            <div>
                <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Karir</p>
                <p class="font-16 font-gray font-medium">Terdapat <span
                        class="font-semibold font-blue-2">{{ count($careers) }}
                        Karir</span></p>
            </div>
            <a href="{{ url('job/form') }}"
                class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Tambah</a>
        </div>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">NAMA</th>
                        <th scope="col">Job Desc.</th>
                        <th scope="col">Job Req.</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($careers as $id => $item)
                        <tr>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->job_desc }}</td>
                            <td>{{ $item->job_rec }}</td>
                            <td class="flex flex-wrap space-x-2">
                                <a href="{{ url('job-qrcode/'.$item->id) }}"
                                    class="text-white background-forest-1 font-semibold font-14 rounded-lg py-3 px-5">QR Code</a>
                                <a href="{{ url('job-edit/'.$item->id) }}"
                                    class="text-white background-blue font-semibold font-14 rounded-lg py-3 px-5">Edit</a>
                                <a href="{{ url('job-remove/' . $item->id) }}"
                                    class="text-white background-red font-semibold font-14 rounded-lg py-3 px-5"
                                    onclick="return confirm('Anda Yakin Hapus Karir?');">Hapus</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            $(function() {
                $('#table').DataTable({
                    fixedColumns: true,
                    'aaSorting': [],
                });

                $('#dropdown-hiring').removeClass('hidden');
            });
        </script>
    @endpush
@endsection
