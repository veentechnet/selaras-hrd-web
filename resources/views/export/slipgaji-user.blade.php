<html>
<table class="w-full" id="table">
    <thead class="uppercase font-gray font-14">
        <tr>
            <th scope="col">Karyawan</th>
            <th scope="col">Tanggal Gajian</th>
            <th scope="col">Total Gaji</th>
            <th scope="col">status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($salaries as $izin)
            <tr>
                <td>{{ $izin->user->nama }} <br /> <span
                        class="font-gray font-14 font-medium">{{ $izin->user->jabatan->nama }}</span></td>
                <td>{{ date_format(new DateTime($izin->tgl_gajian), 'l, d F Y') }}</td>
                <td>Rp {{ number_format($izin->total_gaji, 2, ',', '.') }}</td>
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
        @endforeach
    </tbody>
</table>

</html>
