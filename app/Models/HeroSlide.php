<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use HasFactory;

    protected $fillable = [
        'heading',
        'sub_heading',
        'description',
        'bg_image',
        'button_text',
        'button_link',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Scope a query to only include active slides.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to order slides by their sort order.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Get the full URL for the background image.
     */
    public function getBgImageUrlAttribute(): ?string
    {
        return $this->bg_image ? asset($this->bg_image) : null;
    }

    /**
     * Determine if the slide has action button.
     */
    public function hasButton(): bool
    {
        return !empty($this->button_text) && !empty($this->button_link);
    }
}
