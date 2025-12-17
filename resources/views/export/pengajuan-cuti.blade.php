<html>
    <table class="w-full" id="table">
        <thead class="uppercase font-gray font-14">
            <tr>
                <th colspan="7" align="right">FHR-17b Pengajuan Cuti</th>
            </tr>
            <tr></tr>
            <tr>
                <th scope="col">Karyawan</th>
                <th scope="col">Tanggal Permintaan</th>
                <th scope="col">tanggal cuti</th>
                <th scope="col">Tipe cuti</th>
                <th scope="col">digantikan oleh</th>
                <th scope="col">Catatan</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            @php($totalCuti = 0)
            @foreach ($leave as $izin)
                @if ($category != 'all' && str_replace('~', ' ', $category) != $izin->category->nama)
                    @continue
                @endif
                <tr>
                    <td>{{ $izin->user->nama }} <br /> <span
                        class="font-gray font-14 font-medium">{{ $izin->user->jabatan->nama }}</span></td>
                    <td>{{ date_format(new DateTime($izin->created_at), 'l, d F Y') }}</td>
                    <td>{{ date_format(new DateTime($izin->tanggal_mulai), 'l, d F Y') }} - {{ date_format((new DateTime($izin->tanggal_mulai))->modify('+'.$izin->lama_cuti.' day'), 'l, d F Y') }}</td>
                    <td>{{ $izin->category->nama }}</td>
                    <td>
                        @isset($izin->replace->nama)
                            {{ $izin->replace->nama }}
                        @else
                            -
                        @endisset
                    </td>
                    <td>{{ $izin->catatan }}</td>
                    <td>
                        @switch($izin->status)
                            @case(0)
                                <span class="background-purple-low-3 p-3 rounded-lg font-purple-2 font-12 font-medium">
                                    Pending</span>
                            @break

                            @case(1)
                                <span class="background-forest-5 p-3 rounded-lg font-forest-2 font-12 font-medium">
                                    Tidak Disetujui</span>
                            @break

                            @case(2)
                                <span class="background-red-2 p-3 rounded-lg font-red font-12 font-medium">
                                    Dibatalkan</span>
                            @break

                            @case(3)
                                <span class="background-orange-low p-3 rounded-lg font-orange-3 font-12 font-medium">
                                    Disetujui</span>
                            @break

                            @default
                        @endswitch
                    </td>
                </tr>
                @php($totalCuti++)
            @endforeach
        </tbody>
    </table>
</html>