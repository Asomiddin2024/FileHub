<!doctype html>
<html lang="uz">
    <head>
        @include('partials.head')
    </head>
    <body class="auth-page d-flex align-items-center justify-content-center py-5 px-3">
        <main class="container" style="max-width: 480px">
            <div class="text-center mb-4">
                <a href="{{ route('home') }}" class="auth-brand d-inline-flex align-items-center gap-2">
                    <span class="app-brand-mark bg-primary"><x-app-logo-icon class="text-white" /></span>
                    <span>{{ config('app.name', 'FileHub') }}</span>
                </a>
                <p class="text-secondary mt-2 mb-0">Topshiriqlarni boshqarish platformasi</p>
            </div>
            <section class="auth-card p-4 p-sm-5">
                {{ $slot }}
            </section>
            <p class="text-center text-secondary small mt-4 mb-0">Xavfsiz va qulay ish muhiti</p>
        </main>
        @fluxScripts
    </body>
</html>
