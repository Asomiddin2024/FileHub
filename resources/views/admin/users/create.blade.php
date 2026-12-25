<x-layouts.app>
<div class="mx-auto" style="max-width: 820px">
    <div class="mb-4 reveal">
        <a href="{{ route('admin.users.index') }}" class="link-secondary text-decoration-none small">← Foydalanuvchilar</a>
        <h1 class="page-heading mt-2">Yangi hisob yaratish</h1>
        <p class="page-subtitle">Yangi admin yoki foydalanuvchi uchun tizimga kirish ma’lumotlarini kiriting.</p>
    </div>

    <section class="fh-card reveal">
        <form action="{{ route('admin.users.store') }}" method="POST" class="fh-card-body d-flex flex-column gap-4">
            @csrf
            <div>
                <label for="name" class="form-label fw-semibold">Ism familiya</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="255" autocomplete="name" class="form-control @error('name') is-invalid @enderror" placeholder="Masalan: Ali Valiyev">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="login" class="form-label fw-semibold">Login</label>
                <input id="login" name="login" type="text" value="{{ old('login') }}" required maxlength="255" autocomplete="username" class="form-control @error('login') is-invalid @enderror" placeholder="Login kiriting">
                @error('login') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="password" class="form-label fw-semibold">Vaqtinchalik parol</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror" placeholder="Kamida 8 ta belgi">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="role" class="form-label fw-semibold">Hisob turi</label>
                <select id="role" name="role" required class="form-select @error('role') is-invalid @enderror">
                    <option value="user" @selected(old('role', 'user') === 'user')>Foydalanuvchi</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="alert alert-info small mb-0">Yaratilgan hisob login va parol orqali tizimga kirishi mumkin.</div>
            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                <a class="btn btn-light" href="{{ route('admin.users.index') }}">Bekor qilish</a>
                <button class="btn btn-primary px-4" type="submit">Hisob yaratish</button>
            </div>
        </form>
    </section>
</div>

</x-layouts.app>
