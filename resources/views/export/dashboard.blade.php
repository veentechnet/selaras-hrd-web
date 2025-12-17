<html>
<tbody>
    <tr>
        <td>Shift Regular</td>
        <td>{{ date_format(new DateTime('now'), 'l, d F Y') }}</td>
    </tr>
    <tr></tr>
    <tr>
        <td>Jam Masuk</td>
        <td>
            @isset($shift->clock_in)
                {{ date_format($shift->clock_in, 'H:i:s') }}
            @else
                -- : --
            @endisset
        </td>
    </tr>
    <tr>
        <td>Jam Keluar</td>
        <td>
            @isset($shift->clock_out)
                {{ date_format($shift->clock_out, 'H:i:s') }}
            @else
                -- : --
            @endisset
        </td>
    </tr>
    <tr></tr>
    <tr>
        <td>Bulan</td>
        <td>{{ date('F', strtotime(date('Y') . $month . date('d'))) }}</td>
    </tr>
    <tr></tr>
    <tr>
        <td>Sangat Baik</td>
        <td>{{ $dataPersen['sangat_baik'] }}%</td>
    </tr>
    <tr>
        <td>Baik</td>
        <td>{{ $dataPersen['baik'] }}%</td>
    </tr>
    <tr>
        <td>Cukup</td>
        <td>{{ $dataPersen['cukup'] }}%</td>
    </tr>
    <tr>
        <td>Kurang</td>
        <td>{{ $dataPersen['kurang'] }}%</td>
    </tr>
</tbody>

</html>
