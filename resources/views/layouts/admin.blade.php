<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@stack('title') | CRUD Laravel</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sb-admin-2.min.css') }}">

    @stack('addon-script-head')
</head>
<body id="page-top">

<div id="wrapper">

    @include('layouts.components.sidebar')

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            @include('layouts.components.navbar')

            <div class="container-fluid">
                @yield('content')
            </div>

        </div>

        @include('layouts.components.footer')
    </div>

</div>

<a class="scroll-to-top rounded" href="#page-top">↑</a>

<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

@stack('addon-script-footer')

</body>
</html>
