<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 60;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Autentikasi pengguna dengan pembatasan percobaan gagal.
     */
    public function authenticate(): void
    {
        $key = $this->throttleKey();
        $seconds = RateLimiter::availableIn($key);

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            throw new ThrottleRequestsException(
                "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.",
                null,
                ['Retry-After' => (string) $seconds],
            );
        }

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($key, self::DECAY_SECONDS);

            throw ValidationException::withMessages([
                'email' => 'Kombinasi email dan kata sandi tidak cocok.',
            ]);
        }

        RateLimiter::clear($key);
        $this->session()->regenerate();
    }

    public function throttleKey(): string
    {
        return 'login:'.hash('sha256', Str::lower($this->string('email')->toString()).'|'.$this->ip());
    }
}
