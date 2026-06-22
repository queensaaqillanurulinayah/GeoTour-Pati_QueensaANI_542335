<?php

namespace App\Policies;

use App\Models\Feature;
use App\Models\User;

class FeaturePolicy
{
    public function update(User $user, Feature $feature): bool
    {
        return $user->id === $feature->user_id || $user->isAdmin();
    }

    public function delete(User $user, Feature $feature): bool
    {
        return $user->id === $feature->user_id || $user->isAdmin();
    }
}
