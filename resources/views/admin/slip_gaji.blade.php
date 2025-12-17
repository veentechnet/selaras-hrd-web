<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>{{ date('Y-m-d') }}</title>
    <!-- <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8"> -->
    <link href="{{ url('/css/app.css') }}" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style media="screen">
      body, html{
        margin: 0;
        padding: 0;
        width: 100%;
        height: 100%;
      }
      .baris::after{
        clear:both;
      }
      .baris::after, .baris::before{
        display: table;
        content: " ";
      }
      .titik-dua{
        padding-left: 10px;
        padding-right: 5px;
      }
      .garis-bawah{
        border-bottom: 1px solid black;
        padding-bottom: 5px;
        margin-bottom: 5px;
      }
      .kanan{
        margin-left: auto;
      }
      .sepertiga{
        width: 33.33333%;
        float: left;
      }
      .text-kanan{
        text-align: right;
      }
      .text-tengah{
        text-align: center;
      }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="baris" style="height:25px;"></div>
      <div class="baris" style="padding-left:15px;">
        <img class="logo" src="{{ url('images/LOGO SH NEW PUTIH 3.png') }}" alt="" />
        <!-- <h2><strong>ISS</strong></h2> -->
      </div>
      <div class="baris" style="padding-left:15px;padding-right:15px;">
        <div class="sepertiga">
          <div class="baris">Selaras Husada</div>
          <div class="baris">Jl. Menur Pumpungan No.82, Menur Pumpungan, Kec. Sukolilo, Kota SBY, Jawa Timur 60118</div>
          <div class="baris">(031) 5929950</div>
        </div>
        <div class="sepertiga">
            <h1 style="margin-top:0px;margin-left:auto;margin-right:auto;">SLIP GAJI</h1>
        </div>
        <div class="sepertiga">
          <table style="margin-left:auto">
            <tr>
              <td>Tanggal </td>
              <td class="titik-dua">:</td>
              <td>{{ date('d/m/Y') }}</td>
            </tr>
            <tr>
              <td>No. Referensi </td>
              <td class="titik-dua">:</td>
              <td>GJ-{12-{{ date('dmY') }} </td>
            </tr>
            <tr>
              <td>Bulan </td>
              <td class="titik-dua">:</td>
              <td>Agustus </td>
            </tr>
          </table>
        </div>
      </div>
      <div class="baris" style="border:1px solid black;">
        <div class="col-xs-6">
          <table>
            <tr>
              <td>Nama </td>
              <td class="titik-dua">:</td>
              <td>Febi</td>
            </tr>
            <tr>
              <td>Jabatan </td>
              <td class="titik-dua">:</td>
              <td>CEO</td>
            </tr>
          </table>
        </div>
        <div class="col-xs-6">
          <table>
            <tr>
              <td>Alamat </td>
              <td class="titik-dua">:</td>
              <td>Batara</td>
            </tr>
            <tr>
              <td>Telepon </td>
              <td class="titik-dua">:</td>
              <td>082125220571</td>
            </tr>
          </table>
        </div>
      </div>
      <div class="baris" style="border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black">
        <div class >
          <table class="w-full" id="table">
            <thead>
              <tr>
                <th scope="col" align="left" style="padding-left:10px">No</th>
                <th scope="col" align="left">Keterangan</th>
                <th scope="col" align="right" style="padding-right:10px">Jumlah</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td align="left" style="padding-left:10px">1</td>
                <td align="left">Gaji Pokok</td>
                <td align="right" style="padding-right:10px">10000000</td>
              </tr>
              <tr>
                <td align="left" style="padding-left:10px">2</td>
                <td align="left">Potongan gaji ( absen sebanyak : 0 )</td>
                <td align="right" style="padding-right:10px">0</td>
              </tr>
              <tr>
                <td style="padding-left:10px"></td>
                <td align="left"><strong>Total</strong></td>
                <td align="right" style="padding-right:10px"><strong>10000000</strong></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="container">
      <div style="float:right;">
        {{ date('d').' '.'Agustus'.' '.date('Y') }}
      </div>
    </div>
    <div class="container">
      <div style="display:flex;margin-top:50px;">
        <!-- KANAN -->
        <div class="" style="">
          <div class="">
            Penerima
          </div>
          <div class="" style="margin-top:50px;text-decoration:underline;">
            <strong>Febi</strong>
          </div>
        </div>

        <!-- KIRI -->
        <div class="" style="margin-left: auto">
          <div>
            CEO ISS
          </div>
          <div class="" style="margin-top:50px;text-decoration:underline;">
            <strong>Syakir Ali</strong>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>