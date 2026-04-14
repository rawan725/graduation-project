<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Kindred Paws</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body class="bg-surface-container-lowest">

    {{-- Navbar --}}
    @include('layouts.navbar')

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- محتوى الصفحات --}}
    <div class="pt-20">
        @yield('content')
    </div>

</body>
</html>


