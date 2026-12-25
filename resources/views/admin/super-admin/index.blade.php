<x-layouts.app>
<div class="d-flex flex-column gap-4">
    <div class="reveal">
        <a href="{{ route('admin.dashboard') }}" class="link-secondary text-decoration-none small">← Bosh sahifa</a>
        <h1 class="page-heading mt-2">Barcha topshiriqlar</h1>
        <p class="page-subtitle">Adminlar tomonidan yaratilgan topshiriqlar ro‘yxati.</p>
    </div>

    <div class="row g-3">
        @forelse ($task as $item)
            <div class="col-12 col-lg-6 reveal">
                <article class="fh-card h-100 p-4">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <span class="fh-icon">📋</span>
                        <span class="badge text-bg-primary-subtle text-primary-emphasis">{{ $item->user->name }}</span>
                    </div>
                    <h2 class="h5 fw-bold mt-3">{{ $item->title }}</h2>
                    <p class="text-secondary">{{ \Illuminate\Support\Str::limit($item->description, 150) }}</p>
                    <div class="d-flex align-items-center justify-content-between border-top pt-3">
                        <small class="text-secondary">{{ $item->created_at->format('d.m.Y H:i') }}</small>
                        <a href="{{ route('admin.task.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Ko‘rish</a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="fh-card text-center p-5">Hozircha topshiriqlar mavjud emas.</div></div>
        @endforelse
    </div>
</div>

</x-layouts.app>
