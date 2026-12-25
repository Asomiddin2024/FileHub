<div class="row g-4">
    <aside class="col-12 col-md-4 col-lg-3">
        <div class="fh-card p-3">
            <p class="text-uppercase small fw-bold text-secondary px-2 mb-2">Hisob sozlamalari</p>
            <nav class="nav nav-pills flex-column gap-1">
                <a class="nav-link {{ request()->routeIs('settings.profile') ? 'active' : '' }}" href="{{ route('settings.profile') }}">Profil</a>
                <a class="nav-link {{ request()->routeIs('settings.password') ? 'active' : '' }}" href="{{ route('settings.password') }}">Parol</a>
                <a class="nav-link {{ request()->routeIs('settings.appearance') ? 'active' : '' }}" href="{{ route('settings.appearance') }}">Ko‘rinish</a>
            </nav>
        </div>
    </aside>

    <section class="col-12 col-md-8 col-lg-9">
        <div class="fh-card p-4 p-lg-5">
            <h2 class="h4 fw-bold mb-1">{{ $heading ?? '' }}</h2>
            <p class="text-secondary mb-4">{{ $subheading ?? '' }}</p>
            <div class="settings-content">
                {{ $slot }}
            </div>
        </div>
    </section>
</div>
