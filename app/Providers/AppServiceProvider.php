<?php

namespace App\Providers;

use App\Contracts\AIService;
use App\Models\Settings;
use App\Services\Ai\LLMService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AIService::class, LLMService::class);
    }

    /**
     * Bootstrap any application services.
     */
    // public function boot(): void
    // {
    //     // $settings = Settings::first();

    //     // if ($settings) {
    //     //     Config::set('mail.mailers.smtp.transport', $settings->mail_mailer ?? 'smtp');
    //     //     Config::set('mail.mailers.smtp.host', $settings->mail_host ?? 'smtp.mailtrap.io');
    //     //     Config::set('mail.mailers.smtp.port', $settings->mail_port ?? 587);
    //     //     Config::set('mail.mailers.smtp.username', $settings->mail_username);
    //     //     Config::set('mail.mailers.smtp.password', $settings->mail_password);
    //     //     Config::set('mail.mailers.smtp.encryption', $settings->mail_encryption ?? 'tls');
    //     //     Config::set('mail.from.address', $settings->mail_from_address ?? $settings->app_email);
    //     //     Config::set('mail.from.name', $settings->mail_from_name ?? $settings->app_name);
    //     // }
    // }

     public function boot(): void
    {
        // Avoid running during config cache, migrations, etc.
        try {
            if (!app()->runningInConsole() && Auth::check()) {

                $user = Auth::user();
                $companyId = $user->isSuperAdmin() ? null : $user->company_id;

                $settings = Settings::where('company_id', $companyId)->first();

                if (!$settings || !$settings->mail_host) {
                    return;
                }

                Config::set('mail.default', $settings->mail_mailer ?? 'smtp');

                Config::set('mail.mailers.smtp.transport', 'smtp');
                Config::set('mail.mailers.smtp.host', $settings->mail_host);
                Config::set('mail.mailers.smtp.port', $settings->mail_port);
                Config::set('mail.mailers.smtp.username', $settings->mail_username);
                Config::set('mail.mailers.smtp.password', $settings->mail_password);
                Config::set('mail.mailers.smtp.encryption', $settings->mail_encryption);

                Config::set('mail.from.address', $settings->mail_from_address ?? $settings->app_email);
                Config::set('mail.from.name', $settings->mail_from_name ?? $settings->app_name);
            }
        } catch (\Throwable $e) {
            // Never break application boot
        }
    }
}
