<html>
<table class="w-full" id="table">
    <thead class="uppercase font-gray font-14">
        <tr>
            <th scope="col">subject</th>
            <th scope="col">kritik</th>
            <th scope="col">Saran</th>
            <th scope="col">Ditujukan Kepada</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($feedback as $item)
            <tr>
                <td>{{ $item->user->nama }} <br /> <span
                        class="font-gray font-14 font-medium">{{ $item->user->jabatan->nama }}</span></td>
                <td>{{ $item->kritik }}</td>
                <td>{{ $item->saran }}</td>
                <td>@isset($item->addressed->nama) {{ $item->addressed->nama }} @else - @endisset</td>
            </tr>
        @endforeach
    </tbody>
</table>

</html>
