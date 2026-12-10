<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Registered::class,
            function ($event) {
                try {
                    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
                    if ($event->user && ! $event->user->hasAnyRole(['admin', 'user'])) {
                        $event->user->assignRole('user');
                    }

                    if ($event->user) {
                        $otp = (string) random_int(100000, 999999);
                        $event->user->forceFill([
                            'email_verified_at' => null,
                            'otp_code'          => $otp,
                            'otp_expires_at'    => now()->addMinutes(5),
                        ])->save();

                        \Illuminate\Support\Facades\Mail::to($event->user->email)
                            ->send(new \App\Mail\OtpVerificationMail($otp, $event->user->name));
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('OTP Register Error: ' . $e->getMessage());
                }
            }
        );

        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Login::class,
            function ($event) {
                try {
                    \Illuminate\Support\Facades\DB::table('login_logs')->insert([
                        'user_id'      => $event->user->id ?? null,
                        'email'        => $event->user->email ?? 'unknown',
                        'ip_address'   => request()->ip() ?? '127.0.0.1',
                        'user_agent'   => substr((string) request()->userAgent(), 0, 255),
                        'status'       => 'success',
                        'logged_in_at' => now(),
                    ]);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('Login audit error: ' . $e->getMessage());
                }
            }
        );

        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Failed::class,
            function ($event) {
                try {
                    \Illuminate\Support\Facades\DB::table('login_logs')->insert([
                        'user_id'      => $event->user->id ?? null,
                        'email'        => $event->credentials['email'] ?? 'unknown',
                        'ip_address'   => request()->ip() ?? '127.0.0.1',
                        'user_agent'   => substr((string) request()->userAgent(), 0, 255),
                        'status'       => 'failed',
                        'logged_in_at' => now(),
                    ]);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('Failed login audit error: ' . $e->getMessage());
                }
            }
        );
        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
