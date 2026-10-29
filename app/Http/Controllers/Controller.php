<?php

namespace App\Http\Controllers;

use App\Models\ApogeeUser;
use Illuminate\Database\Eloquent\Model;

abstract class Controller
{
    /**
     * Only the user who submitted a demand (or an admin) may view or change it.
     */
    protected function authorizeOwner(Model $demand): void
    {
        $user = auth()->user();

        $isOwner = $demand instanceof ApogeeUser
            ? strcasecmp(trim($demand->email), trim($user->email)) === 0
            : (int) $demand->user_id === (int) $user->id;

        abort_unless($isOwner || $user->isAdmin(), 403, 'Accès non autorisé à cette demande.');
    }
}
