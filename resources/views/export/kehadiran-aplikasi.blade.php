<html>
<table class="w-full" id="table">
    <thead class="uppercase font-gray font-14">
        <tr>
            <th scope="col">Karyawan</th>
            <th scope="col">hari kerja</th>
            <th scope="col">telat</th>
            <th scope="col">early</th>
            <th scope="col">lembur</th>
            <th scope="col">kategori</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($dataUsers as $user)
            @if ($user['hari_kerja'] == 0)
                @continue
            @endif
            <tr>
                <td>{{ $user['nama'] }} <br /> <span class="font-gray font-14 font-medium">{{ $user['jabatan'] }}</span>
                </td>
                <td>{{ $user['hari_kerja'] }} Hari</td>
                <td>{{ $user['telat'] }} Hari</td>
                <td>{{ $user['early'] }} Hari</td>
                <td>{{ $user['lembur'] }} Hari</td>
                <td>
                    @switch($user['kategori'])
                        @case('baik')
                            <span
                                class="background-purple-low-3 p-3 rounded-lg font-purple-2 font-12 font-medium block text-center">
                                Baik</span>
                        @break

                        @case('kurang')
                            <span class="background-red-2 p-3 rounded-lg font-red font-12 font-medium block text-center">
                                Kurang</span>
                        @break

                        @case('cukup')
                            <span
                                class="background-orange-low p-3 rounded-lg font-orange-3 font-12 font-medium block text-center">
                                Dibatalkan</span>
                        @break

                        @case('sangat_baik')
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
