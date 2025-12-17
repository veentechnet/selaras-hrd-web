@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Notifikasi
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-3">Daftar Notifikasi</p>
        <p class="font-16 font-gray font-medium">Terdapat <span class="font-semibold font-blue-2">{{ count($notif) }}
                Notifikasi</span></p>
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Pengirim</th>
                        <th scope="col">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($notif as $index => $item)
                        <tr @if ($item->read == 0) class="side-menu rounded-lg cursor-pointer list-notif-{{ $index }}" onclick="readNotif('{{ $index }}', '{{ $item->read }}', '{{ $item->id }}')" @endif
                            data-modal-toggle="detail-modal{{ $index }}">
                            <td>{{ $item->user->nama??'' }} <br /> <span
                                    class="font-14 font-medium">{{ $item->user->jabatan->nama??'' }}</span></td>
                            <td>{{ $item->keterangan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($notif as $index => $item)
        <div id="detail-modal{{ $index }}" tabindex="-1"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-3xl h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="p-5">
                        <p class="font-18 font-dark-4 font-semibold text-center">Detail Notifikasi</p>
                        <hr class="my-5" />
                        <p class="font-14 font-dark-4 font-normal">Pengirim: {{ $item->user->nama??'' }} -
                            {{ $item->user->jabatan->nama??'' }}</p>
                        <p class="font-14 font-dark-4 font-normal mt-5">{{ $item->keterangan }}</p>
                        <hr class="my-5" />
                        <button type="button"
                            class="font-green border-green bg-white font-semibold font-14 rounded-lg py-3 px-5 mr-2 w-full"
                            data-modal-toggle="detail-modal{{ $index }}">Kembali</button>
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
                    "aaSorting": [],
                });
            });

            function readNotif(index, read, id) {
                if (read == 0) {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });

                    $.ajax({
                        type: 'GET',
                        url: "{{ url('read_notifikasi') }}/" + id,
                        success: function(data) {
                            $('.list-notif-' + index).removeClass('side-menu');
                        }
                    });
                }
            }
        </script>
    @endpush
@endsection
