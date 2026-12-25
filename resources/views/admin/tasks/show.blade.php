<x-layouts.app>
<div class="d-flex flex-column gap-4">
    <header class="d-flex flex-wrap align-items-end justify-content-between gap-3 reveal">
        <div>
            <a class="link-secondary text-decoration-none small" href="{{ route('admin.tasks.index') }}">← Topshiriqlarim</a>
            <h1 class="page-heading mt-2">{{ $task->title }}</h1>
            <p class="page-subtitle">{{ $task->created_at->format('d.m.Y H:i') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.tasks.edit', $task) }}">Tahrirlash</a>
            <a class="btn btn-primary" href="{{ route('admin.submissions.index') }}">Javoblar navbati</a>
        </div>
    </header>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Yopish"></button>
        </div>
    @endif

    <section class="fh-card reveal">
        <div class="fh-card-body">
            <h2 class="h5 fw-bold mb-3">Topshiriq tafsilotlari</h2>
            <p class="text-secondary mb-0" style="white-space: pre-line">{{ $task->description }}</p>
            @if ($task->file)
                <a class="btn btn-sm btn-outline-primary mt-3" href="{{ Storage::disk('public')->url($task->file) }}" target="_blank" rel="noopener noreferrer">Topshiriq faylini ochish</a>
            @endif
        </div>
    </section>

    @php($pendingCount = $submissions->whereNull('reviewed_at')->count())
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
        <div>
            <h2 class="page-heading h3">Yuborilgan javoblar</h2>
            <p class="page-subtitle">Foydalanuvchi fayli, izohi va tekshiruv natijasi.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <span class="badge text-bg-secondary-subtle text-secondary-emphasis px-3 py-2">Jami: {{ $submissions->count() }}</span>
            <span class="badge text-bg-success-subtle text-success-emphasis px-3 py-2">Tekshirilgan: {{ $submissions->count() - $pendingCount }}</span>
            <span class="badge {{ $pendingCount ? 'text-bg-warning-subtle text-warning-emphasis' : 'text-bg-light text-secondary' }} px-3 py-2">Kutilayotgan: {{ $pendingCount }}</span>
        </div>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse ($submissions as $submission)
            <article class="fh-card reveal">
                <div class="fh-card-body">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <span class="fh-icon">{{ $submission->user->initials() }}</span>
                            <div>
                                <h3 class="h5 fw-bold mb-1">{{ $submission->user->name }}</h3>
                                <small class="text-secondary">Yuborilgan: {{ $submission->created_at->format('d.m.Y H:i') }}</small>
                            </div>
                        </div>
                        @if ($submission->reviewed_at)
                            <span class="badge text-bg-success-subtle text-success-emphasis px-3 py-2">✓ Tekshirilgan</span>
                        @else
                            <span class="badge text-bg-warning-subtle text-warning-emphasis px-3 py-2">Tekshirilmagan</span>
                        @endif
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="rounded-3 bg-body-tertiary p-3 h-100">
                                <div class="small fw-bold text-uppercase text-secondary mb-2">Foydalanuvchi fayli</div>
                                <a href="{{ route('admin.submissions.download', $submission) }}" class="btn btn-sm btn-outline-primary">Faylni yuklab olish <span class="ms-1">↓</span></a>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="rounded-3 bg-body-tertiary p-3 h-100">
                                <div class="small fw-bold text-uppercase text-secondary mb-2">Foydalanuvchi izohi</div>
                                <p class="mb-0 text-secondary" style="white-space: pre-line">{{ $submission->comment ?: 'Izoh yozilmagan.' }}</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.submissions.review', $submission) }}" method="POST" class="mt-4 border-top pt-4">
                        @csrf
                        <label class="form-label fw-semibold" for="admin_comment_{{ $submission->id }}">Foydalanuvchiga admin izohi</label>
                        <textarea class="form-control @error('admin_comment') is-invalid @enderror" id="admin_comment_{{ $submission->id }}" name="admin_comment" rows="3" maxlength="2000" placeholder="Javob bo‘yicha fikringizni yozing">{{ old('admin_comment', $submission->admin_comment) }}</textarea>
                        @error('admin_comment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3">
                            @if ($submission->reviewed_at)
                                <small class="text-secondary">Tekshirgan: {{ $submission->reviewer?->name ?? 'Admin' }} · {{ $submission->reviewed_at->format('d.m.Y H:i') }}</small>
                            @else
                                <small class="text-secondary">Izohni saqlash javobni tekshirilgan deb belgilaydi.</small>
                            @endif
                            <button type="submit" class="btn btn-primary">Izohni saqlash va tekshirish</button>
                        </div>
                    </form>
                </div>
            </article>
        @empty
            <div class="fh-card text-center p-5 reveal">
                <div class="display-5 mb-3">📭</div>
                <h3 class="h5 fw-bold">Hozircha javob kelmadi</h3>
                <p class="text-secondary mb-0">Foydalanuvchi javob yuborganda bu yerda ko‘rinadi.</p>
            </div>
        @endforelse
    </div>
</div>

</x-layouts.app>
