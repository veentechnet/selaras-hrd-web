<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>HRD | Selaras Husada</title>
    <link rel="icon" type="image/x-icon" href="{{ url('images/LOGO SH NEW PUTIH 1.png') }}" />
    <link rel="stylesheet" type="text/css"
        href="{{ url('https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css') }}" />
    <link href="{{ url('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css') }}"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ url('/timepicker/mdtimepicker.min.css') }}" />
    <link href="{{ url('/css/app.css') }}" rel="stylesheet" />
    <script src="{{ url('https://kit.fontawesome.com/075a09836a.js') }}" crossorigin="anonymous"></script>
    <script src="{{ url('https://unpkg.com/flowbite@1.4.7/dist/flowbite.js') }}"></script>
    <script type="text/javascript" src="{{ url('https://cdn.jsdelivr.net/jquery/latest/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ url('https://cdn.jsdelivr.net/momentjs/latest/moment.min.js') }}"></script>
    <script type="text/javascript" src="{{ url('https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js') }}">
    </script>
    <script src="{{ url('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js') }}"></script>
    <script src="{{ url('/timepicker/mdtimepicker.min.js') }}"></script>
</head>

<body>
    @yield('content')

    <script>
        $('.select-combo').select2();
    </script>
</body>

</html>
