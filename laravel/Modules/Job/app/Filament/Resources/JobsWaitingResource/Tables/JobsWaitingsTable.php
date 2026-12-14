<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobsWaitingResource\Tables;

use Filament\Tables\Columns\Column;
use Modules\Job\Actions\DescribeQueuedJobAction;
use Modules\Job\Filament\Resources\JobResource\Tables\JobsTable;
use Override;

/**
 * I job della coda non ancora presi da un worker (`reserved_at` nullo, filtro in `JobsWaitingResource::getEloquentQuery()`):
 * stesse colonne di `JobsTable` meno «Preso dal worker», stati solo «in attesa» e «programmato».
 *
 * `getTableClass()` la risolve per modello (`Str::plural(class_basename(JobsWaiting::class)).'Table'`).
 */
class JobsWaitingsTable extends JobsTable
{
    /**
     * @return array<string, Column>
     */
    #[Override]
    public function getTableColumns(): array
    {
        $columns = parent::getTableColumns();
        unset($columns['reserved_at']);

        return $columns;
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function stateOptions(): array
    {
        return array_intersect_key(parent::stateOptions(), array_flip([DescribeQueuedJobAction::STATE_WAITING, DescribeQueuedJobAction::STATE_DELAYED]));
    }

    #[Override]
    protected function langKey(): string
    {
        return 'job::jobs_waitings';
    }
}
