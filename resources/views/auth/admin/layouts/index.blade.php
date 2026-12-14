<!DOCTYPE html>
<html class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin')</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js" crossorigin="anonymous"></script>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        @include('auth.admin.layouts.components.style')
    @endif
    <style>
        
    </style>
</head>

<body>

    @include('auth.admin.layouts.navbar')
    @include('auth.admin.layouts.sidebar')
    <div class="p-3 sm:p-6 sm:ml-64 mt-14 min-h-[calc(100vh-3.5rem)] overflow-x-clip">
        @yield('content')
    </div>

    <x-notification />

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>

</html>
