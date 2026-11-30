<?php

namespace App\Policies;

use App\Models\User;

class AcademicEventPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }
}
