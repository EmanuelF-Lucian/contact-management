<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;

class ContactPolicy
{
    /**
     * Create a new policy instance.
     */
    public function manageContacts(User $user, Contact $contact): bool
    {
        return $user->id === $contact->user_id;
    }
}
