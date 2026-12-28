<?php

declare(strict_types=1);

namespace Modules\Cms\Models\Policies;

use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Contracts\UserContract;

/** Allegati dei contenuti: solo super-admin e `cms::admin`, tramite {@see CmsBasePolicy::before()}. */
class AttachmentPolicy extends CmsBasePolicy
{
    public function viewAny(UserContract $user): bool
    {
        return false;
    }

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

    public function deleteAny(UserContract $user): bool
    {
        return false;
    }
}
