<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/bowo.png') }}?v=2">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'BOWO — Bank of Waste Online' }}</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Custom CSS (Font & Scrollbar) -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @stack('styles')
</head>
<body class="{{ $bodyClass ?? 'bg-slate-50 text-slate-800' }}">
    @yield('body')

    <script>
        // Mencegah konfirmasi resubmission saat menekan back/refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
    <!-- Dynamic Scroll Animation Script -->
    <script src="{{ asset('assets/js/scroll-animation.js') }}"></script>
    @stack('scripts')
</body>
</html>