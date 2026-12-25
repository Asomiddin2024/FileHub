<x-layouts.app>
<div class="d-flex flex-column gap-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 reveal">
        <div>
            <a href="{{ route('tasks.index') }}" class="link-secondary text-decoration-none small">← Topshiriqlarga qaytish</a>
            <h1 class="page-heading mt-2">{{ $task->title }}</h1>
            <p class="page-subtitle">Yaratilgan: {{ $task->created_at->format('d.m.Y H:i') }}</p>
        </div>
        @if ($submission?->reviewed_at)
            <span class="badge text-bg-success-subtle text-success-emphasis fs-6 px-3 py-2">Tekshirildi</span>
        @elseif ($submission)
            <span class="badge text-bg-warning-subtle text-warning-emphasis fs-6 px-3 py-2">Tekshiruv kutilmoqda</span>
        @else
            <span class="badge text-bg-secondary-subtle text-secondary-emphasis fs-6 px-3 py-2">Javob yuborilmagan</span>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Yopish"></button>
        </div>
    @endif
    @if (now()->greaterThanOrEqualTo($task->deadline))
        <div class="alert alert-danger">Topshiriq vaqti tugagan</div>
    @elseif(($submission->attempts_count??0)>=$task->max_attempts)
        <div class="alert alert-danger">Urinishlar soni tugagan</div>
    @endif

    <div class="row g-4 align-items-start">
        <div class="col-12 col-lg-5">
            <section class="fh-card reveal">
                <div class="fh-card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="fh-icon">📌</span>
                        <h2 class="h5 fw-bold mb-0">Topshiriq haqida</h2>
                    </div>
                    <p class="text-secondary mb-0" style="white-space: pre-line">{{ $task->description }}</p>
                    @if ($task->file)
                        <a class="btn btn-outline-primary mt-4" href="{{ Storage::disk('public')->url($task->file) }}" target="_blank" rel="noopener noreferrer">
                            <span class="me-2">↧</span>Topshiriq faylini yuklab olish
                        </a>
                    @endif
                </div>
            </section>

            @if ($submission?->admin_comment)
                <section class="fh-card mt-4 reveal">
                    <div class="fh-card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="fh-icon">💬</span>
                            <div>
                                <h2 class="h6 fw-bold mb-0">Admin izohi</h2>
                                @if ($submission->reviewed_at)
                                    <small class="text-secondary">{{ $submission->reviewed_at->format('d.m.Y H:i') }}</small>
                                @endif
                            </div>
                        </div>
                        <p class="mb-0 text-secondary" style="white-space: pre-line">{{ $submission->admin_comment }}</p>
                    </div>
                </section>
            @endif
        </div>

        <div class="col-12 col-lg-7">
            <section class="fh-card reveal">
                <div class="fh-card-body">
                    <div class="mb-4">
                        <h2 class="h4 fw-bold mb-1">Javobni yuborish</h2>
                        <p class="text-secondary mb-0">Fayl 10 MB gacha bo‘lishi mumkin. Izoh ixtiyoriy.</p>
                    </div>

                    @if ($submission)
                        <div class="alert {{ $submission->reviewed_at ? 'alert-success' : 'alert-primary' }} mb-4">
                            @if ($submission->reviewed_at)
                                Javobingiz admin tomonidan tekshirildi. Yangi fayl yuborsangiz, u qayta tekshiruvga tushadi.
                            @else
                                Javobingiz yuborildi va admin tekshiruvi kutilmoqda.
                            @endif
                        </div>
                    @endif

                    <form action="{{ route('tasks.submission.store', $task) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-3">
                        @csrf
                        <div>
                            <label for="file" class="form-label fw-semibold">Javob fayli <span class="text-danger">*</span></label>
                            <input id="file" name="file" type="file" required class="form-control @error('file') is-invalid @enderror" @if (now()->greaterThanOrEqualTo($task->deadline)) disabled @endif>
                            <div class="form-text">Hujjat, jadval, rasm yoki boshqa fayl biriktirishingiz mumkin.</div>
                            @error('file') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label for="comment" class="form-label fw-semibold">Qo‘shimcha izoh <span class="text-secondary fw-normal">(ixtiyoriy)</span></label>
                            <textarea id="comment" name="comment" rows="4" maxlength="2000" @if (now()->greaterThanOrEqualTo($task->deadline)) readonly @endif class="form-control @error('comment') is-invalid @enderror" placeholder="Admin bilishi kerak bo‘lgan ma’lumotni yozing">{{ old('comment', $submission?->comment) }}</textarea>
                            @error('comment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-2">
                            @if ($submission)
                                <small class="text-secondary">So‘nggi yuborilgan: {{ $submission->updated_at->format('d.m.Y H:i') }}</small>
                            @else
                                <span></span>
                            @endif
                            <button type="submit"
                            @if (now()->greaterThanOrEqualTo($task->deadline))
                                disabled
                            @elseif(($submission->attempts_count??0)>=$task->max_attempts)
                                disabled
                            @endif
                            class="btn btn-primary px-4">{{ $submission ? 'Javobni yangilash' : 'Javobni yuborish' }} <span class="ms-1">→</span></button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>

</x-layouts.app>
