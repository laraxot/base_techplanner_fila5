<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Models;

// use GeneaLabs\LaravelModelCaching\Traits\Cachable;
// //use Laravel\Scout\Searchable;

use Modules\Xot\Models\XotBaseModel;

/**
 * Base dei model di TechPlanner: come gli altri moduli estende XotBaseModel
 * (factory via HasXotFactory, RelationX, Updater) e resta sulla connessione `tech_planner`.
 *
 * `casts()` NON eredita quelli di XotBaseModel: lì `id` è `string` (uuid), qui le chiavi sono
 * interi autoincrementali, e un cast a stringa romperebbe confronti e relazioni.
 */
abstract class BaseModel extends XotBaseModel
{
    /**
     * Indicates whether attributes are snake cased on arrays.
     *
     * @see  https://laravel-news.com/6-eloquent-secrets
     *
     * @var bool
     */
    public static $snakeAttributes = true;

    /** @var bool */
    public $incrementing = true;

    /** @var bool */
    public $timestamps = true;

    /** @var int */
    protected $perPage = 30;

    // use Searchable;
    // use Cachable;

    /** @var list<string> */
    protected $fillable = ['id'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /** @var string */
    protected $primaryKey = 'id';

    /** @var list<string> */
    protected $hidden = [
        // 'password'
    ];

    protected $connection = 'tech_planner';
}
