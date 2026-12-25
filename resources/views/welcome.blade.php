<!doctype html>
<html lang="uz">
    <head>
        @include('partials.head')
    </head>
    <body class="auth-page">
        <nav class="navbar navbar-expand navbar-dark app-navbar">
            <div class="container-xxl px-3 px-lg-4">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                    <span class="app-brand-mark"><x-app-logo-icon class="text-white" /></span>
                    {{ config('app.name', 'FileHub') }}
                </a>
                <a class="btn btn-light btn-sm ms-auto" href="{{ auth()->check() ? route('home') : route('login') }}">
                    {{ auth()->check() ? 'Kabinetga o‘tish' : 'Tizimga kirish' }}
                </a>
            </div>
        </nav>

        <main class="container py-5 py-lg-6">
            <section class="fh-hero p-4 p-lg-5 reveal">
                <div class="row align-items-center g-5 position-relative" style="z-index: 1">
                    <div class="col-lg-7">
                        <span class="badge bg-light text-primary mb-3">Vazifalar uchun yagona platforma</span>
                        <h1 class="display-4 fw-bold mb-3">Topshiriqni yuboring. Natijani kuzating.</h1>
                        <p class="lead text-white-50 mb-4">FileHub adminlar va foydalanuvchilarga topshiriqlar hamda javoblarni sodda boshqarishga yordam beradi.</p>
                        <a class="btn btn-light btn-lg" href="{{ auth()->check() ? route('home') : route('login') }}">Boshlash <span class="ms-2">→</span></a>
                    </div>
                    <div class="col-lg-5">
                        <div class="fh-card p-4 text-dark">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <span class="fh-icon">📁</span>
                                <div><div class="fw-bold">Topshiriq</div><small class="text-secondary">Yangi vazifa tayyor</small></div>
                                <span class="badge text-bg-primary-subtle text-primary-emphasis ms-auto">Faol</span>
                            </div>
                            <div class="rounded-3 bg-body-tertiary p-3 mb-3">
                                <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Javob holati</span><span class="fw-semibold">Tekshirilmoqda</span></div>
                                <div class="progress" role="progressbar" aria-label="Javob holati" aria-valuenow="72" aria-valuemin="0" aria-valuemax="100" style="height: 7px"><div class="progress-bar" style="width: 72%"></div></div>
                            </div>
                            <div class="d-flex align-items-center gap-2 small text-secondary"><span class="text-success">●</span> Fayl xavfsiz saqlanadi</div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
        @fluxScripts
    </body>
</html>
