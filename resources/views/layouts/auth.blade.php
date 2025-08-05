<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title","todo app")</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    @yield('style')
</head>

<body class="d-flex flex-column min-vh-100">


    @yield('content')


</body>
<script src="{{ asset('public/assets/js/bootstrap.min.js') }}"></script>

</html>s