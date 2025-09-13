<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
  /**
   * Register any authentication / authorization services.
   */
  public function boot(): void
  {
    $this->registerPolicies();

    // Gate para crear usuarios
    Gate::define('create-user', function (User $user) {
      return $user->hasRole('Administrador');
    });

    // Gate para asignar roles
    Gate::define('assign-role', function (User $user) {
      return $user->hasRole('Administrador');
    });
  }
}
