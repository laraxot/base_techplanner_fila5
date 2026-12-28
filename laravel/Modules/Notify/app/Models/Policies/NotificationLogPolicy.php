<?php

declare(strict_types=1);

namespace Modules\Notify\Models\Policies;

use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Contracts\UserContract;

class NotificationLogPolicy extends NotifyBasePolicy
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
