<x-layouts.app>
<div class="mx-auto" style="max-width: 820px">
    <div class="mb-4 reveal">
        <a href="{{ route('admin.users.index') }}" class="link-secondary text-decoration-none small">← Foydalanuvchilar</a>
        <h1 class="page-heading mt-2">Hisobni tahrirlash</h1>
        <p class="page-subtitle">{{ $user->name }} hisobining ma’lumotlari va ruxsatlarini yangilang.</p>
    </div>

    <section class="fh-card reveal">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="fh-card-body d-flex flex-column gap-4">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="form-label fw-semibold">Ism familiya</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255" class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="login" class="form-label fw-semibold">Login</label>
                <input id="login" name="login" type="text" value="{{ old('login', $user->login) }}" required maxlength="255" class="form-control @error('login') is-invalid @enderror">
                @error('login') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="email" class="form-label fw-semibold">Email <span class="text-secondary fw-normal">(ixtiyoriy)</span></label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="role" class="form-label fw-semibold">Hisob turi</label>
                    <select id="role" name="role" required class="form-select @error('role') is-invalid @enderror">
                        <option value="user" @selected(old('role', $user->role) === 'user')>Foydalanuvchi</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                    </select>
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="is_active" class="form-label fw-semibold">Hisob holati</label>
                    <select id="is_active" name="is_active" required class="form-select @error('is_active') is-invalid @enderror">
                        <option value="1" @selected((string) old('is_active', (int) $user->is_active) === '1')>Faol</option>
                        <option value="0" @selected((string) old('is_active', (int) $user->is_active) === '0')>Bloklangan</option>
                    </select>
                    @error('is_active') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div>
                <label for="password" class="form-label fw-semibold">Yangi parol <span class="text-secondary fw-normal">(ixtiyoriy)</span></label>
                <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror" placeholder="O‘zgartirmasangiz bo‘sh qoldiring">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                <a class="btn btn-light" href="{{ route('admin.users.index') }}">Bekor qilish</a>
                <button class="btn btn-primary px-4" type="submit">O‘zgarishlarni saqlash</button>
            </div>
        </form>
    </section>
</div>

</x-layouts.app>
