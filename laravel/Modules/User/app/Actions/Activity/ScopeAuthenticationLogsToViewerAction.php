<?php

declare(strict_types=1);

namespace Modules\User\Actions\Activity;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Modules\User\Models\AuthenticationLog;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Limits authentication logs to the current user and users sharing one of
 * the current user's tenants. Super-admin keeps the existing global view.
 *
 * @phpstan-return Builder<AuthenticationLog>
 */
final class ScopeAuthenticationLogsToViewerAction
{
    use QueueableAction;

    /**
     * @phpstan-return Builder<AuthenticationLog>
     */
    public function execute(?UserContract $viewer = null, ?Builder $query = null): Builder
    {
        $viewer ??= Auth::user();
        $query ??= AuthenticationLog::query();

        if (! $viewer instanceof UserContract) {
            return $query->whereRaw('1 = 0');
        }

        if ($viewer->hasRole('super-admin')) {
            return $query;
        }

        $userIds = [(string) $viewer->getAuthIdentifier()];

        foreach ($viewer->tenants()->with('users')->get() as $tenant) {
            foreach ($tenant->users as $tenantUser) {
                $userIds[] = (string) $tenantUser->getAuthIdentifier();
            }
        }

        return $query
            ->where('authenticatable_type', $viewer->getMorphClass())
            ->whereIn('authenticatable_id', array_values(array_unique($userIds)));
    }
}
