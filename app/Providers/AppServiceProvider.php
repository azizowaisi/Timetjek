<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\TimeEntry;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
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
        Vite::prefetch(concurrency: 3);

        // Scope TimeEntry binding to the authenticated user in API context (returns 404 for others).
        Route::bind('timeEntry', function (string $value): TimeEntry {
            $query = TimeEntry::query();
            if (auth()->check()) {
                $query->where('user_id', auth()->id());
            }

            return $query->findOrFail($value);
        });
    }
}
