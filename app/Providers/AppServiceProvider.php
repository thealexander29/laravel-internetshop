<?php

namespace App\Providers;

use App\Models\User;
use App\Services\BaseService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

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
        Paginator::defaultView('partials.pagination.admin');
        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            $baseService = new BaseService();
            return (new MailMessage)
                ->subject('Подтвердите Email адрес')
                ->line('Нажмите на кнопку, чтобы подтвердить email адрес.')
                ->action('Подтвердить Email адрес', $baseService->prepareSiteVerifyUrl($url));
        });
        ResetPassword::createUrlUsing(function (User $user, string $token) {
            $baseService = new BaseService();
            return "{$baseService->getResetPasswordSiteUrl()}/{$token}?email={$user->email}";
        });
    }
}
