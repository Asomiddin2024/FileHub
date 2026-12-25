<x-layouts.app>
<div class="mx-auto" style="max-width: 860px">
    <div class="mb-4 reveal">
        <a href="{{ route('admin.users.index') }}" class="link-secondary text-decoration-none small">← Foydalanuvchilar</a>
        <h1 class="page-heading mt-2">Hisob ma’lumotlari</h1>
    </div>

    <section class="fh-card reveal">
        <div class="fh-card-body">
            <div class="d-flex flex-wrap align-items-center gap-3 border-bottom pb-4 mb-4">
                <span class="fh-icon" style="width: 4rem; height: 4rem; font-size: 1.6rem">{{ $user->initials() }}</span>
                <div>
                    <h2 class="h4 fw-bold mb-1">{{ $user->name }}</h2>
                    <p class="text-secondary mb-0">{{ $user->email ?: 'Email kiritilmagan' }}</p>
                </div>
            </div>
            <dl class="row mb-4">
                <dt class="col-sm-4 text-secondary fw-medium">Login</dt><dd class="col-sm-8 font-monospace">{{ $user->login }}</dd>
                <dt class="col-sm-4 text-secondary fw-medium">Hisob turi</dt><dd class="col-sm-8">{{ $user->role === 'admin' ? 'Admin' : 'Foydalanuvchi' }}</dd>
                <dt class="col-sm-4 text-secondary fw-medium">Holati</dt><dd class="col-sm-8"><span class="badge {{ $user->is_active ? 'text-bg-success-subtle text-success-emphasis' : 'text-bg-danger-subtle text-danger-emphasis' }}">{{ $user->is_active ? 'Faol' : 'Bloklangan' }}</span></dd>
                <dt class="col-sm-4 text-secondary fw-medium">Ro‘yxatdan o‘tgan</dt><dd class="col-sm-8">{{ $user->created_at->format('d.m.Y H:i') }}</dd>
            </dl>
            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                <a class="btn btn-light" href="{{ route('admin.users.index') }}">Orqaga</a>
                <a class="btn btn-primary" href="{{ route('admin.users.edit', $user) }}">Tahrirlash</a>
            </div>
        </div>
    </section>
</div>

</x-layouts.app>
