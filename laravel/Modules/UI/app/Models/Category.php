<?php

declare(strict_types=1);

namespace Modules\UI\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Modules\UI\Database\Factories\CategoryFactory;
use Modules\Xot\Contracts\ProfileContract;
use Modules\Xot\Models\BaseModel;

/**
 * Category model for UI module.
 * FormBuilder module not available - extending from XotBaseModel instead.
 *
 * `is_active` e' una colonna boolean senza cast: a runtime e' int (0/1), come
 * assume UIBusinessLogicTest (assertSame(0, $category->is_active)).
 *
 * @property int $id
 * @property string|null $name
 * @property string $title
 * @property string $slug
 * @property int|null $parent_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $description
 * @property string|null $icon
 * @property string|null $updated_by
 * @property string|null $created_by
 * @property Carbon|null $deleted_at
 * @property string|null $deleted_by
 * @property int $is_active
 * @property int $sort_order
 * @property ProfileContract|null $creator
 * @property ProfileContract|null $updater
 * @property ProfileContract|null $deleter
 *
 * @method static CategoryFactory factory($count = null, $state = [])
 * @method static BuilderCategory newModelQuery()
 * @method static BuilderCategory newQuery()
 * @method static BuilderCategory query()
 * @method static BuilderCategory whereCreatedAt($value)
 * @method static BuilderCategory whereCreatedBy($value)
 * @method static BuilderCategory whereDeletedAt($value)
 * @method static BuilderCategory whereDeletedBy($value)
 * @method static BuilderCategory whereDescription($value)
 * @method static BuilderCategory whereIcon($value)
 * @method static BuilderCategory whereId($value)
 * @method static BuilderCategory whereIsActive($value)
 * @method static BuilderCategory whereParentId($value)
 * @method static BuilderCategory whereSlug($value)
 * @method static BuilderCategory whereSortOrder($value)
 * @method static BuilderCategory whereTitle($value)
 * @method static BuilderCategory whereUpdatedAt($value)
 * @method static BuilderCategory whereUpdatedBy($value)
 *
 * @mixin \Eloquent
 */
class Category extends BaseModel
{
    protected $table = 'categories';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'description',
        'icon',
        'parent_id',
        'is_active',
        'sort_order',
    ];
}
