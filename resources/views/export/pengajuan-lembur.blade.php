<html>
<table class="w-full" id="table">
    <thead class="uppercase font-gray font-14">
        <tr>
            <th scope="col"><b>Karyawan</b></th>
            <th scope="col"><b>Tanggal Permintaan</b></th>
            <th scope="col"><b>Tanggal Lembur</b></th>
            <th scope="col"><b>Penanggung Jawab</b></th>
            <th scope="col"><b>Catatan</b></th>
            <th scope="col"><b>Status</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($overtime as $lembur)
            @if ($position != 'all' && $position != $lembur->user->jabatan->nama)
                @continue
            @endif
            <tr>
                <td>{{ $lembur->user->nama }} <br /> <span>{{ $lembur->user->jabatan->nama }}</span></td>
                <td>{{ date_format(new DateTime($lembur->created_at), 'l, d F Y') }}</td>
                <td>{{ date_format(new DateTime($lembur->tgl), 'l, d F Y') }} <br/>{{ $lembur->jam_mulai }} WIB - {{ $lembur->jam_akhir }} WIB</td>
                <td>@isset($lembur->responsible->nama) {{ $lembur->responsible->nama }} @else - @endisset</td>
                <td>{{ $lembur->catatan }}</td>
                <td>
                    @switch($lembur->status)
                        @case(0)
                            <span>
                                Pending</span>
                        @break

                        @case(1)
                            <span>
                                Tidak Disetujui</span>
                        @break

                        @case(2)
                            <span>
                                Dibatalkan</span>
                        @break

                        @case(3)
                            <span>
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
