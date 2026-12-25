<x-layouts.app>
<div class="d-flex flex-column gap-4">
    <section class="fh-hero p-4 p-lg-5 reveal">
        <div class="row align-items-center g-4 position-relative" style="z-index: 1">
            <div class="col-lg-8">
                <span class="badge bg-light text-primary mb-3">Super admin</span>
                <h1 class="display-6 fw-bold mb-2">Foydalanuvchilar</h1>
                <p class="text-white-50 mb-0">Admin va foydalanuvchi hisoblarini boshqaring.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('admin.users.create') }}" class="btn btn-light">+ Yangi foydalanuvchi</a>
            </div>
        </div>
    </section>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Yopish"></button>
        </div>
    @endif

    <section class="fh-card reveal">
        <div class="d-flex align-items-center justify-content-between p-4 border-bottom">
            <div>
                <h2 class="h5 fw-bold mb-1">Hisoblar ro‘yxati</h2>
                <p class="small text-secondary mb-0">Jami {{ $users->total() }} ta hisob</p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Foydalanuvchi</th><th>Login</th><th>Rol</th><th>Holat</th><th class="text-end">Amallar</th></tr></thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="fh-icon">{{ $user->initials() }}</span>
                                    <div><div class="fw-semibold">{{ $user->name }}</div><small class="text-secondary">{{ $user->email ?: 'Email kiritilmagan' }}</small></div>
                                </div>
                            </td>
                            <td><span class="font-monospace">{{ $user->login }}</span></td>
                            <td><span class="badge {{ $user->role === 'admin' ? 'text-bg-primary-subtle text-primary-emphasis' : 'text-bg-secondary-subtle text-secondary-emphasis' }}">{{ $user->role === 'admin' ? 'Admin' : 'Foydalanuvchi' }}</span></td>
                            <td><span class="badge {{ $user->is_active ? 'text-bg-success-subtle text-success-emphasis' : 'text-bg-danger-subtle text-danger-emphasis' }}">{{ $user->is_active ? 'Faol' : 'Bloklangan' }}</span></td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a class="btn btn-sm btn-light" href="{{ route('admin.users.show', $user) }}">Ko‘rish</a>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.users.edit', $user) }}">Tahrirlash</a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Foydalanuvchini o‘chirmoqchimisiz?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">O‘chirish</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-5 text-center text-secondary">Hozircha foydalanuvchilar mavjud emas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="p-3">{{ $users->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>
</div>

</x-layouts.app>
