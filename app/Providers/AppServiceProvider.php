<?php

namespace App\Providers;

use Closure;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();
    }

    /**
     * Limits against password guessing, fake sign-ups and using up the AI quota. Each limit answers
     * in Indonesian, as JSON for fetch requests (chat, voice-guided pop-up) or as a form error.
     */
    private function configureRateLimiting(): void
    {
        // Per email + IP, so one school wifi (many students, one IP) does not lock everyone out;
        // a looser per-IP limit still stops one device from trying many accounts.
        RateLimiter::for('login', fn (Request $request): array => [
            Limit::perMinute(5)
                ->by(Str::lower((string) $request->input('email')).'|'.$request->ip())
                ->response($this->tooManyAttempts('Terlalu banyak percobaan masuk. Coba lagi dalam :seconds detik.', 'email')),
            Limit::perMinute(30)
                ->by('login-ip|'.$request->ip())
                ->response($this->tooManyAttempts('Terlalu banyak percobaan masuk dari jaringan ini. Coba lagi dalam :seconds detik.', 'email')),
        ]);

        RateLimiter::for('register', fn (Request $request): Limit => Limit::perMinute(5)
            ->by($request->ip())
            ->response($this->tooManyAttempts('Terlalu banyak pendaftaran dari jaringan ini. Coba lagi dalam :seconds detik.', 'email')));

        RateLimiter::for('consultation', fn (Request $request): Limit => Limit::perMinute(20)
            ->by((string) $request->user()?->id)
            ->response($this->tooManyAttempts('Kamu mengirim terlalu banyak pertanyaan. Tunggu :seconds detik, lalu coba lagi.', 'message')));

        RateLimiter::for('service-plans', fn (Request $request): Limit => Limit::perMinute(10)
            ->by((string) $request->user()?->id)
            ->response($this->tooManyAttempts('Terlalu banyak permintaan draf RPL. Tunggu :seconds detik, lalu coba lagi.', 'ai')));
    }

    /**
     * Build the response for a request that went over its limit.
     *
     * @return Closure(Request, array<string, string|int>): Response
     */
    private function tooManyAttempts(string $message, string $field): Closure
    {
        return function (Request $request, array $headers) use ($message, $field): Response {
            $text = str_replace(':seconds', (string) ($headers['Retry-After'] ?? 60), $message);

            if ($request->expectsJson()) {
                return response()->json(['message' => $text, 'errors' => [$field => [$text]]], 429, $headers);
            }

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([$field => $text]);
        };
    }
}
