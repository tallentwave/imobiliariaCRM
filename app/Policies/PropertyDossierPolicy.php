<?php

namespace App\Policies;

use App\Models\PropertyDossier;
use App\Models\User;

class PropertyDossierPolicy
{
    public function view(User $user, PropertyDossier $dossier): bool
    {
        return $user->can('properties.view');
    }

    public function manageItems(User $user, PropertyDossier $dossier): bool
    {
        return $user->can('properties.manage') || $user->hasRole('compliance');
    }

    public function decide(User $user, PropertyDossier $dossier): bool
    {
        return $user->hasRole('admin') || $user->hasRole('compliance');
    }
}
