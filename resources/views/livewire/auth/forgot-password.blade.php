<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($this->only('email'));

        session()->flash('status', __('A reset link will be sent if the account exists.'));
    }
}; ?>

<div>
    <x-auth-header title="Parolni tiklash" description="Hisobingizga bog‘langan email manzilini kiriting." />
    <x-auth-session-status :status="session('status')" />
    <form wire:submit="sendPasswordResetLink" class="d-flex flex-column gap-3">
        <div>
            <label for="email" class="form-label fw-semibold">Email manzili</label>
            <input id="email" wire:model="email" type="email" name="email" required autofocus autocomplete="email" placeholder="name@example.com" class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-primary w-100">Tiklash havolasini yuborish</button>
    </form>
    <p class="text-center text-secondary small mt-4 mb-0"><a href="{{ route('login') }}" class="text-decoration-none">← Kirish sahifasiga qaytish</a></p>
</div>
