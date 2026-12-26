<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Modules\TechPlanner\Database\Factories\EventFactory;

/**
 * Evento in agenda. Colonne reali della tabella `events` (migrazione 2024_12_26_225356): nessun timestamp.
 * Il modello oggi non è usato da risorse né da pagine (audit TPL-009): resta allineato allo schema.
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property Carbon $start_at
 * @property Carbon $end_at
 * @property string|null $status
 *
 * @method static EventFactory factory($count = null, $state = [])
 * @method static Builder<static>|Event newModelQuery()
 * @method static Builder<static>|Event newQuery()
 * @method static Builder<static>|Event query()
 *
 * @mixin \Eloquent
 */
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    /** La tabella `events` non ha `created_at`/`updated_at`. */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'description',
        'start_at',
        'end_at',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
        ]);
    }

    protected static function newFactory(): EventFactory
    {
        return EventFactory::new();
    }
}
