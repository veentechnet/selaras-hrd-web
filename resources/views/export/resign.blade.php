<html>
<table class="w-full" id="table">
    <thead class="uppercase font-gray font-14">
        <tr>
            <th colspan="5" align="right">FHR-18a Pengunduran Diri</th>
        </tr>
        <tr></tr>
        <tr>
            <th scope="col">Nama</th>
            <th scope="col">Tanggal</th>
            <th scope="col">Alasan</th>
            <th scope="col">Fasilitas Dikembalikan</th>
            <th scope="col">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($resign as $index => $item)
            <tr>
                <td>{{ $item->user->nama }} <br /> <span
                        class="font-gray font-14 font-medium">{{ $item->user->jabatan->nama }}</span></td>
                <td>{{ date_format(new DateTime($item->tgl), 'l, d F Y') }}</td>
                <td>{{ $item->alasan }}</td>
                <td>{{ $item->fasilitas_dikembalikan }}</td>
                <td>
                    @switch($item->status)
                        @case(0)
                            <span
                                class="background-purple-low-3 p-3 rounded-lg font-purple-2 font-12 font-medium block text-center">
                                Pending</span>
                        @break

                        @case(1)
                            <span class="background-red-2 p-3 rounded-lg font-red font-12 font-medium block text-center">
                                Tidak Disetujui</span>
                        @break

                        @case(2)
                            <span
                                class="background-orange-low p-3 rounded-lg font-orange-3 font-12 font-medium block text-center">
                                Dibatalkan</span>
                        @break

                        @case(3)
                            <span
                                class="background-forest-5 p-3 rounded-lg font-forest-2 font-12 font-medium block text-center">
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
