<?php

namespace App\Policies;

use App\Models\Classification;
use App\Models\User;

class ClassificationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isTeacher();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Classification $classification): bool
    {
        if ($user->isAdmin() || $user->isTeacher()) {
            return true;
        }

        // Student can view their own classification
        return $user->isStudent() && $user->student_id === $classification->student_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isTeacher();
    }
}
