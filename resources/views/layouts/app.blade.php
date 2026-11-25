<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/bowo.png') }}?v=3">
    <title>{{ $title ?? 'BOWO — Bank of Waste Online' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="{{ $bodyClass ?? 'bg-[#F5F4EE] text-stone-900 antialiased overflow-x-hidden' }}">
    @yield('body')

    @stack('scripts')
</body>
</html>
