<x-layouts.app>
<div class="d-flex flex-column gap-4">
    <section class="fh-hero p-4 p-lg-5 reveal">
        <div class="row align-items-center g-4 position-relative" style="z-index: 1">
            <div class="col-lg-8">
                <span class="badge bg-light text-primary mb-3">Admin kabineti</span>
                <h1 class="display-6 fw-bold mb-2">Topshiriqlar va javoblar</h1>
                <p class="text-white-50 mb-0">Topshiriqlar holatini kuzating va foydalanuvchilarning javoblarini tekshiring.</p>
            </div>
            <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
                <a class="btn btn-light" href="{{ route('admin.submissions.index') }}">Javoblar navbati</a>
                <a class="btn btn-outline-light" href="{{ route('admin.tasks.create') }}">+ Yangi topshiriq</a>
            </div>
        </div>
    </section>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Yopish"></button>
        </div>
    @endif

    <div class="d-flex flex-wrap align-items-end justify-content-between gap-2">
        <div>
            <h2 class="page-heading h3">Mening topshiriqlarim</h2>
            <p class="page-subtitle">Har bir topshiriqning tekshiruv holatini bir joyda ko‘ring.</p>
        </div>
        <span class="text-secondary small">{{ $task->count() }} ta topshiriq</span>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse ($task as $item)
            <article class="fh-card p-4 reveal">
                <div class="d-flex flex-column flex-lg-row align-items-lg-start justify-content-between gap-3">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-start gap-3">
                            <span class="fh-icon flex-shrink-0">📝</span>
                            <div>
                                <h3 class="h5 fw-bold mb-2">{{ $item->title }}</h3>
                                <p class="text-secondary mb-2">{{ \Illuminate\Support\Str::limit($item->description, 180) }}</p>
                                <small class="text-secondary">Yaratilgan: {{ $item->created_at->format('d.m.Y H:i') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge text-bg-secondary-subtle text-secondary-emphasis px-3 py-2">Javoblar: {{ $item->submissions_count }}</span>
                        <span class="badge text-bg-success-subtle text-success-emphasis px-3 py-2">Tekshirilgan: {{ $item->submissions_count - $item->unreviewed_submissions_count }}</span>
                        <span class="badge {{ $item->unreviewed_submissions_count ? 'text-bg-warning-subtle text-warning-emphasis' : 'text-bg-light text-secondary' }} px-3 py-2">Kutilayotgan: {{ $item->unreviewed_submissions_count }}</span>
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-end gap-2 border-top mt-3 pt-3">
                    <a class="btn btn-sm btn-primary" href="{{ route('admin.tasks.show', $item) }}">Javoblarni ko‘rish</a>
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.tasks.edit', $item) }}">Tahrirlash</a>
                    <form action="{{ route('admin.tasks.destroy', $item) }}" method="POST" onsubmit="return confirm('Topshiriqni o‘chirmoqchimisiz?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">O‘chirish</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="fh-card text-center p-5 reveal">
                <div class="display-5 mb-3">🗂️</div>
                <h3 class="h5 fw-bold">Hali topshiriq yaratilmagan</h3>
                <p class="text-secondary">Birinchi topshiriqni yarating, foydalanuvchilar javob yuborishni boshlashadi.</p>
                <a class="btn btn-primary" href="{{ route('admin.tasks.create') }}">Topshiriq yaratish</a>
            </div>
        @endforelse
    </div>
</div>

</x-layouts.app>
