<?php

namespace App\Providers;

use App\Models\Employer;
use App\Policies\EmployerPolicy;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    protected $policies = [
    Employer::class => EmployerPolicy::class,
];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
