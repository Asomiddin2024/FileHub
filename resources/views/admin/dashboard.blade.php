<x-layouts.app>
<div class="d-flex flex-column gap-4">
    <section class="fh-hero p-4 p-lg-5 reveal">
        <div class="row align-items-center g-4 position-relative" style="z-index: 1">
            <div class="col-lg-9">
                <span class="badge bg-light text-primary mb-3">FileHub boshqaruvi</span>
                <h1 class="display-6 fw-bold mb-2">Xush kelibsiz, {{ auth()->user()->name }}</h1>
                <p class="text-white-50 mb-0">{{ auth()->user()->isAdmin() ? 'Topshiriqlarni yarating va yuborilgan javoblarni tekshiring.' : 'Tizim foydalanuvchilari va topshiriqlarini boshqaring.' }}</p>
            </div>
            <div class="col-lg-3 text-lg-end"><span class="badge bg-white bg-opacity-10 text-white fs-6 px-3 py-2">{{ auth()->user()->isAdmin() ? 'Admin' : 'Super admin' }}</span></div>
        </div>
    </section>

    @if (auth()->user()->isAdmin())
        <div class="row g-3 g-lg-4">
            <div class="col-md-6 reveal">
                <a class="fh-card d-block h-100 p-4 text-decoration-none text-reset" href="{{ route('admin.tasks.index') }}">
                    <span class="fh-icon mb-3">🗂️</span>
                    <h2 class="h5 fw-bold">Topshiriqlarim</h2>
                    <p class="text-secondary mb-3">Topshiriqlarni tahrirlang, javoblar holatini kuzating.</p>
                    <span class="text-primary fw-semibold">Topshiriqlarga o‘tish →</span>
                </a>
            </div>
            <div class="col-md-6 reveal">
                <a class="fh-card d-block h-100 p-4 text-decoration-none text-reset" href="{{ route('admin.submissions.index') }}">
                    <span class="fh-icon mb-3">✅</span>
                    <h2 class="h5 fw-bold">Javoblarni tekshirish</h2>
                    <p class="text-secondary mb-3">Foydalanuvchilar yuborgan fayllarni ko‘rib, ularga izoh qoldiring.</p>
                    <span class="text-primary fw-semibold">Tekshiruvga o‘tish →</span>
                </a>
            </div>
        </div>
        <div class="d-flex justify-content-end"><a href="{{ route('admin.tasks.create') }}" class="btn btn-primary px-4">+ Yangi topshiriq yaratish</a></div>
    @else
        <div class="row g-3 g-lg-4">
            <div class="col-md-6 reveal">
                <a class="fh-card d-block h-100 p-4 text-decoration-none text-reset" href="{{ route('admin.users.index') }}">
                    <span class="fh-icon mb-3">👥</span>
                    <h2 class="h5 fw-bold">Foydalanuvchilar</h2>
                    <p class="text-secondary mb-3">Admin va foydalanuvchi hisoblarini yarating va boshqaring.</p>
                    <span class="text-primary fw-semibold">Hisoblarni boshqarish →</span>
                </a>
            </div>
            <div class="col-md-6 reveal">
                <a class="fh-card d-block h-100 p-4 text-decoration-none text-reset" href="{{ route('admin.task.index') }}">
                    <span class="fh-icon mb-3">📚</span>
                    <h2 class="h5 fw-bold">Barcha topshiriqlar</h2>
                    <p class="text-secondary mb-3">Adminlar yaratgan topshiriqlar ro‘yxatini ko‘ring.</p>
                    <span class="text-primary fw-semibold">Topshiriqlarni ko‘rish →</span>
                </a>
            </div>
        </div>
    @endif
</div>

</x-layouts.app>
