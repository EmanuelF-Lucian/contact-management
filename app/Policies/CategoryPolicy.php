<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    /**
     * Create a new policy instance.
     */
    public function manageCategories(User $user, Category $category): bool
    {
        return $user->id === $category->user_id;
    }
}
