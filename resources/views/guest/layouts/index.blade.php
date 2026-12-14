<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Selamat Datang') - Sosro Career</title>
    <link rel="icon" href="{{ asset('assets/images/logo sosro.webp') }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @include('guest.layouts.components.style')
</head>

<body>
    <div class="min-h-screen flex flex-col max-w-[1900px] mx-auto overflow-x-clip">
        @include('guest.layouts.navbar')
        <main class="flex-1">
            @yield('content')
        </main>
        @include('guest.layouts.footer')
    </div>

    <x-notification :show-scam-alert="request()->routeIs('guest.lowongan')" required-warning-title="Perlu Masuk Akun"
        required-warning-message="Silakan masuk (login) terlebih dahulu untuk dapat melamar lowongan pekerjaan." />
</body>

</html>
