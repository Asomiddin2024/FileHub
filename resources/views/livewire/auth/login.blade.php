<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {

    #[Validate('required|string')]
    public string $login = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function authenticate(): void
    {
        $this->login = trim($this->login);
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt([
            'login' => $this->login,
            'password' => $this->password,
            'is_active' => true,
        ], $this->remember)) {

            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'login' => 'Login yoki parol noto‘g‘ri!',
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        Session::regenerate();

        $user = Auth::user();

        if (in_array($user->role, ['super_admin', 'admin'])) {
            $this->redirect(
                route('admin.dashboard'),
                navigate: false
            );
        } else {
            $this->redirect(
                route('home'),
                navigate: false
            );
        }
    }

    /**
     * Check login attempts.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'login' => "Juda ko‘p urinish! {$seconds} soniyadan keyin qayta urinib ko‘ring.",
        ]);
    }

    /**
     * Get throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(
            Str::lower($this->login) . '|' . request()->ip()
        );
    }
}; ?>

<div>
    <x-auth-header title="Tizimga kirish" description="Ishni davom ettirish uchun hisobingizga kiring." />
    <x-auth-session-status :status="session('status')" />

    <form wire:submit="authenticate" class="d-flex flex-column gap-3">
        <div>
            <label for="login" class="form-label fw-semibold">Login</label>
            <input id="login" wire:model="login" type="text" name="login" required autofocus autocomplete="username" placeholder="Loginingizni kiriting" class="form-control @error('login') is-invalid @enderror">
            @error('login') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div>
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="form-label fw-semibold">Parol</label>
                <a href="{{ route('password.request') }}" class="small text-decoration-none">Parol esdan chiqdimi?</a>
            </div>
            <input id="password" wire:model="password" type="password" name="password" required autocomplete="current-password" placeholder="Parolingizni kiriting" class="form-control @error('password') is-invalid @enderror">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-check mt-1">
            <input id="remember" wire:model="remember" type="checkbox" class="form-check-input">
            <label for="remember" class="form-check-label">Meni eslab qol</label>
        </div>
        <button type="submit" class="btn btn-primary btn-lg w-100 mt-2">Tizimga kirish <span class="ms-1">→</span></button>
    </form>
</div>
