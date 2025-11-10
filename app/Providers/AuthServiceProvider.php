<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

// Models
use App\Models\Notulen;

// Policies
use App\Policies\NotulenPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Mapping antara model dan policy.
     */
    protected $policies = [
        Notulen::class => NotulenPolicy::class,
        // Tambahkan policy lain di sini jika diperlukan
    ];

    /**
     * Register semua policy dan gate.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        /**
         * Gate tambahan untuk akses global berdasarkan role.
         * Bisa digunakan di middleware atau Blade:
         * @can('akses-admin') ... @endcan
         */

        Gate::define('akses-admin', fn($user) =>
            $user->role === 'admin'
        );

        Gate::define('akses-pimpinan', fn($user) =>
            in_array($user->role, ['admin', 'pimpinan'])
        );

        Gate::define('akses-sekretaris', fn($user) =>
            in_array($user->role, ['admin', 'sekretaris'])
        );

        Gate::define('akses-notulis', fn($user) =>
            in_array($user->role, ['admin', 'notulis'])
        );
    }
}
