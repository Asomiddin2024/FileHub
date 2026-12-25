<!doctype html>
<html lang="uz">
    <head>
        @include('partials.head')
    </head>
    <body class="filehub-body">
        <nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top">
            <div class="container-xxl px-3 px-lg-4">
                <a class="navbar-brand d-flex align-items-center gap-2 order-lg-1" href="{{ route('home') }}">
                    <span class="app-brand-mark"><x-app-logo-icon class="text-white" /></span>
                    <span>{{ config('app.name', 'FileHub') }}</span>
                </a>

                <button class="navbar-toggler border-0 shadow-none order-2" type="button" data-bs-toggle="collapse" data-bs-target="#fileHubNavigation" aria-controls="fileHubNavigation" aria-expanded="false" aria-label="Navigatsiyani ochish">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <form method="POST" action="{{ route('logout') }}" class="d-flex ms-auto ms-lg-3 order-3">
                    @csrf
                    <button class="btn btn-sm btn-light px-3" type="submit">Chiqish</button>
                </form>

                <div class="collapse navbar-collapse order-lg-2" id="fileHubNavigation">
                    <ul class="navbar-nav me-auto my-3 my-lg-0 gap-lg-2">
                        @if (auth()->user()->isUser())
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->routeIs('tasks.*') ? 'active' : '' }}" href="{{ route('tasks.index') }}">Topshiriqlar</a>
                            </li>
                        @elseif (auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Bosh sahifa</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->routeIs('admin.tasks.*', 'admin.submissions.*') ? 'active' : '' }}" href="{{ route('admin.tasks.index') }}">Topshiriqlar va javoblar</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3" href="{{ route('admin.tasks.create') }}">Yangi topshiriq</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Bosh sahifa</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Foydalanuvchilar</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->routeIs('admin.task.*') ? 'active' : '' }}" href="{{ route('admin.task.index') }}">Barcha topshiriqlar</a>
                            </li>
                        @endif
                    </ul>

                    <div class="pb-3 pb-lg-0 text-white small">
                        <span class="fw-semibold">{{ auth()->user()->name }}</span>
                        <span class="text-white-50 ms-lg-2">{{ str_replace('_', ' ', auth()->user()->role) }}</span>
                    </div>
                </div>
            </div>
        </nav>

        <main class="app-content container-xxl px-3 px-lg-4 py-4 py-lg-5">
            {{ $slot }}
        </main>

        <footer class="container-xxl px-3 px-lg-4 pb-4 app-footer d-flex flex-wrap justify-content-between gap-2">
            <span>© {{ now()->year }} {{ config('app.name', 'FileHub') }}</span>
            <span>Vazifalar va javoblar boshqaruvi</span>
        </footer>

        @fluxScripts
    </body>
</html>
