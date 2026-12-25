<x-layouts.app>
<div class="d-flex flex-column gap-4">
    <section class="fh-hero p-4 p-lg-5 reveal">
        <div class="row align-items-center g-4 position-relative" style="z-index: 1">
            <div class="col-lg-8">
                <span class="badge bg-light text-primary mb-3">Shaxsiy kabinet</span>
                <h1 class="display-6 fw-bold mb-2">Salom, {{ auth()->user()->name }}</h1>
                <p class="text-white-50 mb-0">Topshiriqlaringizni ko‘ring, javob fayllaringizni yuboring va admin fikrlarini kuzating.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-inline-flex align-items-center gap-3 rounded-4 bg-white bg-opacity-10 px-4 py-3">
                    <span class="fs-2">📋</span>
                    <div class="text-start">
                        <div class="h3 fw-bold mb-0">{{ $tasks->total() }}</div>
                        <div class="small text-white-50">Jami topshiriq</div>
                    </div>
                </div>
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
            <p class="page-subtitle">Har bir topshiriqni ochib, javobingizni yuboring.</p>
        </div>
        <span class="text-secondary small">{{ $tasks->firstItem() ?? 0 }}–{{ $tasks->lastItem() ?? 0 }} / {{ $tasks->total() }}</span>
    </div>

    <div class="row g-3 g-xl-4">
        @forelse ($tasks as $task)
            <div class="col-12 col-md-6 col-xl-4 reveal">
                <a href="{{ route('tasks.show', $task) }}" class="fh-card d-flex h-100 flex-column p-4 text-decoration-none text-reset">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                        <span class="fh-icon">📝</span>
                        @if ($task->submissions->isNotEmpty())
                            <span class="badge text-bg-success-subtle text-success-emphasis">Javob yuborilgan</span>
                        @else
                            <span class="badge text-bg-warning-subtle text-warning-emphasis">Javob kutilmoqda</span>
                        @endif
                    </div>
                    <h3 class="h5 fw-bold mb-2">{{ $task->title }}</h3>
                    <p class="text-secondary small mb-4 flex-grow-1">{{ \Illuminate\Support\Str::limit($task->description, 130) }}</p>
                    <div class="d-flex align-items-center justify-content-between border-top pt-3 small text-secondary">
                        <span>{{ $task->created_at->format('d.m.Y') }}</span>
                        <span class="fw-semibold text-primary">Ochish <span aria-hidden="true">→</span></span>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="fh-card text-center p-5 reveal">
                    <div class="display-5 mb-3">✨</div>
                    <h3 class="h5 fw-bold">Hozircha topshiriq yo‘q</h3>
                    <p class="text-secondary mb-0">Yangi topshiriq berilganda u shu sahifada ko‘rinadi.</p>
                </div>
            </div>
        @endforelse
    </div>

    {{ $tasks->links('pagination::bootstrap-5') }}
</div>

</x-layouts.app>
