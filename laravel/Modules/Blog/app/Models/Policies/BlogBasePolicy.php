<?php

declare(strict_types=1);

namespace Modules\Blog\Models\Policies;

use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Models\Policies\XotBasePolicy;

/**
 * Entra solo chi gestisce il modulo: super-admin e `blog::admin` (regola di {@see XotBasePolicy::before()}); il resto e' negato.
 * Senza policy Filament consente ogni azione a chiunque apra il pannello.
 */
abstract class BlogBasePolicy extends XotBasePolicy
{
    public function view(UserContract $user, Model $_record): bool
    {
        return false;
    }

    public function create(UserContract $user): bool
    {
        return false;
    }

    public function update(UserContract $user, Model $_record): bool
    {
        return false;
    }

    public function delete(UserContract $user, Model $_record): bool
    {
        return false;
    }

    public function restore(UserContract $user, Model $_record): bool
    {
        return false;
    }

    public function forceDelete(UserContract $user, Model $_record): bool
    {
        return false;
    }
}
