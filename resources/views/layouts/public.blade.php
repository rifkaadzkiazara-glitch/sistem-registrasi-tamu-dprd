<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/'.trim($__env->yieldContent('page-style')).'.css') }}?v={{ filemtime(public_path('css/'.trim($__env->yieldContent('page-style')).'.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}?v={{ filemtime(public_path('css/app-ui.css')) }}">
</head>
<body class="app-ui">
    @yield('content')
</body>
</html>
