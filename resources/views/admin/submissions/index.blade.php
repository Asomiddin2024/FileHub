<x-layouts.app>
<div class="d-flex flex-column gap-4">
    <section class="fh-hero p-4 p-lg-5 reveal">
        <div class="row align-items-center g-4 position-relative" style="z-index: 1">
            <div class="col-lg-9">
                <span class="badge bg-light text-primary mb-3">Tekshiruv markazi</span>
                <h1 class="display-6 fw-bold mb-2">Foydalanuvchi javoblari</h1>
                <p class="text-white-50 mb-0">Topshiriqni tanlang, javoblarni ko‘ring va foydalanuvchilarga fikr bildiring.</p>
            </div>
            <div class="col-lg-3 text-lg-end">
                <a class="btn btn-light" href="{{ route('admin.tasks.create') }}">+ Topshiriq yaratish</a>
            </div>
        </div>
    </section>

    <div class="d-flex align-items-end justify-content-between gap-3">
        <div>
            <h2 class="page-heading h3">Topshiriqlar bo‘yicha javoblar</h2>
            <p class="page-subtitle">Kutilayotgan javoblari bor topshiriqlarni tezda toping.</p>
        </div>
        <a href="{{ route('admin.tasks.index') }}" class="link-secondary text-decoration-none small">Barcha topshiriqlar →</a>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse ($tasks as $task)
            <a href="{{ route('admin.tasks.show', $task) }}" class="fh-card d-block p-4 text-decoration-none text-reset reveal">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="fh-icon">📋</span>
                        <div>
                            <h3 class="h5 fw-bold mb-1">{{ $task->title }}</h3>
                            <p class="text-secondary small mb-0">{{ \Illuminate\Support\Str::limit($task->description, 100) }}</p>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge text-bg-secondary-subtle text-secondary-emphasis px-3 py-2">Jami: {{ $task->submissions_count }}</span>
                        <span class="badge text-bg-success-subtle text-success-emphasis px-3 py-2">Tekshirilgan: {{ $task->submissions_count - $task->unreviewed_submissions_count }}</span>
                        <span class="badge {{ $task->unreviewed_submissions_count ? 'text-bg-warning-subtle text-warning-emphasis' : 'text-bg-light text-secondary' }} px-3 py-2">Kutilayotgan: {{ $task->unreviewed_submissions_count }}</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="fh-card text-center p-5 reveal">
                <div class="display-5 mb-3">📭</div>
                <h3 class="h5 fw-bold">Topshiriqlar topilmadi</h3>
                <p class="text-secondary mb-0">Avval topshiriq yarating, keyin yuborilgan javoblar shu yerda ko‘rinadi.</p>
            </div>
        @endforelse
    </div>

    {{ $tasks->links('pagination::bootstrap-5') }}
</div>

</x-layouts.app>
