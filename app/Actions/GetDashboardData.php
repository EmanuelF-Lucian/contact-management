<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GetDashboardData
{
    public function execute(User $user): array
    {
        $user = Auth::user();

        $totalContacts = $user->contacts()->count();
        $totalCategories = $user->categories()->count();

        return [
            'totalContacts' => $totalContacts,
            'totalCategories' => $totalCategories,
            'latestContacts' => $user->contacts()
                ->with('category')
                ->latest()
                ->limit(5)
                ->get(['id', 'first_name', 'last_name', 'email', 'category_id']),
            'contactsByCategory' => $user->categories()
                ->withCount('contacts')
                ->get()
                ->map(fn ($cat) => [
                    'category' => $cat->name,
                    'count' => $cat->contacts_count,
                ]),
        ];
    }
}
