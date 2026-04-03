@props(['title' => 'Blog'])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/rootui.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    @stack('styles')
</head>
<body class="bg-light">
    <header class="border-bottom bg-white mb-4">
        <div class="container py-3 d-flex justify-content-between align-items-center">
            <a href="{{ route('blog.index') }}" class="h5 mb-0 text-decoration-none text-dark">{{ config('app.name') }} Blog</a>
            <nav class="d-flex gap-3">
                <a href="{{ route('blog.index') }}" class="text-decoration-none">All posts</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-decoration-none">Log in</a>
                @endauth
            </nav>
        </div>
    </header>
    <main class="container pb-5">
        {{ $slot }}
    </main>
    <footer class="border-top bg-white py-4 mt-auto">
        <div class="container text-center text-muted small">
            &copy; {{ date('Y') }} {{ config('app.name') }}
        </div>
    </footer>
</body>
</html>
