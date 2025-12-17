<html>
<table id="table">
    <thead>
        <tr>
            <th scope="col"><b>Karyawan</b></th>
            <th scope="col"><b>Kehadiran</b></th>
            @for ($i = 1; $i <= $banyak_hari; $i++)
                @if($i > 9)
                    <th scope="col"><b>Presensi Masuk {{ $i }} {{$bulan_tahun}}</b></th>
                    <th scope="col"><b>Presensi Keluar {{ $i }} {{$bulan_tahun}}</b></th>
                @else
                    <th scope="col"><b>Presensi Masuk 0{{ $i }} {{$bulan_tahun}}</b></th>
                    <th scope="col"><b>Presensi Keluar 0{{ $i }} {{$bulan_tahun}}</b></th>
                @endif  
            @endfor
        </tr>
    </thead>
    <tbody>
         @for ($iy = 0; $iy < $banyak_user; $iy++)
                @if ($position != 'all' && $position != $user[$iy]->jabatan->nama)
                    @continue
                @endif
                <tr>
                    <td>{{ $user[$iy]['nama'] }} <br /> <span>{{ $user[$iy]->jabatan->nama }}</span> <br /> <span>{{ $user[$iy]['email'] }}</span></td>
                    <td>{{ $bulan_tahun }} <br /> <span>Shift Regular</span></td>
                    @for ($i = 1; $i <= $banyak_hari; $i++)
                        @if ($user[$iy]['detail_count'] == 0)
                                    <td></td>
                                    <td></td> 
                        @endif
                        @for ($ij = 0; $ij < $user[$iy]['detail_count']; $ij++)
                            @if($i > 9)
                                @if((string) $i == date_format($user[$iy]['detail'][$ij]->clock_in, 'd'))
                                        <td>
                                            @isset($user[$iy]['detail'][$ij]->clock_in)
                                                {{ date_format($user[$iy]['detail'][$ij]->clock_in, 'H:i:s') }} WIB <br />
                                                <span>{{$user[$iy]['detail'][$ij]->lokasi_alamat_in }}</span>
                                            @endisset
                                        </td>
                                        <td>
                                            @isset($user[$iy]['detail'][$ij]->clock_out)
                                                {{ date_format($user[$iy]['detail'][$ij]->clock_out, 'H:i:s') }} WIB <br />
                                                <span>{{ $user[$iy]['detail'][$ij]->lokasi_alamat_out }}</span>
                                            @endisset
                                        </td>
                                        @break
                                @elseif($ij == $user[$iy]['detail_count']-1)
                                    <td></td>
                                    <td></td> 
                                @endif
                            @else
                                @if('0'.((string) $i) == date_format($user[$iy]['detail'][$ij]->clock_in, 'd'))
                                        <td>
                                            @isset($user[$iy]['detail'][$ij]->clock_in)
                                                {{ date_format($user[$iy]['detail'][$ij]->clock_in, 'H:i:s') }} WIB <br />
                                                <span>{{$user[$iy]['detail'][$ij]->lokasi_alamat_in }}</span>
                                            @endisset
                                        </td>
                                        <td>
                                            @isset($user[$iy]['detail'][$ij]->clock_out)
                                                {{ date_format($user[$iy]['detail'][$ij]->clock_out, 'H:i:s') }} WIB <br />
                                                <span>{{ $user[$iy]['detail'][$ij]->lokasi_alamat_out }}</span>
                                            @endisset
                                        </td>
                                        @break
                                @elseif($ij == $user[$iy]['detail_count']-1)
                                    <td></td>
                                    <td></td> 
                                @endif
                            @endif
                        @endfor
                    @endfor
                </tr>
         @endfor
    </tbody>
</table>

</html>
