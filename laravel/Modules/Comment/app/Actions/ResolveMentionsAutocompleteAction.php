<?php

declare(strict_types=1);

namespace Modules\Comment\Actions;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Modules\Comment\Datas\CommentConfigData;
use Spatie\QueueableAction\QueueableAction;

class ResolveMentionsAutocompleteAction
{
    use QueueableAction;

    /**
     * @return EloquentCollection<int, Model>
     */
    public function execute(string $query): EloquentCollection
    {
        return $this->handle($query);
    }

    /**
     * @return EloquentCollection<int, Model>
     */
    public function handle(string $query): EloquentCollection
    {
        $config = CommentConfigData::make();
        $modelClass = $config->models['commentator'] ?? null;

        if (! is_string($modelClass) || $modelClass === '' || ! class_exists($modelClass)) {
            return new EloquentCollection;
        }

        $nameField = $config->models['name'] ?? 'name';
        if (! is_string($nameField) || $nameField === '') {
            $nameField = 'name';
        }

        $instance = new $modelClass;

        if (! $instance instanceof Model) {
            return new EloquentCollection;
        }

        /** @var EloquentCollection<int, Model> $results */
        $results = $instance->newQuery()
            ->where($nameField, 'like', '%'.$query.'%')
            ->limit(10)
            ->get();

        return $results;
    }
}
