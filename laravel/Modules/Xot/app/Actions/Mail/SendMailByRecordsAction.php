<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Mail;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/send-mail-by-records-action.md
 *
 * @contract docs/contracts/send-mail-by-records-action.md
 */
class SendMailByRecordsAction
{
    use QueueableAction;

    /**
     * @param  EloquentCollection<int, Model>  $records
     */
    public function execute(EloquentCollection $records, string $mail_class): bool
    {
        foreach ($records as $record) {
            app(SendMailByRecordAction::class)->execute($record, $mail_class);
        }

        return true;
    }
}
