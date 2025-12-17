<html>
<table class="w-full" id="table">
    <thead class="uppercase font-gray font-14">
        <tr>
            <th scope="col">Karyawan</th>
            <th scope="col">tanggal Permintaan</th>
            <th scope="col">Tanggal izin</th>
            <th scope="col">Alasan</th>
            <th scope="col">status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($permission as $izin)
            @if ($category != 'all' && str_replace('~', ' ', $category) != $izin->category->nama)
                @continue
            @endif
            <tr>
                <td>{{ $izin->user->nama }} <br /> <span
                        class="font-gray font-14 font-medium">{{ $izin->user->jabatan->nama }}</span></td>
                <td>{{ date_format(new DateTime($izin->created_at), 'l, d F Y') }}</td>
                <td>{{ date_format(new DateTime($izin->tgl_mulai), 'l, d F Y') }} <br /><span
                        class="font-gray font-14 font-medium">{{ $izin->lama_izin }} Hari</span></td>
                <td>{{ $izin->alasan_izin }}</td>
                <td>
                    @switch($izin->status_izin)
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
        @endforeach
    </tbody>
</table>

</html>
