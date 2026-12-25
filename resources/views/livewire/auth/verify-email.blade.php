<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: false);

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: false);
    }
}; ?>

<div class="text-center">
    <span class="fh-icon mb-3">✉</span>
    <h1 class="h4 fw-bold mb-2">Emailni tasdiqlang</h1>
    <p class="text-secondary">Email manzilingizga yuborilgan havolani ochib, hisobingizni tasdiqlang.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small">Yangi tasdiqlash havolasi yuborildi.</div>
    @endif

    <div class="d-flex flex-column gap-2 mt-4">
        <button wire:click="sendVerification" type="button" class="btn btn-primary">Tasdiqlash havolasini qayta yuborish</button>
        <button wire:click="logout" type="button" class="btn btn-link text-secondary">Chiqish</button>
    </div>
</div>
