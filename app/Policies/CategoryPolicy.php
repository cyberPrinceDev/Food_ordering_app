<?php

namespace App\Policies;

use App\Models\MenuItem;
use App\Models\User;

class CategoryPolicy
{
    /**
     * Anyone logged into the backend (Admin & Sales) can view the categories list.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'sales']);
    }

    /**
     * ONLY an admin can create a new category.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * ONLY an admin can update details.
     */
    public function update(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * ONLY an admin can delete items.
     */
    public function delete(User $user): bool
    {
        return $user->role === 'admin';
    }
}