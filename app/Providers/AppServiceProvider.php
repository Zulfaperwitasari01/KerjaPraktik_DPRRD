<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Archive;
use App\Models\Category;
use App\Models\Disposition;
use App\Models\User;
use App\Policies\ArchivePolicy;
use App\Policies\CategoryPolicy;
use App\Policies\DispositionPolicy;
use App\Policies\UserPolicy;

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
        Gate::policy(Archive::class, ArchivePolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Disposition::class, DispositionPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}

