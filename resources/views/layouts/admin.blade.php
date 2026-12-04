<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - DPRD Kota Bogor</title>
    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}?v={{ filemtime(public_path('css/app-ui.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="app-ui admin-layout">
    <a class="skip-link" href="#main-content">Lewati menu</a>
    <div class="layout">
        @include('partials.admin-sidebar')
        <main class="content" id="main-content" tabindex="-1">
            <header class="page-header">
                <div>
                    <h1>@yield('title')</h1>
                    <p>@yield('description')</p>
                </div>
                <div class="admin-badge">Admin DPRD</div>
            </header>
            @yield('content')
        </main>
    </div>
</body>
</html>
