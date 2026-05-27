<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Movement;
use App\Policies\MovementPolicy;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Punto 9 — Registrar policy mediante Gate
        Gate::policy(Movement::class, MovementPolicy::class);
    }
}