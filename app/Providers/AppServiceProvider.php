<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        date_default_timezone_set('Asia/Jakarta');
        Paginator::useBootstrapFive();
        Gate::define('admin', fn ($user) => $user->level_user === 'admin');
        Gate::define('pembeli', fn ($user) => $user->level_user === 'pembeli');
        // staf = semua user yang bukan pembeli (admin, kasir)
        Gate::define('staf', fn ($user) => $user->level_user !== 'pembeli');
    }
}
