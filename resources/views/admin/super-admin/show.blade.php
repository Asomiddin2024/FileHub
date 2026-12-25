<x-layouts.app>
<div class="mx-auto d-flex flex-column gap-4" style="max-width: 920px">
    <div class="reveal">
        <a href="{{ route('admin.task.index') }}" class="link-secondary text-decoration-none small">← Barcha topshiriqlar</a>
        <h1 class="page-heading mt-2">{{ $task->title }}</h1>
        <p class="page-subtitle">{{ $task->created_at->format('d.m.Y H:i') }}</p>
    </div>

    <section class="fh-card reveal">
        <div class="fh-card-body">
            <div class="d-flex flex-wrap gap-2 mb-4">
                <span class="badge text-bg-primary-subtle text-primary-emphasis px-3 py-2">Yaratgan admin: {{ $task->user->name }}</span>
                <span class="badge text-bg-secondary-subtle text-secondary-emphasis px-3 py-2">{{ $task->created_at->format('d.m.Y H:i') }}</span>
            </div>
            <h2 class="h5 fw-bold">Tavsif</h2>
            <p class="text-secondary" style="white-space: pre-line">{{ $task->description }}</p>
            @if ($task->file)
                <a href="{{ Storage::disk('public')->url($task->file) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary mt-2">Biriktirilgan faylni ochish</a>
            @else
                <p class="text-secondary small mb-0">Fayl biriktirilmagan.</p>
            @endif
        </div>
    </section>
</div>

</x-layouts.app>
