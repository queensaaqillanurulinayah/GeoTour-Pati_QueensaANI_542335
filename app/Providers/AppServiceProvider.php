<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use App\Models\Feature;
use App\Policies\FeaturePolicy;

class AppServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Feature::class => FeaturePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
