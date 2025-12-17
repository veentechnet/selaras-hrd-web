@extends('app')
@section('content')
    <div class="grid xl:grid-cols-3">
        <div id="QRCode" class="bg-white p-5">
            <p class="text-5xl font-bold"  align="center">PT. Selaras Husada</p>
            <p class="text-4xl my-10 font-semibold"  align="center">Karir - {{ $career->nama }}</p>
            <p align="center">{!! QrCode::size(500)->generate(env('BASE_URL') . '/career/detail/' . $career->id) !!}</p>
        </div>
    </div>
    <a></a>
    <script src="{{ url('dom-to-image.min.js') }}"></script>
    <script>
        domtoimage.toPng(document.getElementById('QRCode'))
            .then(function(dataUrl) {
                var link = document.createElement('a');
                link.download = 'PT Selaras Husada Karir - {{ $career->nama }}.png';
                link.href = dataUrl;
                link.click();
            });
    </script>
@endsection
