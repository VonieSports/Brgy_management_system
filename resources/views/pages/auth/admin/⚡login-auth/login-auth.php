<?php

use App\Enums\UserRole;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.app')] class extends Component
{
    public string $email = '';
    public string $password = '';

    // Failed attempts allowed per email + IP, and per IP alone, before locking out.
    private const MAX_ATTEMPTS = 5;
    private const MAX_IP_ATTEMPTS = 20;
    // How long (seconds) failed attempts are remembered / the lockout lasts.
    private const LOCKOUT_SECONDS = 300;

    public function login(): void
    {
        $this->email = Str::lower(trim($this->email));

        $this->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $this->ensureIsNotRateLimited();

        $credentials = [
            'email' => $this->email,
            'password' => $this->password,
            'is_active' => true,
            'role' => [UserRole::ADMIN->value, UserRole::EMPLOYEE->value],
        ];

        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($this->emailKey(), self::LOCKOUT_SECONDS);
            RateLimiter::hit($this->ipKey(), self::LOCKOUT_SECONDS);
            $this->reset('password');

            throw ValidationException::withMessages([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }

        RateLimiter::clear($this->emailKey());

        // forceFill: works even if last_login_at is not in $fillable.
        Auth::user()->forceFill(['last_login_at' => now()])->save();

        $this->reset('password');
        $this->redirectIntended(default: route('admin.dashboard'), navigate: true);
    }

    private function ensureIsNotRateLimited(): void
    {
        if (
            ! RateLimiter::tooManyAttempts($this->emailKey(), self::MAX_ATTEMPTS)
            && ! RateLimiter::tooManyAttempts($this->ipKey(), self::MAX_IP_ATTEMPTS)
        ) {
            return;
        }

        event(new Lockout(request()));

        $seconds = max(
            RateLimiter::availableIn($this->emailKey()),
            RateLimiter::availableIn($this->ipKey()),
        );

        $this->reset('password');

        throw ValidationException::withMessages([
            'email' => "Too many failed attempts. Please wait {$seconds} seconds.",
        ]);
    }

    private function emailKey(): string
    {
        return 'login:email:' . Str::transliterate($this->email . '|' . request()->ip());
    }

    private function ipKey(): string
    {
        return 'login:ip:' . request()->ip();
    }
};