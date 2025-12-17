<html>
<table class="w-full" id="table">
    <thead class="uppercase font-gray font-14">
        <tr>
            <th scope="col">Karyawan</th>
            <th scope="col">tanggal kehadiran</th>
            <th scope="col">Presensi masuk</th>
            <th scope="col">Presensi keluar</th>
            <th scope="col">KATEGORI</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($presence as $absen)
            <tr>
                <td>{{ $userData->nama }}<br/>{{ $userData->jabatan->nama }}</td>
                <td>{{ date_format(new DateTime($absen->created_at), 'l, d F Y') }}</td>
                <td>
                    @isset($absen->clock_in)
                        {{ date_format($absen->clock_in, 'H:i:s') }} WIB <br />
                        <span class="font-gray font-14 font-medium">{{ $absen->lokasi_alamat_in }}</span>
                    @else
                        -- : --
                    @endisset
                </td>
                <td>
                    @isset($absen->clock_out)
                        {{ date_format($absen->clock_out, 'H:i:s') }} WIB <br />
                        <span class="font-gray font-14 font-medium">{{ $absen->lokasi_alamat_in }}</span>
                    @else
                        -- : --
                    @endisset
                </td>
                <td>
                    @switch($absen->kategori)
                        @case('Baik')
                            <span
                                class="background-purple-low-3 p-3 rounded-lg font-purple-2 font-12 font-medium block text-center">
                                Baik</span>
                        @break

                        @case('Kurang')
                            <span class="background-red-2 p-3 rounded-lg font-red font-12 font-medium block text-center">
                                Kurang</span>
                        @break

                        @case('Cukup')
                            <span
                                class="background-orange-low p-3 rounded-lg font-orange-3 font-12 font-medium block text-center">
                                Cukup</span>
                        @break

                        @case('Sangat Baik')
                            <span
                                class="background-forest-5 p-3 rounded-lg font-forest-2 font-12 font-medium block text-center">
                                Sangat Baik</span>
                        @break

                        @default
                    @endswitch
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</html>
