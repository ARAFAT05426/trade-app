<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use Illuminate\Database\Eloquent\Builder;

class ProductCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'image',
        'description',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeWithActiveProducts(Builder $query): Builder
    {
        return $query->whereHas('products', fn($q) => $q->active());
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('name');
    }

    /*
    |--------------------------------------------------------------------------
    | Static Helpers
    |--------------------------------------------------------------------------
    */

    public static function getActiveHierarchy(): \Illuminate\Database\Eloquent\Collection
    {
        return self::active()
            ->with(['children' => fn($q) => $q->active()])
            ->whereNull('parent_id')
            ->ordered()
            ->get();
    }

    public static function nested($categories = null, int $level = 0, $excludeId = null): array
    {
        $categories = $categories ?? self::with('children')->whereNull('parent_id')->get();

        return $categories->reject(fn($cat) => $excludeId && $cat->id == $excludeId)
            ->map(function ($category) use ($level, $excludeId) {
                $option = [
                    'value' => $category->id,
                    'label' => str_repeat('— ', $level) . $category->name,
                    'level' => $level,
                ];

                if ($category->children->isNotEmpty()) {
                    $option['children'] = self::nested($category->children, $level + 1, $excludeId);
                }

                return $option;
            })
            ->values()
            ->all();
    }
}
